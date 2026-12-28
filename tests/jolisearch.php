<?php
/**
 * Run from the CLI in a local PrestaShop installation.
 *
 * @copyright 2026 Tecnoacquisti.com
 * @license MIT
 */
if (PHP_SAPI !== 'cli') {
    exit;
}

$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['SERVER_PORT'] = '443';
$_SERVER['HTTPS'] = 'on';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REMOTE_ADDR'] = '192.0.2.10';
require dirname(__DIR__, 3) . '/config/config.inc.php';

$module = Module::getInstanceByName('searchprotect');
$controller = new stdClass();
Configuration::set('SP_MODE', 'enforce');
Configuration::set('SP_RATE', '0');
Configuration::set('SP_STATS', '0');
Configuration::set('SP_JOLI_REPEAT', '5');
Configuration::set('SP_MAX_LENGTH', '100');
Configuration::set('SP_SIZE_LIMIT', '36');
$term = 'Test ' . bin2hex(random_bytes(6));
$run = static function ($path, $params) use ($module, $controller) {
    $_GET = $params;
    $_SERVER['QUERY_STRING'] = http_build_query($_GET);
    $_SERVER['REQUEST_URI'] = $path . '?' . $_SERVER['QUERY_STRING'];
    $module->hookActionFrontControllerInitBefore(['controller' => $controller]);
};
$path = '/it/module/ambjolisearch/jolisearch';
$expected = false;
ob_start();
register_shutdown_function(static function () use (&$expected) {
    $payload = json_decode(ob_get_clean(), true);
    if (!$expected || http_response_code() !== 429 || empty($payload['error'])) {
        fwrite(STDERR, "Unexpected JoliSearch hook result.\n");
        exit(1);
    }
    echo _PS_VERSION_ . " JoliSearch hook checks passed.\n";
});
for ($i = 0; $i < 5; ++$i) {
    $run($path, ['s' => $term, 'tracking' => (string) $i]);
}
$run('/module/ambjolisearch/searchsuggestions', ['query' => $term, 'limit' => '100']);
$run($path, ['s' => $term, 'page' => '2']);
$run($path, ['s' => $term, 'ajax' => 'true', 'maxRows' => '10']);
$run($path, ['s' => $term . 'x']);
$run('/module/ambjolisearch/other', ['s' => $term]);
Configuration::set('SP_MODE', 'monitor');
$run($path, ['s' => $term]);
Configuration::set('SP_MODE', 'off');
$run($path, ['s' => $term]);
Configuration::set('SP_MODE', 'enforce');
Configuration::set('SP_JOLI_REPEAT', '0');
$run($path, ['s' => $term]);
Configuration::set('SP_JOLI_REPEAT', '5');
$expected = true;
$_SERVER['HTTP_ACCEPT'] = 'application/json';
$run('/index.php', [
    'fc' => 'module',
    'module' => 'ambjolisearch',
    'controller' => 'jolisearch',
    's' => '  ' . strtoupper($term) . ' ',
]);
