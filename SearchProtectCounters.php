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
    public const REPEAT_SECONDS = 10;

    private $prefix;

    public function __construct($shop)
    {
        $this->prefix = _PS_ROOT_DIR_ . '/var/cache/searchprotect-' . (int) $shop . '-';
    }

    /** Keep each read-modify-write operation under one exclusive lock. */
    private function locked($file, $callback)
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

            return $callback($handle, is_array($data) ? $data : []);
        } finally {
            fclose($handle);
        }
    }

    /** Replace one locked counter file. */
    private function save($handle, array $data)
    {
        rewind($handle);
        ftruncate($handle, 0);
        fwrite($handle, json_encode($data));
        fflush($handle);
    }

    /** Update a fixed-period counter or read the current totals. */
    private function update($file, $period, $key)
    {
        return $this->locked($file, function ($handle, $data) use ($period, $key) {
            $counts = isset($data['period'], $data['counts']) && $data['period'] === $period
                && is_array($data['counts']) ? $data['counts'] : [];
            if ($key !== null) {
                $counts[$key] = (int) ($counts[$key] ?? 0) + 1;
                $this->save($handle, ['period' => $period, 'counts' => $counts]);
            }

            return $counts;
        });
    }

    /** Count recent attempts, including rejected retries, without storing terms or IPs. */
    public function repeated($ip, $search, $limit)
    {
        if ($limit < 1 || $limit > 100) {
            return false;
        }
        $key = hash_hmac('sha256', $ip . ':' . $search, _COOKIE_KEY_);
        $result = $this->locked('repeat-' . $key[0], function ($handle, $data) use ($limit, $key) {
            $now = microtime(true);
            $cutoff = $now - self::REPEAT_SECONDS;
            foreach ($data as $id => $times) {
                if (!is_array($times) || end($times) <= $cutoff) {
                    unset($data[$id]);
                }
            }
            $times = array_filter($data[$key] ?? [], function ($time) use ($cutoff, $now) {
                return is_numeric($time) && $time > $cutoff && $time <= $now;
            });
            $exceeded = count($times) >= $limit;
            $times[] = $now;
            $data[$key] = array_slice($times, -$limit);
            $this->save($handle, $data);

            return $exceeded;
        });

        return $result === true;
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
