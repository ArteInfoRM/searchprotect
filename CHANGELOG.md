# Changelog

All notable changes to **SearchProtect** are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [1.2.4] - 2026-12-28

- Apply search validation and optional request limits to JoliSearch results and suggestions.
- Limit repeated JoliSearch requests to five per IP, shop, term and page in ten seconds by default. Add a configurable threshold, observation counters and translated HTTP 429 responses.

## [1.2.3] - 2026-12-20

### Fixed

- Allow ten results per page by default so IQIT Search can show suggestions. Keep enforcement enabled and respect saved page sizes and limits.

## [1.2.2] - 2026-12-16

### Added

- Add an optional Doofinder storefront integration for PrestaShop 1.7.8 / 8.x / 9.x. Keep the active layer open for matching searches and retain native and IQIT results as a fallback.
- Optionally skip duplicate Warehouse IQIT autocomplete requests after Doofinder confirms the keyword. Register the media hook during installation and upgrade to 1.2.2.
- Translate the provider settings into all nine supported languages.

## [1.2.1] - 2026-12-15

### Fixed

- Align German, English, Spanish, French, Italian, Dutch, Polish, Portuguese and Romanian translations for PrestaShop 1.7.8 / 8.x / 9.x.
- Localize block messages, event reasons, daily counters and validation field names while preserving stored event codes.
- Remove unused translations and check catalog coverage and format placeholders in regression tests.

## [1.2.0] - 2026-12-15

### Added

- Repair multilingual search terms in alternate and canonical URLs, with independent removal and noindex settings.
- Check page numbers, page sizes, duplicate keys, nested entities, sort format and word counts on native and IQIT search pages.
- Add observation mode, shop-specific daily counters and an optional per-minute client limit.
- Register the template hook during the 1.2.0 upgrade. Support PrestaShop 1.7.8 / 8.x / 9.x.

### Changed

- Redact new legacy database entries and isolate file-based IP blocks by shop. Existing rows are preserved.

## [1.1.0] - 2026-12-14

- Add an optional shop-specific redirect from validated native search pages to Motive Commerce Search, with automatic language detection and native fallback.
- Supported versions include PrestaShop 1.7.8 / 8.x / 9.x.

## [1.0.6] - 2026-11-15

### Fixed

- Validate every raw GET and POST search alias (`s`, `search_query`, `q`, `tag`)
  before selecting the query, including empty primary values and masked arrays.
- Preserve the literal search string `0` when selecting a non-empty query.
- Extend the input type protection introduced in 1.0.5 to aliases masked by
  another GET or POST value.

## [1.0.5] - 2026-11-15

### Changed

- Add security reporting/deployment guidance and third-party dependency notices.
- Record an internal CRA readiness review and release SBOM; no conformity claim.

- Show a translated HTTP 400 page with a homepage link for invalid search values.
- Return a translated JSON error for AJAX/JSON requests and keep technical details in logs.
- Add Italian translations for the invalid search response.

## [1.0.4] - 2026-11-14

### Fixed

- Reject non-string search parameters with HTTP 400 before string processing,
  preventing fatal errors for requests such as `s[]=example`.
- Log a fixed placeholder for invalid parameter types without serializing their
  contents or temporarily blocking the client IP. Existing abuse rules retain
  HTTP 429 responses and IP blocking.

### Changed

- Include generated HTML documentation and protect template/configuration files
  from direct Apache access in the release package.

## [1.0.3] - 2026-06-26

### Fixed

- Fixed client IP resolution so SearchProtect no longer trusts spoofable
  `CF-Connecting-IP` or `X-Real-IP` request headers directly.
- SearchProtect now delegates client IP detection to PrestaShop
  `Tools::getRemoteAddr()` and falls back to `REMOTE_ADDR` only when needed.
  Shops behind a reverse proxy or CDN should verify their PrestaShop reverse
  proxy configuration and core version; otherwise the blocked/logged IP may be
  the proxy address, or may follow the core fallback for forwarded headers.

## [1.0.2] - 2026-06-26

### Added

- Added English, Italian, Spanish, French, German, Portuguese, Polish, Romanian, and Dutch translations.
- Updated module logo asset.

### Fixed

- Fixed module file comment spacing for PrestaShop license validation.

## [1.0.1] - 2026-06-26

### Fixed

- Fixed PrestaShop validator coding standard warnings in module guard files.
- Added explicit visibility to module constants.

## [1.0.0] — 2026-03-25

### Added

- Initial release.
- Hook `actionFrontControllerInitBefore` to intercept search requests before any DB query.
- Six protection rules: `query_too_long`, `amp_flood`, `page_injection`,
  `querystring_too_long`, `encoding_abuse`, `iqit_amp_page_combo`.
- Detection of native PrestaShop search controller and localised search slugs
  (`/busqueda`, `/recherche`, `/ricerca`).
- Detection of third-party search modules: IQITSearch, PS Searchbar,
  ElasticSearch, nrtSearch, SphinxSearch.
- IP blocking via PrestaShop cache (expiry timestamp stored as value) with
  file-based JSON fallback in `var/logs/searchprotect_blocks.json`.
- `HTTP 429 Too Many Requests` response with `Retry-After` header for blocked requests.
- DB logging of blocked attempts in `ps_searchprotect_log`.
- Back-office configuration page with `HelperForm` (all thresholds configurable).
- Smarty template `views/templates/admin/logs.tpl` for the last 100 blocked requests.
- Italian translation (`translations/it.php`).
- Security files: `index.php` in all directories, `.htaccess` at module root.
- `config.xml`, `LICENSE` (MIT), `README.md`, `CHANGELOG.md`.

---

<!-- [Unreleased]: https://github.com/ArteInfoRM/searchprotect/compare/v1.0.3...HEAD -->
<!-- [1.0.3]: https://github.com/ArteInfoRM/searchprotect/compare/v1.0.2...v1.0.3 -->
<!-- [1.0.2]: https://github.com/ArteInfoRM/searchprotect/compare/v1.0.1...v1.0.2 -->
<!-- [1.0.1]: https://github.com/ArteInfoRM/searchprotect/compare/v1.0.0...v1.0.1 -->
<!-- [1.0.0]: https://github.com/ArteInfoRM/searchprotect/releases/tag/v1.0.0 -->
