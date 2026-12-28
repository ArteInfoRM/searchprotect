<?php
/**
 * @author    Tecnoacquisti.com
 * @copyright 2026 Tecnoacquisti.com - Arte e Informatica di Loris Modena e c. s.a.s.
 * @license   MIT
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class SearchProtectPolicy
{
    public const FIELDS = ['s', 'search_query', 'q', 'tag', 'page', 'resultsPerPage', 'order'];

    public static function validSizes($list, $limit)
    {
        if (!is_string($list) || !preg_match('/^[1-9]\d{0,2}(?:,[1-9]\d{0,2}){0,11}$/D', $list)) {
            return false;
        }
        $sizes = explode(',', $list);

        return count($sizes) === count(array_unique($sizes)) && max($sizes) <= $limit;
    }

    /**
     * PHP collapses repeated scalar keys. Inspect the wire format before using the parsed values.
     */
    public static function ambiguous($raw, $joli = false)
    {
        $fields = self::FIELDS;
        if ($joli) {
            $fields[] = 'maxRows';
        }
        if ($joli === 'searchsuggestions') {
            $fields[] = 'query';
        }
        $seen = [];
        foreach (explode('&', $raw) as $pair) {
            $key = urldecode(explode('=', $pair, 2)[0]);
            $name = explode('[', $key, 2)[0];
            if (!in_array($name, $fields, true)) {
                continue;
            }
            if ($key !== $name || isset($seen[$name])) {
                return true;
            }
            $seen[$name] = true;
        }

        return false;
    }

    public static function check($input, $options)
    {
        foreach (self::FIELDS as $key) {
            if (!array_key_exists($key, $input)) {
                continue;
            }
            $value = $input[$key];
            if (!is_string($value)) {
                return 'invalid_query_type';
            }
            if ($key === 'page' || $key === 'resultsPerPage') {
                if (!preg_match('/^[1-9][0-9]{0,4}$/D', $value)) {
                    return 'invalid_pagination';
                }
                if ($key === 'page' && (int) $value > $options['SP_PAGE_LIMIT']) {
                    return 'page_limit';
                }
                if ($key === 'resultsPerPage' && ((int) $value > $options['SP_SIZE_LIMIT']
                    || !in_array($value, explode(',', $options['SP_SIZES']), true))) {
                    return 'page_size';
                }
                continue;
            }
            if ($key === 'order') {
                if ($options['SP_SORT_CHECK'] && !preg_match('/^(?:product|position)\.[a-zA-Z0-9_]{1,48}\.(?:asc|desc)$/iD', $value)) {
                    return 'invalid_order';
                }
                continue;
            }
            if (strlen($value) > 8000 || !preg_match('//u', $value) || preg_match('/[\x00-\x1F\x7F]/', $value)) {
                return 'invalid_search_text';
            }
            if ($options['SP_ENTITIES'] && preg_match('/&(?:amp;)+(?:[a-z][a-z0-9]{1,30}|#\d{1,7}|#x[0-9a-f]{1,6});/i', rawurldecode($value))) {
                return 'nested_entity';
            }
            if (preg_match('/[?&]page=/i', rawurldecode($value))) {
                return 'nested_page';
            }
            if ($key !== 'q' && $options['SP_WORDS'] > 0
                && count(preg_split('/\s+/u', $value, -1, PREG_SPLIT_NO_EMPTY)) > $options['SP_WORDS']) {
                return 'word_limit';
            }
        }

        return null;
    }
}
