# SearchProtect

SearchProtect by Tecnoacquisti.com® protects storefront search and preserves multilingual search terms in alternate links. The module supports PrestaShop 1.7.8 / 8.x / 9.x.

## Languages

The storefront messages and module settings include German, English, Spanish, French, Italian, Dutch, Polish, Portuguese and Romanian. The back office translates event descriptions when it displays them. Stored event codes remain stable across language changes.

## Search SEO

On native search and IQIT Search listings, the module uses `actionFrontControllerSetVariables` to repair alternate and canonical URLs before Smarty renders the page. A term such as `NIÑOS` should remain the same after a round trip between languages. See [PrestaShop issue #43945](https://github.com/PrestaShop/PrestaShop/issues/43945).

Each link type can be left unchanged, repaired (default), or removed on search pages. Repairs only replace a recognized HTML-encoded copy of the original GET value. The module preserves the route, language, other parameters and fragment. The language switcher stays available. The separate noindex option defaults to enabled. Themes may omit the canonical link on noindex pages. Turn noindex off to leave the original robots policy in place.

## Search pagination and request limits

The additional rules run in `actionFrontControllerInitBefore` before listing queries. They cover native search, IQIT and JoliSearch, including AJAX. Other modules and web server rules may run first.

- Choose **Observe only** to count matches before enforcement on a new shop. Existing protection rules remain active. **Disabled** turns off only the additional rules.
- **Enforce limits** is the default. The highest page defaults to 10. Explicit page sizes default to 10, 12, 24 and 36 plus the configured storefront default when applicable. Adjust the list and ceiling to match the theme. Higher pages and unsupported sizes return HTTP 400. The module does not hide pagination links or Show All controls.
- Duplicate parameters, ambiguous keys, nested page parameters and malformed pagination are rejected. The default word limit is eight. Nested entity detection and sort format checks can be switched off independently.
- New validation failures return HTTP 400 without temporarily blocking the visitor. AJAX requests receive a JSON error. The optional fixed-window IP limit defaults to zero (disabled). It counts search requests including AJAX and returns HTTP 429 until the next minute.
- Daily UTC totals distinguish observed matches, rejections and pages with repaired alternate links. They use per-shop files on the local node under `var/cache`. Clearing this directory resets the totals. A write failure prevents local counting and rate limiting. The validation rules continue to run.

## Upgrading to 1.2.3

IQIT Search requests ten suggestions as you type. Earlier defaults rejected this request with HTTP 400 even when the full search returned the product. Shops using the defaults now accept ten results on both native and IQIT searches. Saved lists and ceilings remain unchanged. If you have saved a custom list, add 10 to **Allowed page sizes** and check that the maximum is at least 10 before testing autocomplete.

## Upgrading to 1.2.2

Use the module manager upgrade action to register the storefront media hook. Existing settings remain in place. Review page sizes and limits in each shop. Test a valid search, language change, sorting and pagination before rollout. The module requires no core or theme override.

## Front-office search

In **Configure → Front-office search**, select **Redirect to Motive Commerce Search** to send valid native search page visits to the current shop’s localized homepage with the `mot_q` keyword. The module checks the request and IP before issuing a temporary redirect. Existing installations default to native search. If Motive is inactive or unconfigured for the current language, native search remains available. POST, AJAX, JSON requests, tag-only searches and third-party controllers keep their existing behavior. Native pagination and sorting parameters are discarded.

### Doofinder

Select **Use the Doofinder layer with local fallback** under **Configure → Front-office search**. Enable the official `doofinder` module and configure its search input for each shop, language and device. The default provider remains native search. SearchProtect uses the layer already loaded by the shop and needs no Doofinder credentials or hard-coded layer ID.

- When the layer is visible and has confirmed the exact term, submitting that search form keeps the shopper in Doofinder. Closing the layer restores local submission. If JavaScript or the layer is unavailable, the original form continues to work.
- Direct, unpaginated native and IQIT keyword links still render the local results page. SearchProtect then sends the keyword to the visible search input when Doofinder is ready. This preserves a fallback and incurs the initial local search cost. Existing URL fragments, sorting, filters, pagination, POST and AJAX navigation are left alone.
- **Skip duplicate IQIT suggestions when Doofinder is active** is optional and off by default. It targets Warehouse's same-origin IQIT jQuery autocomplete POST for the confirmed keyword, with exactly the standard three fields and ten results. Earlier requests, other payloads and unrelated widgets remain unchanged. If you also use IQIT suggestions as a fallback, include 10 in the allowed page sizes and check the maximum in each shop. The layer can receive browser queries directly. Server-side checks and counters cover requests reaching PrestaShop.
- Before enabling this option across shops, check typing, Enter, Escape, mobile search, direct links and local fallback with the layer blocked. Themes with a custom search form or a different autocomplete API may need a separate adapter.

## Protection rules

| Code | What is checked | Default threshold |
|------|----------------|-------------------|
| `invalid_query_type` | Search value is not a string (`s`, `search_query`, or `q`) | HTTP 400, no IP block |
| `query_too_long` | Raw length of `s=` | 100 chars |
| `amp_flood` | Repeated `&amp;` entities after double URL-decode | 5 occurrences |
| `page_injection` | Repeated `?page=` inside the query value | 3 occurrences |
| `querystring_too_long` | Total length of `QUERY_STRING` | 2 000 chars |
| `encoding_abuse` | Chains of `%25` (recursive percent-encoding) | 5 in a row |
| `iqit_amp_page_combo` | Amp-flooded `s=` combined with a separate `&page=` param | — |
| `ip_blocked` | IP is already in the active block list | — |

The original input checks remain active independently of the new limits. The legacy event list is hidden in multistore because historical rows have no shop identifier.

## JoliSearch repeat protection

With **Enforce limits**, SearchProtect allows five attempts by default for the same shop, client IP, normalized search term and page in a rolling ten-second window. The `searchsuggestions` controller and requests with `maxRows` use a separate counter for suggestions. Case, extra whitespace and tracking parameters do not create a new counter. Each retry counts, including rejected requests. After ten seconds without another attempt, the same search is available again.

Set **Identical JoliSearch requests per IP in 10 seconds** to a value from 1 to 100, or 0 to disable this rule. The default applies when the setting has not yet been saved. **Observe only** counts matches without rejecting them. The event code is `joli_repeat`. Rejections return HTTP 429 with `Retry-After: 10` and do not add an IP ban. The optional minute limit still applies across searches. The `maxRows` suggestion count must be a positive integer within the configured maximum results per page.

Counters use keyed hashes in local cache files. Verify client IP handling behind a proxy and check that PHP can write the cache. Requests still reach PHP and PrestaShop before this hook runs. The rule does not change JoliSearch SEO metadata or redirect its searches.

## Detected endpoints

- `/search` (PrestaShop native controller)
- `/busqueda`, `/recherche`, `/ricerca` (localised search slugs)
- `/module/ambjolisearch/jolisearch` and `/module/ambjolisearch/searchsuggestions` — JoliSearch
- `/module/iqitsearch/` — IQITSearch
- `/module/searchbar/` — PS Searchbar
- `/module/elasticsearch/` — ElasticSearch bridge modules
- `/module/nrtSearch/` — nrtSearch
- `/module/sph_search/` — SphinxSearch

## Installation

1. Copy the `searchprotect/` folder into your PrestaShop `/modules/` directory.
2. Go to **Back Office → Modules → Module Manager**.
3. Search for **Search Protect** and click **Install**.
4. Click **Configure** to adjust thresholds and block duration.

## Requirements

| Requirement | Version |
|-------------|---------|
| PrestaShop | 1.7.8 / 8.x / 9.x |
| PHP | 7.4 or higher, subject to the PHP requirements of the installed PrestaShop version |

## IP blocking

Blocked IPs are stored in two places:

- **PrestaShop cache** (Redis / Memcached if configured) — expiry timestamp as the cached value.
- **File fallback** — `var/logs/searchprotect_blocks_<shop>.json` for environments without a cache layer.

The default block duration is **1 hour** (3 600 seconds, configurable up to 24 hours).

SearchProtect uses PrestaShop `Tools::getRemoteAddr()` for client IP detection. If your shop runs behind a reverse proxy or CDN, configure PrestaShop's trusted proxy/reverse proxy settings where supported and verify the resolved IP on your PrestaShop version so SearchProtect logs and blocks the intended client address.

## Support

- **Website:** [tecnoacquisti.com](https://www.tecnoacquisti.com)
- **Email:** helpdesk@tecnoacquisti.com

## License

[MIT](LICENSE) © 2026 Tecnoacquisti.com - Arte e Informatica di Loris Modena e c. s.a.s.

## Security and dependency information

See [SECURITY.md](SECURITY.md) for reporting, update and deployment guidance,
and [THIRD-PARTY-NOTICES.md](THIRD-PARTY-NOTICES.md) for environment dependencies.
