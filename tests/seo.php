<?php
/**
 * Run inside a local PrestaShop container with SearchProtect installed.
 *
 * @copyright 2026 Tecnoacquisti.com
 * @license MIT
 */
if (PHP_SAPI !== 'cli') {
    exit;
}

$_SERVER['HTTP_HOST'] = getenv('SHOP_HOST') ?: 'localhost';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['SERVER_PORT'] = '443';
$_SERVER['HTTPS'] = 'on';
$_SERVER['REQUEST_METHOD'] = 'GET';
require dirname(__DIR__, 3) . '/config/config.inc.php';

$context = Context::getContext();
$module = Module::getInstanceByName('searchprotect');
$context->controller = new SearchController();
Configuration::set('SP_STATS', '0');
Configuration::set('SP_NOINDEX', '1');
foreach (['NIÑOS', 'Dolce & Gabbana', '0', 'a+b', 'café'] as $term) {
    $_GET = ['s' => $term];
    $url = 'https://example.org/fr?s=' . rawurlencode(Tools::safeOutput($term)) . '&page=2#results';
    $original = [
        'urls' => ['alternative_langs' => ['fr' => $url]],
        'page' => ['canonical' => $url, 'meta' => ['robots' => 'index']],
    ];
    foreach (['repair', 'remove', 'off'] as $mode) {
        Configuration::set('SP_HREFLANG', $mode);
        Configuration::set('SP_CANONICAL', $mode);
        $vars = $original;
        $module->hookActionFrontControllerSetVariables(['templateVars' => &$vars]);
        $href = $vars['urls']['alternative_langs']['fr'] ?? '';
        $expected = $mode === 'repair' ? 'https://example.org/fr?s=' . rawurlencode($term) . '&page=2#results' : $url;
        if ($mode === 'remove') {
            $expected = '';
        }
        if ($href !== $expected || $vars['page']['canonical'] !== $expected || $vars['page']['meta']['robots'] !== 'noindex') {
            throw new RuntimeException('Unexpected search metadata for ' . $mode);
        }
    }
}
$context->controller = new CategoryController();
$vars = $original;
$module->hookActionFrontControllerSetVariables(['templateVars' => &$vars]);
if ($vars !== $original) {
    throw new RuntimeException('Category metadata changed');
}
echo _PS_VERSION_ . " SEO checks passed.\n";
