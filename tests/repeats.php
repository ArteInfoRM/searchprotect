<?php
/**
 * Exercise the file counters with independent worker processes.
 *
 * @copyright 2026 Tecnoacquisti.com
 * @license MIT
 */
if (PHP_SAPI !== 'cli') {
    exit;
}

define('_PS_VERSION_', '8.2.0');
define('_PS_ROOT_DIR_', sys_get_temp_dir() . '/searchprotect-' . bin2hex(random_bytes(8)));
define('_COOKIE_KEY_', bin2hex(random_bytes(32)));
require dirname(__DIR__) . '/SearchProtectCounters.php';

$dir = _PS_ROOT_DIR_ . '/var/cache';
mkdir($dir, 0700, true);
try {
    $counter = new SearchProtectCounters(1);
    $ip = '192.0.2.10';
    $term = 'results:1:sample';
    $workers = function_exists('pcntl_fork') ? 24 : 1;
    $allowed = 0;
    $children = [];
    for ($i = 0; $i < $workers; ++$i) {
        $pid = $workers > 1 ? pcntl_fork() : 0;
        if ($pid < 0) {
            throw new RuntimeException('Cannot start test worker');
        }
        if ($pid > 0) {
            $children[] = $pid;

            continue;
        }
        for ($j = $i; $j < 431; $j += $workers) {
            if (!$counter->repeated($ip, $term, 5)) {
                ++$allowed;
            }
        }
        if ($workers > 1) {
            exit($allowed);
        }
    }
    foreach ($children as $pid) {
        pcntl_waitpid($pid, $status);
        if (!pcntl_wifexited($status)) {
            throw new RuntimeException('Worker failed');
        }
        $allowed += pcntl_wexitstatus($status);
    }
    if ($allowed !== 5) {
        throw new RuntimeException('Unexpected number of allowed attempts: ' . $allowed);
    }
    $file = glob($dir . '/*.json')[0];
    $raw = file_get_contents($file);
    $data = json_decode($raw, true);
    if (strpos($raw, $ip) !== false || strpos($raw, $term) !== false || count(reset($data)) !== 5) {
        throw new RuntimeException('Unexpected counter data');
    }
    file_put_contents($file, json_encode([key($data) => array_fill(0, 5, time() - 11)]));
    if ($counter->repeated($ip, $term, 5) || $counter->repeated($ip, $term, 0)
        || $counter->repeated('192.0.2.11', $term, 1)
        || (new SearchProtectCounters(2))->repeated($ip, $term, 1)) {
        throw new RuntimeException('Expiry or counter isolation failed');
    }
    echo "Repeat checks passed with $workers workers.\n";
} finally {
    foreach (glob($dir . '/*.json') as $file) {
        unlink($file);
    }
    rmdir($dir);
    rmdir(dirname($dir));
    rmdir(_PS_ROOT_DIR_);
}
