<?php

declare(strict_types=1);

namespace Cms\Core\Market;

final class RemotePackageDownloader
{
    private const MAX_PACKAGE_BYTES = 500000000;
    /** @param list<string> $allowedHosts */
    public function __construct(
        private readonly string $targetDir,
        private readonly array $allowedHosts = [],
        private readonly ?DownloadProgressRepository $progress = null,
    ) {
    }

    public function download(string $url, string $expectedSha256 = ''): string
    {
        $downloadId = hash('sha256', $url . microtime(true));
        $this->progress?->record($downloadId, 'Started', ['url' => $url]);
        $parts = parse_url($url);
        $scheme = is_array($parts) ? (string) ($parts['scheme'] ?? '') : '';
        $host = is_array($parts) ? (string) ($parts['host'] ?? '') : '';
        $isLocalHttp = $scheme === 'http' && in_array($host, ['127.0.0.1', 'localhost', '::1'], true);
        if (!in_array($scheme, ['https', 'file'], true) && !$isLocalHttp) {
            throw new MarketException('Package download URL must be https or file.');
        }
        if ($scheme === 'https' && $this->allowedHosts !== [] && !in_array($host, $this->allowedHosts, true)) {
            throw new MarketException('Package download host is not allowed.');
        }

        if (!is_dir($this->targetDir)) {
            mkdir($this->targetDir, 0755, true);
        }

        $target = $this->targetDir . '/remote-' . bin2hex(random_bytes(8)) . '.zip';
        $context = stream_context_create(['http' => ['timeout' => 15, 'follow_location' => 0]]);
        $input = @fopen($url, 'rb', false, $context);
        if ($input === false) {
            $this->progress?->record($downloadId, 'Failed', ['url' => $url, 'error' => 'read_failed']);
            throw new MarketException('Unable to download package.');
        }
        $output = @fopen($target, 'xb');
        if ($output === false) {
            fclose($input);
            $this->progress?->record($downloadId, 'Failed', ['url' => $url, 'error' => 'write_failed']);
            throw new MarketException('Unable to save downloaded package.');
        }
        $bytes = false;
        $complete = false;
        try {
            $bytes = stream_copy_to_stream($input, $output, self::MAX_PACKAGE_BYTES + 1);
            // The file stream's optimized copy may not set EOF until a final read.
            $ended = feof($input) || (is_int($bytes) && $bytes <= self::MAX_PACKAGE_BYTES && fread($input, 1) === '' && feof($input));
            $complete = is_int($bytes) && $ended && fflush($output);
        } catch (\Throwable) {
            $complete = false;
        } finally {
            fclose($output);
            fclose($input);
        }
        if (is_int($bytes) && $bytes > self::MAX_PACKAGE_BYTES) {
            @unlink($target);
            $this->progress?->record($downloadId, 'Failed', ['url' => $url, 'error' => 'size_limit']);
            throw new MarketException('Downloaded package exceeds 500 MB.');
        }
        if (!$complete) {
            @unlink($target);
            $this->progress?->record($downloadId, 'Failed', ['url' => $url, 'error' => 'read_failed']);
            throw new MarketException('Unable to download package.');
        }
        $sha256 = hash_file('sha256', $target);
        if (!is_string($sha256) || ($expectedSha256 !== '' && !hash_equals($expectedSha256, $sha256))) {
            @unlink($target);
            $this->progress?->record($downloadId, 'Failed', ['url' => $url, 'error' => 'hash_mismatch']);
            throw new MarketException('Downloaded package hash mismatch.');
        }
        $this->progress?->record($downloadId, 'Completed', [
            'url' => $url,
            'path' => $target,
            'bytes' => $bytes,
            'sha256' => $sha256,
        ]);

        return $target;
    }
}
