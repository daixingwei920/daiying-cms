<?php
declare(strict_types=1);

use Cms\Core\Events\EventDispatcher;
use Cms\Core\Logging\FileLogger;
use Cms\Core\Migration\MigrationRunner;
use Cms\Core\Plugin\{BlockRegistry, PluginManager, PluginRuntimeRegistry};
use Cms\Core\Scheduler\{ScheduledTask, SchedulerService, SchedulerTaskRegistry};

$source = dirname(__DIR__);
require $source . '/system/core/Bootstrap/autoload.php';

function checked(bool $condition, string $label): void
{
    if (!$condition) {
        throw new RuntimeException($label);
    }
    echo '[PASS] ', $label, PHP_EOL;
}

function sqliteConnection(string $fixture): PDO
{
    $pdo = new PDO('sqlite:' . $fixture . '/test.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA busy_timeout = 60');
    return $pdo;
}

/** @return array{booted:int,route_count:int,changes:int} */
function bootFixture(PDO $pdo, string $fixture): array
{
    SchedulerTaskRegistry::clear();
    $runtime = new PluginRuntimeRegistry();
    $manager = new PluginManager($fixture . '/plugins', $pdo, new FileLogger($fixture . '/boot.log'),
        new EventDispatcher(), new BlockRegistry(), $runtime);
    $before = (int) $pdo->query('SELECT total_changes()')->fetchColumn();
    return [
        'booted' => $manager->bootEnabled(),
        'route_count' => count($runtime->routes()),
        'changes' => (int) $pdo->query('SELECT total_changes()')->fetchColumn() - $before,
    ];
}

if (($argv[1] ?? '') === '--boot-worker') {
    $fixture = $argv[2];
    if (dirname($fixture) !== rtrim(sys_get_temp_dir(), '/') || !str_starts_with(basename($fixture), 'daiying-scheduler-contention-')) {
        throw new RuntimeException('Isolated fixture required');
    }
    echo json_encode(bootFixture(sqliteConnection($fixture), $fixture), JSON_THROW_ON_ERROR);
    exit;
}

$fixture = rtrim(sys_get_temp_dir(), '/') . '/daiying-scheduler-contention-' . bin2hex(random_bytes(8));
$plugin = $fixture . '/plugins/fixture.novel';
mkdir($plugin, 0700, true);
$notes = <<<'SOURCE'
<?php
return static function (\Cms\Core\Plugin\PluginContext $context): void {
    if (is_file(__DIR__ . '/fail')) {
        throw new RuntimeException('database is locked');
    }
    $context->registerScheduledTask('fixture.novel.publish', 60, static function (): void {});
    $context->registerScheduledTask('fixture.novel.writer', is_file(__DIR__ . '/v2') ? 120 : 60, static function (): void {});
    $context->frontRoute('GET', '/novels', static fn (): \Cms\Core\Http\Response => new \Cms\Core\Http\Response('fixture', 200));
};
SOURCE;
file_put_contents($plugin . '/plugin.php', $notes);
file_put_contents($plugin . '/plugin.json', json_encode([
    'plugin_id' => 'fixture.novel', 'name' => 'Novel fixture', 'version' => '1.0.0',
    'author' => 'Test', 'core' => ['min' => '1.2.80'], 'php' => '8.3.0', 'entry' => 'plugin.php',
    'capabilities' => ['scheduler.register'],
], JSON_THROW_ON_ERROR));

