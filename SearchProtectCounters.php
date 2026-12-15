<?php
/**
 * @author    Tecnoacquisti.com
 * @copyright 2026 Tecnoacquisti.com - Arte e Informatica di Loris Modena e c. s.a.s.
 * @license   MIT
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Per-shop, per-node counters. Keep one UTC day and a bounded set of minute buckets.
 */
class SearchProtectCounters
{
    private $prefix;

    public function __construct($shop)
    {
        $this->prefix = _PS_ROOT_DIR_ . '/var/cache/searchprotect-' . (int) $shop . '-';
    }

    private function update($file, $period, $key)
    {
        $handle = @fopen($this->prefix . $file . '.json', 'c+');
        if (!$handle) {
            return [];
        }
        try {
            if (!flock($handle, LOCK_EX)) {
                return [];
            }
            $data = json_decode(stream_get_contents($handle), true);
            $counts = isset($data['period'], $data['counts']) && $data['period'] === $period
                && is_array($data['counts']) ? $data['counts'] : [];
            if ($key !== null) {
                $counts[$key] = (int) ($counts[$key] ?? 0) + 1;
                rewind($handle);
                ftruncate($handle, 0);
                fwrite($handle, json_encode(['period' => $period, 'counts' => $counts]));
                fflush($handle);
            }

            return $counts;
        } finally {
            fclose($handle);
        }
    }

    public function today($reason = null)
    {
        return $this->update('stats', gmdate('Y-m-d'), $reason);
    }

    public function exceeded($ip, $limit)
    {
        $minute = (int) floor(time() / 60);
        $key = hash_hmac('sha256', $minute . ':' . $ip, _COOKIE_KEY_);
        $counts = $this->update('rate-' . $key[0], $minute, $key);

        return ($counts[$key] ?? 0) > $limit;
    }
}
