<?php
/**
 * @copyright 2026 Tecnoacquisti.com
 * @license MIT
 */
if (PHP_SAPI !== 'cli') {
    exit;
}

define('_PS_VERSION_', '8.2.5');
class Module
{
    public static $enabled = true;
    public $name = 'searchprotect';
    public $context;

    public static function isEnabled($name)
    {
        return $name === 'doofinder' && self::$enabled;
    }

    public function registerHook($name)
    {
        return $name === 'actionFrontControllerSetMedia';
    }
}

class Configuration
{
    public static $settings = [
        'SP_SEARCH_PROVIDER' => 'doofinder',
        'SP_DF_SKIP_IQIT' => 1,
        'SP_MAX_LENGTH' => 100,
        'SP_MAX_AMPS' => 5,
        'SP_MAX_PAGES' => 3,
    ];

    public static function get($name)
    {
        return self::$settings[$name] ?? false;
    }
}

class Media
{
    public static $config;

    public static function addJsDef($definitions)
    {
        self::$config = $definitions['searchProtectDoofinder'];
    }
}

class Tools
{
    public static function getValue($name, $default = false)
    {
        return $_GET[$name] ?? $default;
    }
}

class TestController
{
    public $registered = false;

    public function registerJavascript($id, $file, $options)
    {
        $this->registered = $file === 'modules/searchprotect/views/js/doofinder.js';
    }
}

class SearchController extends TestController {}
class IqitSearchSearchiqitModuleFrontController extends TestController {}

require dirname(__DIR__) . '/searchprotect.php';
require dirname(__DIR__) . '/upgrade/upgrade-1.2.2.php';
$module = (new ReflectionClass(SearchProtect::class))->newInstanceWithoutConstructor();
if (!upgrade_module_1_2_2($module)) {
    throw new RuntimeException('Unexpected upgrade hook');
}
$run = static function ($query, $expected, $type = SearchController::class) use ($module) {
    $_SERVER['QUERY_STRING'] = $query;
    parse_str($query, $_GET);
    $module->context = (object) ['controller' => new $type()];
    Media::$config = null;
    $module->hookActionFrontControllerSetMedia();
    $config = $expected === null ? null : ['openKeyword' => $expected, 'skipIqit' => true, 'maxLength' => 100];
    if (Media::$config !== $config || $module->context->controller->registered !== ($expected !== null)) {
        throw new RuntimeException('Incorrect Doofinder activation for ' . $query);
    }
};
$_SERVER['REQUEST_METHOD'] = 'GET';
$run('s=NI%C3%91OS', true);
$run('search_query=carta', true, IqitSearchSearchiqitModuleFrontController::class);
$run('s=carta', false, TestController::class);
foreach (['s=a&page=2', 's=a&s=b', 's=a&search_query=b', 's[]=a', 's=a&order=product.name.asc', 'tag=abc', 's=%3C', 's=' . str_repeat('a', 101)] as $query) {
    $run($query, false);
}
$run('s=a&ajax=1', null);
$_SERVER['REQUEST_METHOD'] = 'POST';
$run('s=a', null);
$_SERVER['REQUEST_METHOD'] = 'GET';
Module::$enabled = false;
$run('s=a', null);
Module::$enabled = true;
foreach (['native', 'motive'] as $provider) {
    Configuration::$settings['SP_SEARCH_PROVIDER'] = $provider;
    $run('s=a', null);
}
echo "Doofinder activation checks passed.\n";