try {
    $pdo = sqliteConnection($fixture);
    $migrations = [
        '2026_08_12_000001_core_schema',
        '2026_08_12_000003_plugin_schema',
        '2026_08_29_000004_differentiation_platform_schema',
        '2026_09_08_000005_core_scheduler_foundation',
    ];
    (new MigrationRunner($pdo, array_map(static fn (string $path) => require $path,
        array_map(static fn (string $name): string => $source . '/system/migrations/' . $name . '.php', $migrations))))->run();
    $pdo->exec("INSERT INTO cms_plugins(plugin_id,name,version,author,status,trust_level,capabilities_json,installed_at,updated_at)
        VALUES('fixture.novel','Novel fixture','1.0.0','Test','Enabled','api','[\"scheduler.register\"]','before','before')");
    checked(bootFixture($pdo, $fixture) === ['booted' => 1, 'route_count' => 1, 'changes' => 2],
        'Initial boot registers two task rows and the public route');

    $pdo->exec("UPDATE cms_core_scheduled_tasks SET next_run_at='2000-01-01T00:00:00+00:00', updated_at='sentinel',
        last_run_at='1999-12-31T23:59:00+00:00', last_result='failed', last_error='previous error', fail_count=3");
    $taskRows = static fn (): array => $pdo->query('SELECT * FROM cms_core_scheduled_tasks ORDER BY task_id')->fetchAll();
    $tasksBefore = $taskRows();
    checked(bootFixture($pdo, $fixture) === ['booted' => 1, 'route_count' => 1, 'changes' => 0]
        && $taskRows() === $tasksBefore, 'Warm boot performs zero database writes and preserves task history');

    $blocker = sqliteConnection($fixture);
    $blocker->exec('BEGIN IMMEDIATE');
    $workers = [];
    try {
        for ($i = 0; $i < 12; $i++) {
            $process = proc_open([PHP_BINARY, __FILE__, '--boot-worker', $fixture],
                [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
            if (!is_resource($process)) {
                throw new RuntimeException('Cannot start concurrent worker');
            }
            $workers[] = [$process, $pipes];
        }
        $parallelPass = true;
        foreach ($workers as [$process, $pipes]) {
            $result = stream_get_contents($pipes[1]);
            $errors = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $parallelPass = proc_close($process) === 0 && $errors === ''
                && json_decode($result, true) === ['booted' => 1, 'route_count' => 1, 'changes' => 0]
                && $parallelPass;
        }
        checked($parallelPass, 'All 12 concurrent warm boots load the route with zero writes under a real SQLite writer lock');

        touch($plugin . '/v2');
        for ($i = 0; $i < 4; $i++) {
            $result = bootFixture($pdo, $fixture);
            if ($result !== ['booted' => 0, 'route_count' => 0, 'changes' => 0]) {
                throw new RuntimeException('Busy boot must defer without database writes');
            }
        }
        $state = $pdo->query("SELECT status, runtime_status, runtime_failure_count FROM cms_plugins WHERE plugin_id='fixture.novel'")->fetch();
        checked($state === ['status' => 'Enabled', 'runtime_status' => 'OK', 'runtime_failure_count' => 0]
            && (int) $pdo->query('SELECT COUNT(*) FROM cms_plugin_runtime_failures')->fetchColumn() === 0
            && substr_count(file_get_contents($fixture . '/boot.log'), 'Plugin bootstrap deferred by SQLite contention') === 4,
            'Four real busy startup failures leave the circuit breaker untouched');
    } finally {
        $blocker->exec('ROLLBACK');
    }

    checked(bootFixture($pdo, $fixture) === ['booted' => 1, 'route_count' => 1, 'changes' => 1],
        'First boot after unlocking loads the route and persists just the changed task definition');
    $changed = $taskRows();
    $keys = array_flip(['interval_seconds', 'updated_at']);
    checked($changed[0] === $tasksBefore[0]
        && array_diff_key($changed[1], $keys) === array_diff_key($tasksBefore[1], $keys)
        && (int) $changed[1]['interval_seconds'] === 120,
        'Changing task registration preserves its due time, history and lease fields');
    $scheduler = new SchedulerService($pdo);
    checked($scheduler->runDueTask('fixture.novel.publish')['succeeded'] === 1
        && $scheduler->runDueTask('fixture.novel.publish')['processed'] === 0,
        'The recovered scheduler runs a due publication handler only once');

    // Force a competing registration between the first process's SELECT and INSERT.
    $competing = new class('sqlite:' . $fixture . '/test.sqlite') extends PDO {
        public ?Closure $beforeInsert = null;
        public function prepare(string $query, array $options = []): PDOStatement|false
        {
            if ($this->beforeInsert !== null && str_starts_with($query, 'INSERT INTO cms_core_scheduled_tasks')) {
                $insert = $this->beforeInsert;
                $this->beforeInsert = null;
                $insert();
            }
            return parent::prepare($query, $options);
        }
    };
    $competing->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $task = new ScheduledTask('fixture.novel.race', 'fixture.novel', 60);
    $competing->beforeInsert = static fn () => $scheduler->register($task);
    (new SchedulerService($competing))->register($task);
    checked((int) $pdo->query("SELECT COUNT(*) FROM cms_core_scheduled_tasks WHERE task_id='fixture.novel.race'")->fetchColumn() === 1
        && (int) $competing->query('SELECT total_changes()')->fetchColumn() === 0,
        'Concurrent first registration converges on one task without a follow-up write');

    touch($plugin . '/fail');
    bootFixture($pdo, $fixture);
    unlink($plugin . '/fail');
    $blocker->exec('BEGIN IMMEDIATE');
    try {
        checked(bootFixture($pdo, $fixture) === ['booted' => 1, 'route_count' => 1, 'changes' => 0]
            && (int) $pdo->query('SELECT COUNT(*) FROM cms_plugin_runtime_failures')->fetchColumn() === 1,
            'A busy diagnostic reset preserves the successful in-process route and the prior failure history');
    } finally {
        $blocker->exec('ROLLBACK');
    }
    checked(bootFixture($pdo, $fixture)['booted'] === 1
        && (int) $pdo->query("SELECT runtime_failure_count FROM cms_plugins WHERE plugin_id='fixture.novel'")->fetchColumn() === 0,
        'The diagnostic counter resets after unlocking');

    touch($plugin . '/fail');
    for ($i = 0; $i < 3; $i++) {
        bootFixture($pdo, $fixture);
    }
    $state = $pdo->query("SELECT status, runtime_failure_count FROM cms_plugins WHERE plugin_id='fixture.novel'")->fetch();
    checked($state === ['status' => 'AutoDisabled', 'runtime_failure_count' => 3],
        'Ordinary plugin exceptions still trigger the circuit breaker even with the same message text');
} finally {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($fixture, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($files as $file) {
        $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
    }
    rmdir($fixture);
}
