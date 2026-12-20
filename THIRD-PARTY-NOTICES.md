# Third-party notices

The SearchProtect 1.2.3 source tree was reviewed for
bundled libraries, manifests, lockfiles, scripts, fonts and remote services.
No separately identifiable third-party library is bundled. No Composer/npm
installation is required. Original module code remains under the MIT license
in LICENSE; brand assets belong to Tecnoacquisti.com®.

## Environment dependencies (not redistributed)

- PrestaShop: https://github.com/PrestaShop/PrestaShop, core OSL-3.0;
  provides Module, Tools, Link, Cache, database access and legacy forms.
- Smarty: https://github.com/smarty-php/smarty, LGPL-3.0;
  supplied by PrestaShop, exact version depends on the shop.
- PHP with mbstring and JSON support: https://www.php.net/;
  supplied by the hosting environment, PHP License 3.01 for the interpreter.
- Motive Commerce Search is optional and installed separately. When enabled
  and configured, the browser follows a redirect to the shop homepage with
  the search term in the `mot_q` parameter.
- The optional Doofinder integration uses the search layer loaded by the merchant.
  The layer can send search terms to Doofinder. Warehouse autocomplete suppression
  uses the shop-provided jQuery API and IQIT Search when available.
- MySQL/MariaDB: supplied and licensed by the hosting environment.

These components are not copied into this ZIP and their licenses are not
replaced by the module license. Installed versions must be inventoried and
maintained separately for each shop. SearchProtect loads no external scripts
and supplies no credentials to the search provider. The inventory reflects
a review of the distributed source files.
