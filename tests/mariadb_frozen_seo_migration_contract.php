<?php

declare(strict_types=1);

$configFile = getenv('CMS_MARIADB_SEO_FIXTURE_CONFIG');
if (!$configFile) {
    echo "[SKIP] MariaDB fixture configuration is not supplied.\n";
    exit(0);
}
$config = require $configFile;
if (!preg_match('/^mysql:host=127\.0\.0\.1;port=[0-9]+;dbname=cms_mariadb_seo_[a-z0-9_]+;charset=utf8mb4$/D', $config['dsn'] ?? '')) {
    throw new RuntimeException('A disposable loopback database is required.');
}

$root = $argv[1] ?? dirname(__DIR__);
require $root . '/system/core/Bootstrap/autoload.php';

use Cms\Core\Migration\MigrationRunner;
use Cms\Core\Migration\MysqlHistoricalMigrationDialect;

$pdo = new PDO($config['dsn'], $config['username'], $config['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
$checks = [];
function check(bool $condition, string $label): void
{
    global $checks;
    if (!$condition) {
        throw new RuntimeException($label);
    }
    $checks[] = $label;
}

check(str_contains((string) $pdo->query('SELECT VERSION()')->fetchColumn(), 'MariaDB'), 'actual_mariadb_engine');
check((int) $pdo->query('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE()')->fetchColumn() === 0, 'empty_contract_database');
$directory = $root . '/system/migrations/';
$file = $directory . '2026_10_03_000003_seo_search_engine_p3.php';
$migration = require $file;
$mysqlOnly = require $directory . '2026_09_08_000006_ai_foundation_v1.php';
check(!MysqlHistoricalMigrationDialect::run($pdo, $mysqlOnly), 'mariadb_does_not_take_unrelated_mysql_adapters');

function metricsTable(PDO $pdo, string $charset): void
{
    // Only a fresh, test-owned table. Include url_path to reproduce the earlier interrupted DDL.
    $pdo->exec('CREATE TABLE cms_seo_keyword_metrics (
        keyword VARCHAR(191) NOT NULL, url_path VARCHAR(512) NOT NULL DEFAULT "",
        search_engine VARCHAR(32) NOT NULL, period_start VARCHAR(64) NOT NULL, period_end VARCHAR(64) NOT NULL,
        source VARCHAR(32) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=' . $charset);
}

function prefixes(PDO $pdo): array
{
    $rows = $pdo->query("SELECT SUB_PART FROM information_schema.statistics
        WHERE table_schema=DATABASE() AND table_name='cms_seo_keyword_metrics'
        AND index_name='cms_seo_keyword_metrics_p3_lookup_idx' ORDER BY seq_in_index")->fetchAll(PDO::FETCH_COLUMN);
    return array_map(static fn ($part): ?int => $part === null ? null : (int) $part, $rows);
}

metricsTable($pdo, 'utf8mb4');
$head = '/' . str_repeat('界', 498);
$paths = [$head . '-甲', $head . '-乙'];
$insert = $pdo->prepare("INSERT INTO cms_seo_keyword_metrics
    (keyword,url_path,search_engine,period_start,period_end,source) VALUES ('test',?,'test','start','end','fixture')");
foreach ($paths as $path) {
    $insert->execute([$path]);
}
$runner = new MigrationRunner($pdo, [$migration]);
check($runner->run() === 1 && $runner->run() === 0, 'interrupted_ddl_resumes_and_full_runner_is_idempotent');
check(prefixes($pdo) === [null,191,null,null,null,null], 'mariadb_non_unique_lookup_uses_expected_prefix');
check(MysqlHistoricalMigrationDialect::run($pdo, $migration), 'compatible_installed_prefix_is_reused');
$lookup = $pdo->prepare("SELECT url_path FROM cms_seo_keyword_metrics WHERE keyword='test' AND url_path=?
    AND search_engine='test' AND period_start='start' AND period_end='end' AND source='fixture'");
foreach ($paths as $path) {
    $lookup->execute([$path]);
    check($lookup->fetchAll(PDO::FETCH_COLUMN) === [$path], 'full_path_equality_distinguishes_shared_index_prefix');
}
$lookup->closeCursor();

$pdo->exec('DROP TABLE cms_seo_keyword_metrics');
metricsTable($pdo, 'latin1');
$pdo->exec('CREATE INDEX cms_seo_keyword_metrics_p3_lookup_idx ON cms_seo_keyword_metrics
    (keyword,url_path,search_engine,period_start,period_end,source)');
check(MysqlHistoricalMigrationDialect::run($pdo, $migration)
    && prefixes($pdo) === [null,null,null,null,null,null], 'compatible_legacy_full_index_is_preserved');
$pdo->exec('DROP INDEX cms_seo_keyword_metrics_p3_lookup_idx ON cms_seo_keyword_metrics');
$pdo->exec('CREATE INDEX cms_seo_keyword_metrics_p3_lookup_idx ON cms_seo_keyword_metrics (keyword,url_path(32))');
try {
    MysqlHistoricalMigrationDialect::run($pdo, $migration);
    throw new LogicException('Unexpected acceptance of an incompatible index');
} catch (RuntimeException $error) {
    check(str_contains($error->getMessage(), 'SEO lookup index is incompatible') && prefixes($pdo) === [null,32],
        'incompatible_existing_index_fails_without_rewriting_it');
}

$directory = sys_get_temp_dir() . '/mariadb-frozen-' . bin2hex(random_bytes(8));
mkdir($directory, 0700);
$copy = $directory . '/' . basename($file);
file_put_contents($copy, file_get_contents($file) . "\n// changed local fixture only\n");
try {
    MysqlHistoricalMigrationDialect::run($pdo, require $copy);
    throw new LogicException('Unexpected acceptance of modified frozen migration');
} catch (RuntimeException $error) {
    check(str_contains($error->getMessage(), 'checksum mismatch'), 'changed_frozen_source_is_refused');
} finally {
    unlink($copy);
    rmdir($directory);
}

echo json_encode(['status'=>'PASS', 'checks'=>$checks], JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR), PHP_EOL;
