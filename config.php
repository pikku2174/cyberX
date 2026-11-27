<?php
declare(strict_types=1);

/*
 * Set a strong dashboard password before exposing this application publicly.
 * Example:
 *   export CYBERX_ADMIN_PASSWORD='a-long-unique-password'
 * Do not commit your real password to GitHub.
 */
const CYBERX_LOG_FILE = __DIR__ . '/logs/visitors.json';

function cyberx_admin_password(): string {
    $value = getenv('CYBERX_ADMIN_PASSWORD');
    return is_string($value) ? $value : '';
}

function cyberx_load_visits(): array {
    if (!is_file(CYBERX_LOG_FILE)) return [];
    $raw = file_get_contents(CYBERX_LOG_FILE);
    if ($raw === false || trim($raw) === '') return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function cyberx_save_visit(array $visit): bool {
    $dir = dirname(CYBERX_LOG_FILE);
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) return false;
    $visits = cyberx_load_visits();
    $visits[] = $visit;
    return file_put_contents(
        CYBERX_LOG_FILE,
        json_encode($visits, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
        LOCK_EX
    ) !== false;
}
