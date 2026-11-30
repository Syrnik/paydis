# AGENTS.md

`paydis` (Payment Method Discount) is a Shop-Script plugin with its own Git repository at `wa-apps/shop/plugins/paydis`. Work in this directory, inside a Webasyst installation; the parent repository is not the plugin repository. Keep changes scoped to the task and preserve unrelated edits. Do not commit, push or tag unless requested.

## Task tracking

`paydis` does not have a dedicated project in `syrnik.pm`. File all tasks for this plugin in project `16` and always apply the exact tag `PayDis`.

## Git and releases

- Work on `develop`; `master` is for releases. Releases merge `develop` into `master` and use a `MAJOR.MINOR.PATCH` tag. Do not bump `lib/config/plugin.php` or publish a release as part of routine changes.
- Use [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/): `type(scope): description` (`scope` is optional). Use `feat` for features, `fix` for fixes, and `docs`, `test`, `refactor`, `chore` or `ci` as appropriate. Mark breaking changes with `!` or a `BREAKING CHANGE:` footer. Example: `fix(checkout): preserve the selected payment method`.
- Write `CHANGELOG.md` in English and follow [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). Put notable changes under `## [Unreleased]`, using only the applicable categories: `Added`, `Changed`, `Deprecated`, `Removed`, `Fixed`, `Security`. Describe the effect on users, not individual commits. On release, move the entries to `## [X.Y.Z] - YYYY-MM-DD`, keep the newest release first, and update comparison links when available.

## Code and compatibility

- The minimum versions are PHP 7.4 and Shop-Script 10.0 (`lib/config/requirements.php`). Use PHP 7.4 syntax even when running under newer PHP: no union types, `mixed`, `match`, nullsafe operator, or constructor property promotion.
- Follow `.editorconfig` and neighboring files. Use `declare(strict_types=1);` in new PHP classes and tests, native types where PHP 7.4 allows them, and `protected` for non-public members by default. Document framework payloads and settings arrays with PHPDoc shapes where useful.
- `lib/shopPaydisPlugin.class.php` handles discount registration and calculation; `lib/actions/` handles the settings page and saving. Preserve the `paydis_discount` identifier, the stored settings format, and the Shop-Script discount hook contract unless an explicit migration or behavior change is in scope. Use Shop-Script's existing discount aggregation rather than overriding it in the plugin.
- Apply settings-page changes to both UI 2.0 (`templates/actions/`) and UI 1.3 (`templates/actions-legacy/`) where applicable. Use `_wp()` / `{_wp('...')}` for plugin-owned strings. Source strings (msgid) are English; translate them in `ru_RU` and leave `msgstr` empty in `en_US`. Update both `.po` catalogs together. Run `php wa.php locale shop/plugins/paydis` from the Webasyst installation root when regenerating catalogs; do not commit generated `.mo` files.

## Verification

- Run both Psalm targets for PHP changes. These are analysis targets, not the PHP versions that execute the PHAR. Both analyze `lib/` at error level 4 and resolve the local Webasyst installation through `tests/psalm-init.php`.
- For the local `wa23.local` checkout, start `cmd.exe` in the OpenServer project directory (`C:\Websites\syrnik\wa23.local\htdocs`), then run:

```cmd
call C:\osp6\bin\osp.bat project auto && cd subdir\wa-apps\shop\plugins\paydis
set XDEBUG_MODE=off
set PSALM_ALLOW_XDEBUG=1
php -d opcache.enable_cli=0 C:\osp6\modules\PHP-8.2\psalm.phar -c psalm74.xml
php -d opcache.enable_cli=0 C:\osp6\modules\PHP-8.2\psalm.phar -c psalm85.xml
```

- Report pre-existing Psalm findings separately from new ones. Do not lower the error level or suppress plugin diagnostics to make the checks pass. Scope any necessary core suppression to the reproduced issue type and the affected core file.
- For behavior changes, check saving/reloading settings and discount calculation with eligible and ineligible payment methods, including the disabled discount type. For settings UI changes, check both UI versions. The CI PHP matrix checks syntax, not checkout behavior.
- Psalm caches under `tests/.psalm-cache-*/` are ignored by Git. Keep `AGENTS.md`, the analyzer configs and `tests/` out of release archives. To verify packaging without creating an archive, run `php compress-app-plugin.php shop/plugins/paydis -plugin-path . -skip all` from the plugin root.
