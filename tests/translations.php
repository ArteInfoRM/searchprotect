<?php
/**
 * @copyright 2026 Tecnoacquisti.com
 * @license MIT
 */
if (PHP_SAPI !== 'cli') {
    exit;
}

define('_PS_VERSION_', '8.2.0');
$root = dirname(__DIR__);
$expected = [];
$files = [$root . '/searchprotect.php'];
foreach (glob($root . '/views/templates/*/*.tpl') as $template) {
    $files[] = $template;
}
foreach ($files as $file) {
    $name = pathinfo($file, PATHINFO_FILENAME);
    $pattern = $name === 'searchprotect' ? "/->l\(\s*'([^']+)'/" : "/\{l\s+s='([^']+)'/";
    preg_match_all($pattern, file_get_contents($file), $matches);
    foreach ($matches[1] as $source) {
        $expected['<{searchprotect}prestashop>' . $name . '_' . md5($source)] = $source;
    }
}
foreach (['de', 'en', 'es', 'fr', 'it', 'nl', 'pl', 'pt', 'ro'] as $locale) {
    $path = $root . '/translations/' . $locale . '.php';
    require $path;
    if (count($_MODULE) !== substr_count(file_get_contents($path), '$_MODULE[')
        || array_diff_key($expected, $_MODULE) || array_diff_key($_MODULE, $expected)) {
        throw new RuntimeException('Unexpected translation keys for ' . $locale);
    }
    foreach ($expected as $key => $source) {
        $text = $_MODULE[$key];
        preg_match_all('/%[ds]/', $source, $original);
        preg_match_all('/%[ds]/', $text, $translated);
        if (!preg_match('//u', $text) || trim($text) === '' || $original !== $translated
            || ($locale === 'en' && $text !== $source)) {
            throw new RuntimeException('Invalid translation for ' . $locale . ' ' . $key);
        }
    }
    echo $locale . ' ' . count($_MODULE) . " strings OK\n";
}
