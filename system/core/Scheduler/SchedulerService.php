<?php

declare(strict_types=1);

namespace Cms\Core\Scheduler;

use Cms\Core\Security\SecretRedactor;
use PDO;
use PDOException;

final class SchedulerService
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function register(ScheduledTask $task): void
    {
        $now = gmdate('c');
        $definition = [
            ':task_id' => $task->taskId,
            ':owner' => $task->owner,
            ':interval_seconds' => $task->intervalSeconds,
            ':payload_json' => $this->json($task->payload),
            ':enabled' => $task->enabled ? 1 : 0,
        ];
        $existing = $this->find($task->taskId);
        if ($existing === null) {
            try {
                $this->pdo->prepare('INSERT INTO cms_core_scheduled_tasks (task_id, owner, interval_seconds, payload_json, enabled, next_run_at, created_at, updated_at) VALUES (:task_id, :owner, :interval_seconds, :payload_json, :enabled, :next_run_at, :created_at, :updated_at)')
                    ->execute($definition + [
                        ':next_run_at' => gmdate('c', time() + $task->intervalSeconds),
                        ':created_at' => $now,
                        ':updated_at' => $now,
                    ]);
                return;
            } catch (PDOException $exception) {
                // Another process may have registered this task after the lookup.
                $driverCode = (int) ($exception->errorInfo[1] ?? 0);
                $duplicate = match ($this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME)) {
                    'sqlite' => $driverCode === 19 || $driverCode === 2067,
                    'mysql' => $driverCode === 1062,
                    default => false,
                };
                if (!$duplicate || ($existing = $this->find($task->taskId)) === null) {
                    throw $exception;
                }
            }
        }

        if ($existing['owner'] === $task->owner
            && (int) $existing['interval_seconds'] === $task->intervalSeconds
            && $existing['payload_json'] === $definition[':payload_json']
            && (int) $existing['enabled'] === $definition[':enabled']) {
            return;
        }

        $this->pdo->prepare('UPDATE cms_core_scheduled_tasks SET owner = :owner, interval_seconds = :interval_seconds, payload_json = :payload_json, enabled = :enabled, updated_at = :updated_at WHERE task_id = :task_id')
            ->execute($definition + [':updated_at' => $now]);
    }

    /** @return array<string,mixed>|null */
    public function find(string $taskId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM cms_core_scheduled_tasks WHERE task_id = :task_id LIMIT 1');
        $stmt->execute([':task_id' => $taskId]);
        $row = $stmt->fetch();
        $stmt->closeCursor();

        return is_array($row) ? $row : null;
    }

    /** @return list<array<string,mixed>> */
    public function due(int $limit = 20): array
    {
        return $this->selectDue($limit);
    }

    /** @return list<array<string,mixed>> */
    private function selectDue(int $limit, ?string $taskId = null): array
    {
        $now = gmdate('c');
        $sql = "SELECT * FROM cms_core_scheduled_tasks WHERE enabled = 1 AND next_run_at <= :due_at AND (lock_until IS NULL OR lock_until <= :unlocked_at)";
        if ($taskId !== null) {
            $sql .= " AND task_id = :task_id";
        }
        $stmt = $this->pdo->prepare($sql . " ORDER BY next_run_at ASC, id ASC LIMIT :limit");
        if ($taskId !== null) {
            $stmt->bindValue(':task_id', $taskId);
        }
        $stmt->bindValue(':due_at', $now);
        $stmt->bindValue(':unlocked_at', $now);
        $stmt->bindValue(':limit', max(1, min(100, $limit)), PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * @param list<string> $alignedTaskIds Tasks whose next run should use the next UTC interval boundary.
     * @return array{processed:int,succeeded:int,failed:int,missing:int}
     */
    public function runDue(int $limit = 20, array $alignedTaskIds = []): array
    {
        return $this->runSelected($this->due($limit), $alignedTaskIds);
    }

    /** @return array{processed:int,succeeded:int,failed:int,missing:int} */
    public function runDueTask(string $taskId, bool $alignToInterval = false): array
    {
        return $this->runSelected($this->selectDue(1, $taskId), $alignToInterval ? [$taskId] : []);
    }

    /**
     * @param list<array<string,mixed>> $tasks
     * @param list<string> $alignedTaskIds
     * @return array{processed:int,succeeded:int,failed:int,missing:int}
     */
    private function runSelected(array $tasks, array $alignedTaskIds): array
    {
        $processed = 0;
        $succeeded = 0;
        $failed = 0;
        $missing = 0;
        foreach ($tasks as $task) {
            $processed++;
            $taskId = (string) $task['task_id'];
            if (!$this->lock($taskId)) {
                continue;
            }
            $align = in_array($taskId, $alignedTaskIds, true);
            $handler = SchedulerTaskRegistry::get($taskId);
            if ($handler === null) {
                $this->finish($task, false, 'No scheduled task handler registered.', $align);
                $missing++;
                continue;
            }
            try {
                $payload = json_decode((string) $task['payload_json'], true, 512, JSON_THROW_ON_ERROR);
                $handler(is_array($payload) ? $payload : []);
                $this->finish($task, true, 'ok', $align);
                $succeeded++;
            } catch (\Throwable $exception) {
                $this->finish($task, false, (string) SecretRedactor::redact($exception->getMessage()), $align);
                $failed++;
            }
        }

        return ['processed' => $processed, 'succeeded' => $succeeded, 'failed' => $failed, 'missing' => $missing];
    }

    private function lock(string $taskId): bool
    {
        // Another worker may have completed the task since this worker's due scan.
        $now = time();
        $stmt = $this->pdo->prepare("UPDATE cms_core_scheduled_tasks SET lock_until = :lock_until, updated_at = :updated_at WHERE task_id = :task_id AND enabled = 1 AND next_run_at <= :due_at AND (lock_until IS NULL OR lock_until <= :now)");
        $stmt->execute([
            ':task_id' => $taskId,
            ':due_at' => gmdate('c', $now),
            ':now' => gmdate('c', $now),
            ':lock_until' => gmdate('c', $now + 300),
            ':updated_at' => gmdate('c', $now),
        ]);

        return $stmt->rowCount() > 0;
    }

    /** @param array<string,mixed> $task */
    private function finish(array $task, bool $success, string $result, bool $align): void
    {
        $interval = max(60, (int) ($task['interval_seconds'] ?? 60));
        $finished = time();
        $next = $align
            ? (intdiv($finished, $interval) + 1) * $interval
            : $finished + $interval;
        $this->pdo->prepare('UPDATE cms_core_scheduled_tasks SET lock_until = NULL, next_run_at = :next_run_at, last_run_at = :last_run_at, last_result = :last_result, last_error = :last_error, fail_count = :fail_count, updated_at = :updated_at WHERE task_id = :task_id')
            ->execute([
                ':task_id' => (string) $task['task_id'],
                ':next_run_at' => gmdate('c', $next),
                ':last_run_at' => gmdate('c', $finished),
                ':last_result' => $success ? substr($result, 0, 500) : 'failed',
                ':last_error' => $success ? null : substr($result, 0, 1000),
                ':fail_count' => $success ? 0 : ((int) ($task['fail_count'] ?? 0) + 1),
                ':updated_at' => gmdate('c', $finished),
            ]);
    }

    /** @param array<string,mixed> $payload */
    private function json(array $payload): string
    {
        try {
            return json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new SchedulerException('Scheduled task payload cannot be encoded.', 0, $exception);
        }
    }
}
