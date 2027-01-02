<?php

declare(strict_types=1);

namespace Cms\Core\Http;

final class Request
{
    /** @param array<string, mixed> $query @param array<string, mixed> $body @param array<string, mixed> $server */
    public function __construct(
        public readonly string $method,
        public readonly string $path,
        public readonly array $query = [],
        public readonly array $body = [],
        public readonly array $server = [],
        private readonly string $rawBody = '',
    ) {
    }

    public static function capture(): self
    {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $path = parse_url($uri, PHP_URL_PATH);

        $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        $contentType = (string) ($_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '');
        $mediaType = strtolower(trim(explode(';', $contentType, 2)[0]));
        // PHP already handles POST multipart fields and uploaded temporary files.
        // With native POST parsing enabled, php://input is not the raw multipart body.
        // Never try to read that stream again, including when PHP rejected an oversized POST.
        $nativeMultipart = $method === 'POST'
            && $mediaType === 'multipart/form-data'
            && filter_var(ini_get('enable_post_data_reading'), FILTER_VALIDATE_BOOLEAN);
        $rawBody = $nativeMultipart ? '' : (string) file_get_contents('php://input');
        $body = self::captureBody($method, $_POST, $contentType, $rawBody);

        return new self(
            $method,
            self::normalizePath(is_string($path) ? $path : '/'),
            $_GET,
            $body,
            $_SERVER,
            $rawBody,
        );
    }

    public static function normalizePath(string $path): string
    {
        $path = '/' . ltrim($path, '/');
        $path = rtrim($path, '/');

        return $path === '' ? '/' : $path;
    }

    /** @param array<string,mixed> $post @return array<string,mixed> */
    public static function captureBody(string $method, array $post, string $contentType, string $rawBody): array
    {
        $method = strtoupper($method);
        $contentType = strtolower($contentType);
        if ($post !== [] || !in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return $post;
        }
        if ($contentType !== '' && str_contains($contentType, 'application/json')) {
            $decoded = json_decode($rawBody, true);

            return is_array($decoded) ? $decoded : [];
        }
        if ($contentType !== '' && !str_contains($contentType, 'application/x-www-form-urlencoded')) {
            return [];
        }

        parse_str($rawBody, $parsed);

        return is_array($parsed) ? $parsed : [];
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $this->query[$key] ?? $default;
    }

    public function rawBody(): string
    {
        return $this->rawBody;
    }

    public function withPath(string $path): self
    {
        $server = $this->server;
        $server['DAIYING_ORIGINAL_PATH'] = $this->path;

        return new self(
            $this->method,
            self::normalizePath($path),
            $this->query,
            $this->body,
            $server,
            $this->rawBody,
        );
    }
}
