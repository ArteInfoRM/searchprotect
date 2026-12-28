<?php

/**
 * English translations for SearchProtect module.
 *
 * @author    Tecnoacquisti.com
 * @copyright 2026 Tecnoacquisti.com - Arte e Informatica di Loris Modena e c. s.a.s.
 * @license   MIT
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

global $_MODULE;

$_MODULE = [];
$_MODULE['<{searchprotect}prestashop>searchprotect_fa2b150d92346f2ac2273a3034e10ce0'] = 'Search Protect';
$_MODULE['<{searchprotect}prestashop>searchprotect_fade827e0c373c437207ee6268227ead'] = 'Blocks malformed or oversized search queries to prevent DoS attacks on MariaDB.';
$_MODULE['<{searchprotect}prestashop>searchprotect_1582b03f50ba43af79e88ba8ae54db87'] = 'Too many searches. Please wait a minute.';
$_MODULE['<{searchprotect}prestashop>searchprotect_e94181e13452968146a1987ce5fe6513'] = 'The search is not valid.';
$_MODULE['<{searchprotect}prestashop>searchprotect_e86703e4e99a3afc1b01db90ed3a4ace'] = 'Return to the homepage and try a new search.';
$_MODULE['<{searchprotect}prestashop>searchprotect_82ada3ecfa7c9965b4cee97b53f5e807'] = 'Return to the homepage';
$_MODULE['<{searchprotect}prestashop>searchprotect_6e8f59a55b11f7a1c95a6e521dec7c27'] = 'Request blocked by SearchProtect.';
$_MODULE['<{searchprotect}prestashop>searchprotect_c528ef24289ccad138964e34ce11deac'] = 'Invalid %s. Enter a number between %d and %d.';
$_MODULE['<{searchprotect}prestashop>searchprotect_3dd5de9a430be7d8d64c2552b42e8478'] = 'Enter distinct page sizes within the maximum, separated by commas without spaces.';
$_MODULE['<{searchprotect}prestashop>searchprotect_a811dfd99788c04a6b034d5458daf963'] = 'Invalid option.';
$_MODULE['<{searchprotect}prestashop>searchprotect_e7822e0091bbc7a8933ddf6c0e537260'] = 'Enable statistics to use observation mode.';
$_MODULE['<{searchprotect}prestashop>searchprotect_0bf939fb6c0b6e0b75add676bc44cc1d'] = 'Some settings could not be saved.';
$_MODULE['<{searchprotect}prestashop>searchprotect_9a7e58ee13cb727cb7c4acc68f4cafe5'] = 'Settings saved.';
$_MODULE['<{searchprotect}prestashop>searchprotect_f52299428e080343f571f7795bbeb884'] = 'Protection Rules';
$_MODULE['<{searchprotect}prestashop>searchprotect_5aa616d3a974a97caae69646e33ada88'] = 'Front-office search';
$_MODULE['<{searchprotect}prestashop>searchprotect_dd731e6d6fd14c8f331f8b76aae40000'] = 'Doofinder uses the active search layer. Motive redirects valid searches when configured for the current language.';
$_MODULE['<{searchprotect}prestashop>searchprotect_1052a8186b87431abfe14cf5e0035979'] = 'Use the Doofinder layer with local fallback';
$_MODULE['<{searchprotect}prestashop>searchprotect_e3f51b1ee5f02c29c91c44ffee0a7ac9'] = 'Skip duplicate IQIT suggestions when Doofinder is active';
$_MODULE['<{searchprotect}prestashop>searchprotect_d1da481a2f6868f880b56a3b93c6b81b'] = 'Keep native search';
$_MODULE['<{searchprotect}prestashop>searchprotect_226a1501bb7c09541338dfd412f40911'] = 'Redirect to Motive Commerce Search';
$_MODULE['<{searchprotect}prestashop>searchprotect_3af74250eda4f2cf8fc756842a897136'] = 'Max query length (chars)';
$_MODULE['<{searchprotect}prestashop>searchprotect_c04ff056933f62b62ade8a8a6814bbaf'] = 'Queries longer than this will be blocked. Recommended: 100.';
$_MODULE['<{searchprotect}prestashop>searchprotect_3fb9fceb0a504891cf29b7965cfa4728'] = 'Max &amp; occurrences';
$_MODULE['<{searchprotect}prestashop>searchprotect_d4252ec713a1efaafb7e736f990fdce3'] = 'Blocks queries with repeated &amp; encoding (DoS pattern). Recommended: 5.';
$_MODULE['<{searchprotect}prestashop>searchprotect_2826348b130302a10b8d9032d37b64c3'] = 'Max embedded page parameters in the search term';
$_MODULE['<{searchprotect}prestashop>searchprotect_89c6f1ed277c210229f84b02e9422356'] = 'Blocks repeated ?page= injection. Recommended: 3.';
$_MODULE['<{searchprotect}prestashop>searchprotect_677a741921fcb9cafcd1b516f643a64f'] = 'IP block duration (seconds)';
$_MODULE['<{searchprotect}prestashop>searchprotect_ff3e8abd787060e19248da933d51d889'] = 'How long to block an offending IP. Default: 3600 (1 hour).';
$_MODULE['<{searchprotect}prestashop>searchprotect_c218ee1f0300a1c69a0f97d6d2872fde'] = 'Enable logging';
$_MODULE['<{searchprotect}prestashop>searchprotect_93cba07454f06a4a960172bbd6e2a435'] = 'Yes';
$_MODULE['<{searchprotect}prestashop>searchprotect_bafd7322c6e97d25b6299b5d6fe8920b'] = 'No';
$_MODULE['<{searchprotect}prestashop>searchprotect_c9cc8cce247e49bae79f15173ce97354'] = 'Save';
$_MODULE['<{searchprotect}prestashop>searchprotect_1981f2e9d083250066eb41cec4d1a44d'] = 'Keep the original links';
$_MODULE['<{searchprotect}prestashop>searchprotect_6a346ddb2e06c83fcb0d55a7f9f4203f'] = 'Preserve the original search term';
$_MODULE['<{searchprotect}prestashop>searchprotect_66323eb5aed301dff73419f2a387915f'] = 'Remove on search pages';
$_MODULE['<{searchprotect}prestashop>searchprotect_975256a9fb67ee3a6f056a9e747e6c22'] = 'Search pagination and request limits';
$_MODULE['<{searchprotect}prestashop>searchprotect_af8135d0ee0422956f6b5749a3351018'] = 'Additional checks for native search, IQIT and JoliSearch';
$_MODULE['<{searchprotect}prestashop>searchprotect_616a7fb630ac552746b274f64dcfda3d'] = 'Identical JoliSearch requests per IP in 10 seconds (0 disables)';
$_MODULE['<{searchprotect}prestashop>searchprotect_ade7f2297d0ab9437a8c181587a7c166'] = 'Repeated JoliSearch requests';
$_MODULE['<{searchprotect}prestashop>searchprotect_fcda334e6599f6d260b09a1da2e3d556'] = 'Too many searches. Please wait 10 seconds.';
$_MODULE['<{searchprotect}prestashop>searchprotect_b9f5c797ebbf55adccdd8539a65a0241'] = 'Disabled';
$_MODULE['<{searchprotect}prestashop>searchprotect_8445b549d2c5fd29495d2f17b006add2'] = 'Observe only';
$_MODULE['<{searchprotect}prestashop>searchprotect_0a43803be6300bc35a07ab0417d35880'] = 'Enforce limits';
$_MODULE['<{searchprotect}prestashop>searchprotect_9293b19ed9e128a0df000ce77863105e'] = 'Highest search page';
$_MODULE['<{searchprotect}prestashop>searchprotect_48e85af34636529b275c99c7f6873e21'] = 'Maximum results per page';
$_MODULE['<{searchprotect}prestashop>searchprotect_3401d3e0abe60156643aa7692b6ed379'] = 'Allowed page sizes';
$_MODULE['<{searchprotect}prestashop>searchprotect_148404646d49c0ed680d28abe76c1cf9'] = 'Include the sizes offered by your theme. Example: 10,12,24,36';
$_MODULE['<{searchprotect}prestashop>searchprotect_7a7ae19170c88fcc9acc6098e57c2476'] = 'Maximum search words (0 disables)';
$_MODULE['<{searchprotect}prestashop>searchprotect_1d481c1979da24577e7c84d8f0cc0b11'] = 'Requests per IP per minute (0 disables)';
$_MODULE['<{searchprotect}prestashop>searchprotect_189f6a8e7ff5d41dae791e8e9caa2c8f'] = 'Includes AJAX. Check proxy settings before enabling.';
$_MODULE['<{searchprotect}prestashop>searchprotect_5eaabbc577b926f8c9fd0ae044805c21'] = 'Reject nested HTML entities';
$_MODULE['<{searchprotect}prestashop>searchprotect_bae17d016a6cfeacbc952cb35fc49fbe'] = 'Validate sort order format';
$_MODULE['<{searchprotect}prestashop>searchprotect_b5d5f8f3c99e5e99715a42cb214b2c11'] = 'Search SEO';
$_MODULE['<{searchprotect}prestashop>searchprotect_9a46bb0331fe9a58681a49f243df01d7'] = 'Alternate language links (hreflang)';
$_MODULE['<{searchprotect}prestashop>searchprotect_7ff1a40d93ecb515515f3a612384fc61'] = 'Canonical link';
$_MODULE['<{searchprotect}prestashop>searchprotect_d9d2018868f9d341c6242289e5a82c52'] = 'Request noindex on search pages';
$_MODULE['<{searchprotect}prestashop>searchprotect_9a87a04e338d67bad73f36c3c10a2bef'] = 'Statistics and diagnostics';
$_MODULE['<{searchprotect}prestashop>searchprotect_489357ff6f2b705bdccacf45b740e9af'] = 'Collect daily counters per shop';
$_MODULE['<{searchprotect}prestashop>searchprotect_7f7d12071beefcd123a4868d3aa257b7'] = 'Invalid search parameter type';
$_MODULE['<{searchprotect}prestashop>searchprotect_e225270ff084dc5a1d1d0b124f5aeb6b'] = 'Invalid search text';
$_MODULE['<{searchprotect}prestashop>searchprotect_3a4354c72c4bcdb4ffd3285ba82d13aa'] = 'Search term too long';
$_MODULE['<{searchprotect}prestashop>searchprotect_79d0e88499f2f75e09844b9d0a80e0c3'] = 'Too many encoded ampersands';
$_MODULE['<{searchprotect}prestashop>searchprotect_bb3b4135c22a791872c6a2a5c9fc7cf5'] = 'Repeated page parameters';
$_MODULE['<{searchprotect}prestashop>searchprotect_0fd25e18ec81e69c44f2d7dcd315d35e'] = 'Query string too long';
$_MODULE['<{searchprotect}prestashop>searchprotect_a1b00d90285853bcb31da9511e826874'] = 'Repeated URL encoding';
$_MODULE['<{searchprotect}prestashop>searchprotect_3ae7e8bb78ea9c68b1700c3ad868e832'] = 'Encoded ampersands in paginated IQIT search';
$_MODULE['<{searchprotect}prestashop>searchprotect_0019c5d06551e950302eaa705c93b5f7'] = 'IP address temporarily blocked';
$_MODULE['<{searchprotect}prestashop>searchprotect_c6c8b93b413ce4eb9b848aae358d0f17'] = 'Duplicate or ambiguous parameter';
$_MODULE['<{searchprotect}prestashop>searchprotect_3a97191ab58a8d5afc8573409a9f3c9d'] = 'Invalid pagination';
$_MODULE['<{searchprotect}prestashop>searchprotect_4754130248d806e0a5c47790e3f3579f'] = 'Page limit exceeded';
$_MODULE['<{searchprotect}prestashop>searchprotect_849b816b17a3711e35b0a20e190a3b13'] = 'Unsupported page size';
$_MODULE['<{searchprotect}prestashop>searchprotect_21dbf8d1a9054135a7334b97eb3e5640'] = 'Invalid sort order';
$_MODULE['<{searchprotect}prestashop>searchprotect_9fdd63ecdde9e0450f4126deed61b4a5'] = 'Nested HTML entities';
$_MODULE['<{searchprotect}prestashop>searchprotect_84f23045c1b40f2eec05c4e795a81565'] = 'Page parameter in search term';
$_MODULE['<{searchprotect}prestashop>searchprotect_e22ca68c603680be3774e0ad3bed88e4'] = 'Too many search words';
$_MODULE['<{searchprotect}prestashop>searchprotect_24099bcbd3c94a3a884a84666e26ffec'] = 'Request rate exceeded';
$_MODULE['<{searchprotect}prestashop>searchprotect_22e8e3d9a6a4e67adf0128edf87c2e33'] = 'Other event';
$_MODULE['<{searchprotect}prestashop>searchprotect_97aa903837caa4a7f05bfd3a029d1a4a'] = 'Pages with corrected hreflang links';
$_MODULE['<{searchprotect}prestashop>searchprotect_2da3c6ca43c45c02fd3fb51ffe4c66bc'] = 'Observed';
$_MODULE['<{searchprotect}prestashop>searchprotect_4ecc0d90eec1cea3e9db96583a1bb9c2'] = 'Blocked';
$_MODULE['<{searchprotect}prestashop>searchprotect_41af08f49a28ceb96eb4f3a22ff144c3'] = 'Today (UTC), current shop';
$_MODULE['<{searchprotect}prestashop>searchprotect_e8ba73894866cb37d3011b2ef8bb5ff2'] = 'No events recorded today.';
$_MODULE['<{searchprotect}prestashop>searchprotect_21e41c27fffed2477580858c9d8bd544'] = 'Last 100 legacy rule events';
$_MODULE['<{searchprotect}prestashop>searchprotect_44749712dbec183e983dcd78a7736c41'] = 'Date';
$_MODULE['<{searchprotect}prestashop>searchprotect_fffcb4d1e12c96b2f571f77ad25878b8'] = 'Reason';
$_MODULE['<{searchprotect}prestashop>copyright_948a2e3548aaf7f9941a3192fa607d51'] = 'Credits';
$_MODULE['<{searchprotect}prestashop>copyright_f32af624cf9b69880166c492757ea91c'] = 'PrestaShop Modules';
$_MODULE['<{searchprotect}prestashop>copyright_bb0753bfcd40d437efac5cad0b16eee4'] = 'We provide customized solutions to help you develop your online business';
$_MODULE['<{searchprotect}prestashop>copyright_2434b895cd68fd06b5db048941cc503a'] = 'Tecnoacquisti.com® helps businesses sell their products online with modern and reliable systems.';
$_MODULE['<{searchprotect}prestashop>copyright_df0ff47e8661d2fe25add2cdf30201a9'] = 'We are a PrestaShop partner developing modules, services and solutions for all your needs.';
$_MODULE['<{searchprotect}prestashop>copyright_1741ec6ed69cf571adac9eeb641c4f87'] = 'Assistance';
$_MODULE['<{searchprotect}prestashop>copyright_04a14c4bfab97f16089cde138d3b9476'] = 'Check-UP';
$_MODULE['<{searchprotect}prestashop>copyright_affa9089ac0a7a008631522d445df967'] = 'Hosting PrestaShop';
$_MODULE['<{searchprotect}prestashop>copyright_349bd6326c26f67879c4ed8df89513eb'] = 'Tecnoacquisti.com® is a registered trademark of Arte e Informatica';
