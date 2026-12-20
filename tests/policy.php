<?php
/**
 * @copyright 2026 Tecnoacquisti.com
 * @license MIT
 */
if (PHP_SAPI !== 'cli') {
    exit;
}
define('_PS_VERSION_', '8.2.0');
class Module {}

class Configuration
{
    public static $settings = [];

    public static function get($name)
    {
        return self::$settings[$name] ?? false;
    }
}

require dirname(__DIR__) . '/searchprotect.php';

$module = (new ReflectionClass(SearchProtect::class))->newInstanceWithoutConstructor();
$method = new ReflectionMethod($module, 'options');
if (PHP_VERSION_ID < 80100) {
    $method->setAccessible(true);
}
$suggestions = ['s' => 'coffee', 'resultsPerPage' => '10', 'ajax' => 'true'];
foreach ([10, 20, 24, 42] as $size) {
    Configuration::$settings = ['PS_PRODUCTS_PER_PAGE' => $size];
    $options = $method->invoke($module);
    if ($options['SP_MODE'] !== 'enforce'
        || $options['SP_SIZE_LIMIT'] !== max(36, $size)
        || !SearchProtectPolicy::validSizes($options['SP_SIZES'], $options['SP_SIZE_LIMIT'])
        || SearchProtectPolicy::check($suggestions, $options) !== null
        || SearchProtectPolicy::check(['s' => 'coffee', 'resultsPerPage' => (string) $size], $options) !== null) {
        throw new RuntimeException('Unexpected defaults for storefront size ' . $size);
    }
}
foreach ([['SP_SIZES' => '12,24,36'], ['SP_SIZE_LIMIT' => 8]] as $settings) {
    Configuration::$settings = $settings;
    if (SearchProtectPolicy::check($suggestions, $method->invoke($module)) !== 'page_size') {
        throw new RuntimeException('Saved restrictions must take precedence');
    }
}
Configuration::$settings = [];
$options = $method->invoke($module);
$cases = [
    's=NI%C3%91OS&page=10&resultsPerPage=24&order=product.name.desc' => null,
    's=Dolce+%26+Gabbana' => null,
    's=0' => null,
    's=x&page=3&page=2' => 'duplicate_parameter',
    's=x&page=3&%70age=2' => 'duplicate_parameter',
    's=x&page%5B%5D=1' => 'duplicate_parameter',
    's=x&page=0' => 'invalid_pagination',
    's=x&page=-1' => 'invalid_pagination',
    's=x&page=1%3Fpage=2' => 'invalid_pagination',
    's=x%3Fpage=2' => 'nested_page',
    's=NI%26amp%3BNtilde%3BOS' => 'nested_entity',
    's=x&page=11&ajax=1' => 'page_limit',
    's=x&order=product.price.invalid' => 'invalid_order',
    's=x&resultsPerPage=20' => 'page_size',
    's=x&resultsPerPage=99999' => 'page_size',
    's=a+b+c+d+e+f+g+h+i' => 'word_limit',
];
foreach ($cases as $raw => $expected) {
    parse_str($raw, $params);
    $actual = SearchProtectPolicy::ambiguous($raw) ? 'duplicate_parameter' : SearchProtectPolicy::check($params, $options);
    if ($expected !== $actual) {
        throw new RuntimeException('Unexpected result for ' . $raw);
    }
}
foreach (['12,12', '12,37', '12,,24', '0', '12, 24', '01'] as $list) {
    if (SearchProtectPolicy::validSizes($list, 36)) {
        throw new RuntimeException('Unexpected page size list accepted');
    }
}
echo "Policy checks passed.\n";
