<?php
declare(strict_types=1);

require dirname(__DIR__) . '/system/core/Bootstrap/autoload.php';

use Cms\Core\Market\InstallAuthorization;
use Cms\Core\Market\MarketException;
use Cms\Core\Market\MarketPackageInstaller;
use Cms\Core\Market\RemotePackageDownloader;
use Cms\Core\Market\ReviewSubmissionClient;
use Cms\Core\Plugin\LocalPluginPackageInstaller;

function requireCheck(bool $condition, string $label): void {
    if (!$condition) { throw new RuntimeException($label); }
    echo 'PASS ' . $label . PHP_EOL;
}
function removeCapacityFixture(string $path): void {
    if (!is_dir($path)) { return; }
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($iterator as $item) { $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname()); }
    rmdir($path);
}
$tmp = sys_get_temp_dir() . '/ordinary-market-capacity-' . bin2hex(random_bytes(8));
mkdir($tmp, 0700);
try {
    requireCheck(LocalPluginPackageInstaller::MAX_ZIP_BYTES === 500000000, 'exact decimal market upload cap');
    $zipPath = $tmp . '/package.zip';
    $payload = 'Ordinary non-executable fixture';
    $extension = 'sample.capacity';
    $assetPath = 'content/plugins/' . $extension . '/data/ordinary.txt';
    $manifest = ['extension_id'=>$extension, 'type'=>'plugin', 'version'=>'1.0.0', 'source'=>'official_market', 'review_status'=>'published', 'core'=>'>=1.2.0','php'=>'>=8.3.0','dependencies'=>[], 'files'=>[$assetPath=>hash('sha256',$payload)]];
    $zip = new ZipArchive();
    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) { throw new RuntimeException('fixture creation failed'); }
    $zip->addFromString('market-package.json', json_encode($manifest, JSON_THROW_ON_ERROR));
    $zip->addFromString($assetPath, $payload);
    $zip->close();
    $sha = hash_file('sha256',$zipPath);
    $download = new RemotePackageDownloader($tmp . '/download');
    $copy = $download->download('file://' . $zipPath, $sha);
    requireCheck(hash_file('sha256', $copy) === $sha, 'normal download preserves the authorized package bytes');
    $authorization = new InstallAuthorization('synthetic-fixture-token','https://example.invalid/ordinary.zip',gmdate('c',time()+3600),$sha,'synthetic-fixture',[]);
    $plan = (new MarketPackageInstaller($tmp))->verifyAndPlan($copy, $authorization);
    requireCheck($plan['extension_id'] === $extension && $plan['version'] === '1.0.0', 'normal market verify and plan works after streaming download');
    $oversize = $tmp . '/ordinary-size-boundary.zip';
    $fd=fopen($oversize,'wb');ftruncate($fd,500000001);fclose($fd);
    try {
        // No service is contacted: the size is checked before multipart transport.
        (new ReviewSubmissionClient('http://127.0.0.1:1'))->submit([], ['name'=>'ordinary.zip','tmp_name'=>$oversize]);
        throw new RuntimeException('oversized submission unexpectedly accepted');
    } catch (MarketException $e) {
        requireCheck(str_contains($e->getMessage(),'500 MB'), 'oversized package refused before review submission');
    }
} finally {
    removeCapacityFixture($tmp);
}
