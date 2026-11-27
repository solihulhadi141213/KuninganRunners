<?php

declare(strict_types=1);

use Dotenv\Dotenv;

const REQUIRED_ENV_KEYS = [
    'API_SERVER_URL' => 'URL server API',
    'API_USER_KEY' => 'API user key',
    'API_PASSWORD' => 'API password',
];

function runInstallCommand(string $command, string $label): void
{
    echo PHP_EOL . "==> {$label}" . PHP_EOL;
    passthru($command, $exitCode);

    if ($exitCode !== 0) {
        throw new RuntimeException("Perintah gagal: {$label} (kode keluar {$exitCode}).");
    }
}

function readInput(string $prompt): string
{
    fwrite(STDOUT, $prompt);
    $input = fgets(STDIN);

    if ($input === false) {
        throw new RuntimeException('Input CLI berakhir sebelum instalasi selesai.');
    }

    return trim($input);
}

function readRequiredValue(string $key, string $label): string
{
    do {
        $value = readInput("{$label}: ");

        if ($value === '') {
            fwrite(STDOUT, "Nilai {$key} tidak boleh kosong." . PHP_EOL);
        }
    } while ($value === '');

    return $value;
}

function normalizeApiUrl(string $url): ?string
{
    $url = rtrim(trim($url), '/');
    $parts = parse_url($url);

    if (
        filter_var($url, FILTER_VALIDATE_URL) === false
        || !is_array($parts)
        || !isset($parts['scheme'], $parts['host'])
        || !in_array(strtolower($parts['scheme']), ['http', 'https'], true)
        || isset($parts['user'])
        || isset($parts['pass'])
        || isset($parts['query'])
        || isset($parts['fragment'])
    ) {
        return null;
    }

    return $url;
}

function validateApiCredentials(array $credentials): array
{
    $response = GenerateXtoken(
        $credentials['API_SERVER_URL'],
        $credentials['API_USER_KEY'],
        $credentials['API_PASSWORD']
    );

    if (!is_string($response)) {
        return [false, 'Backend tidak mengembalikan respons yang valid.'];
    }

    $payload = json_decode($response, true);

    if (!is_array($payload) || json_last_error() !== JSON_ERROR_NONE) {
        return [false, 'Backend tidak dapat diakses atau mengembalikan respons yang tidak valid.'];
    }

    if ((string) ($payload['response']['code'] ?? '') !== '200') {
        return [false, 'Backend menolak kredensial atau koneksi gagal.'];
    }

    if (empty($payload['metadata']['x-token'])) {
        return [false, 'Backend tidak mengembalikan token autentikasi.'];
    }

    return [true, 'Koneksi API berhasil.'];
}

function quoteEnvValue(string $value): string
{
    $encoded = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    if ($encoded === false) {
        throw new RuntimeException('Nilai konfigurasi tidak dapat ditulis ke file .env.');
    }

    return str_replace('$', '\\$', $encoded);
}

function saveEnvValues(string $path, string $contents, array $values): void
{
    $lines = preg_split('/\r\n|\n|\r/', $contents);
    $written = [];
    $updatedLines = [];

    foreach ($lines as $line) {
        $matchedKey = null;

        foreach (array_keys(REQUIRED_ENV_KEYS) as $key) {
            if (preg_match('/^\s*(?:export\s+)?' . preg_quote($key, '/') . '\s*=/', $line)) {
                $matchedKey = $key;
                break;
            }
        }

        if ($matchedKey === null) {
            $updatedLines[] = $line;
            continue;
        }

        if (!isset($written[$matchedKey])) {
            $updatedLines[] = $matchedKey . '=' . quoteEnvValue($values[$matchedKey]);
            $written[$matchedKey] = true;
        }
    }

    foreach (array_keys(REQUIRED_ENV_KEYS) as $key) {
        if (!isset($written[$key])) {
            $updatedLines[] = $key . '=' . quoteEnvValue($values[$key]);
        }
    }

    $updatedContents = implode(PHP_EOL, $updatedLines) . PHP_EOL;

    if (file_put_contents($path, $updatedContents, LOCK_EX) === false) {
        throw new RuntimeException('Tidak dapat menyimpan konfigurasi ke file .env.');
    }
}

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("Installer hanya dapat dijalankan melalui CLI." . PHP_EOL);
}

chdir(__DIR__);

try {
    runInstallCommand('composer install --no-interaction --prefer-dist', 'Memasang dependensi Composer');

    $npmCommand = is_file(__DIR__ . '/package-lock.json')
        ? 'npm ci --no-audit --no-fund'
        : 'npm install --no-audit --no-fund';
    runInstallCommand($npmCommand, 'Memasang dependensi NPM');

    require_once __DIR__ . '/vendor/autoload.php';
    require_once __DIR__ . '/_Config/GlobalFunction.php';

    $envPath = __DIR__ . '/.env';

    if (!is_file($envPath)) {
        $initialEnv = implode(PHP_EOL, array_map(
            static fn (string $key): string => $key . '=',
            array_keys(REQUIRED_ENV_KEYS)
        )) . PHP_EOL;

        if (file_put_contents($envPath, $initialEnv, LOCK_EX) === false) {
            throw new RuntimeException('Tidak dapat membuat file .env.');
        }

        if (PHP_OS_FAMILY !== 'Windows' && !chmod($envPath, 0600)) {
            throw new RuntimeException('Tidak dapat mengatur izin aman untuk file .env.');
        }
    }

    $envContents = file_get_contents($envPath);

    if ($envContents === false) {
        throw new RuntimeException('Tidak dapat membaca file .env.');
    }

    try {
        $envValues = Dotenv::parse($envContents);
    } catch (Throwable) {
        throw new RuntimeException('Format file .env tidak valid. Perbaiki formatnya lalu jalankan installer kembali.');
    }

    $credentials = [];
    foreach (array_keys(REQUIRED_ENV_KEYS) as $key) {
        $credentials[$key] = trim((string) ($envValues[$key] ?? ''));
    }

    $retryAllValues = false;

    while (true) {
        foreach (REQUIRED_ENV_KEYS as $key => $label) {
            if ($retryAllValues || $credentials[$key] === '') {
                $credentials[$key] = readRequiredValue($key, $label);
            }
        }

        $normalizedUrl = normalizeApiUrl($credentials['API_SERVER_URL']);

        if ($normalizedUrl === null) {
            $isValid = false;
            $validationMessage = 'API_SERVER_URL harus berupa URL HTTP atau HTTPS yang valid tanpa query atau fragment.';
        } else {
            $credentials['API_SERVER_URL'] = $normalizedUrl;
            [$isValid, $validationMessage] = validateApiCredentials($credentials);
        }

        if ($isValid) {
            break;
        }

        fwrite(STDOUT, $validationMessage . PHP_EOL);

        if (strtolower(readInput('Masukkan ulang semua nilai? [y/N]: ')) !== 'y') {
            throw new RuntimeException('Konfigurasi API belum berhasil divalidasi; file .env tidak diperbarui.');
        }

        $retryAllValues = true;
    }

    saveEnvValues($envPath, $envContents, $credentials);
    echo PHP_EOL . "Instalasi selesai. Dependensi terpasang dan koneksi API berhasil divalidasi." . PHP_EOL;
} catch (Throwable $exception) {
    fwrite(STDERR, PHP_EOL . 'Instalasi gagal: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}