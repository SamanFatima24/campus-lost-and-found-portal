<?php

namespace App\Services;

class LocalEmailLinkReader
{
    private const MAX_LOG_BYTES = 262144;

    public function __construct(private readonly ?string $logPath = null) {}

    public function latest(): array
    {
        if (config('mail.default') !== 'log') {
            return $this->emptyResult('This page reads email links only when MAIL_MAILER=log.');
        }

        $path = $this->logPath ?? storage_path('logs/laravel.log');

        if (! is_file($path)) {
            return $this->emptyResult('The local Laravel log is missing. Generate an email and refresh this page.');
        }

        if (! is_readable($path)) {
            return $this->emptyResult('The local Laravel log cannot be read. Check its file permissions.');
        }

        $handle = @fopen($path, 'rb');

        if ($handle === false) {
            return $this->emptyResult('The local Laravel log cannot be read. Check its file permissions.');
        }

        try {
            $fileStats = fstat($handle);

            if ($fileStats === false) {
                return $this->emptyResult('The local Laravel log cannot be read. Check its file permissions.');
            }

            $offset = max(0, $fileStats['size'] - self::MAX_LOG_BYTES);

            if (fseek($handle, $offset) !== 0) {
                return $this->emptyResult('The local Laravel log cannot be read. Check its file permissions.');
            }

            if ($offset > 0) {
                fgets($handle);
            }

            $contents = stream_get_contents($handle, self::MAX_LOG_BYTES);
        } finally {
            fclose($handle);
        }

        if ($contents === false) {
            return $this->emptyResult('The local Laravel log cannot be read. Check its file permissions.');
        }

        $entries = preg_split(
            '/(?=^\[\d{4}-\d{2}-\d{2} [^\]]+\]\s+\S+\.[A-Z]+:)/m',
            $contents,
            -1,
            PREG_SPLIT_NO_EMPTY
        ) ?: [];

        if ($offset > 0) {
            array_shift($entries);
        }

        $verificationLink = null;
        $passwordResetLink = null;

        foreach (array_reverse($entries) as $entry) {
            if ($verificationLink === null && preg_match('/^Subject:\s*Verify your email address\s*$/mi', $entry)) {
                $verificationLink = $this->extractLink($entry, 'verification');
            }

            if ($passwordResetLink === null && preg_match('/^Subject:\s*Reset your password\s*$/mi', $entry)) {
                $passwordResetLink = $this->extractLink($entry, 'password-reset');
            }

            if ($verificationLink !== null && $passwordResetLink !== null) {
                break;
            }
        }

        return [
            'verificationLink' => $verificationLink,
            'passwordResetLink' => $passwordResetLink,
            'statusMessage' => $verificationLink === null && $passwordResetLink === null
                ? 'No recent verification or password reset links were found.'
                : null,
        ];
    }

    private function extractLink(string $entry, string $type): ?array
    {
        $expectedUrl = parse_url((string) config('app.url'));

        if (! is_array($expectedUrl) || empty($expectedUrl['host']) || empty($expectedUrl['scheme'])) {
            return null;
        }

        preg_match_all('~https?://[^\s<>"\']+~i', $entry, $matches);

        foreach ($matches[0] as $candidate) {
            $url = rtrim(
                html_entity_decode($candidate, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                '.,);]'
            );
            $parts = parse_url($url);

            if (! is_array($parts)
                || ! $this->hasExpectedOrigin($parts, $expectedUrl)) {
                continue;
            }

            $path = $parts['path'] ?? '';
            $query = [];
            parse_str($parts['query'] ?? '', $query);

            if ($type === 'verification'
                && preg_match('~(?:^|/)email/verify/\d+/[a-f0-9]{40}$~i', $path)
                && isset($query['expires'], $query['signature'])) {
                return $this->linkData($url, $entry);
            }

            if ($type === 'password-reset'
                && preg_match('~(?:^|/)reset-password/[^/]+$~i', $path)
                && filter_var($query['email'] ?? null, FILTER_VALIDATE_EMAIL)) {
                return $this->linkData($url, $entry);
            }
        }

        return null;
    }

    private function hasExpectedOrigin(array $url, array $expectedUrl): bool
    {
        if (strcasecmp($url['scheme'] ?? '', $expectedUrl['scheme'] ?? '') !== 0
            || ($url['port'] ?? null) !== ($expectedUrl['port'] ?? null)) {
            return false;
        }

        $host = strtolower(trim($url['host'] ?? '', '[]'));
        $expectedHost = strtolower(trim($expectedUrl['host'] ?? '', '[]'));

        if ($host === $expectedHost) {
            return true;
        }

        $loopbackHosts = ['localhost', '127.0.0.1', '::1'];

        return in_array($host, $loopbackHosts, true)
            && in_array($expectedHost, $loopbackHosts, true);
    }

    private function linkData(string $url, string $entry): array
    {
        preg_match('/^\[([^\]]+)\]/', $entry, $matches);

        return [
            'url' => $url,
            'sentAt' => $matches[1] ?? null,
        ];
    }

    private function emptyResult(string $message): array
    {
        return [
            'verificationLink' => null,
            'passwordResetLink' => null,
            'statusMessage' => $message,
        ];
    }
}
