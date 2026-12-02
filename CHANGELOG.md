# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.1.1] - 2026-12-02

### Changed
- Source interface strings are now in English; the Russian interface comes from the ru_RU translation catalog

### Fixed
- The "Status" label on the settings page is now translated into Russian
- Large payment method logos on the settings page are scaled down and no longer break the table layout
- The "No discount" placeholder in the discount field now starts with a capital letter

## [2.1.0] - 2026-05-17

### Added
- English localization (en_US) for plugin interface strings
- English marketplace description (webasyst-en.html)
- English README (README.en.md) with links to Russian version
- GitHub Actions workflows for PHP compatibility checks and automated releases
- compress-app-plugin.php script for plugin validation and distribution packaging

### Changed
- Updated exclude.php to handle new English documentation files

## [2.0.0] - Previous Release

### Added
- Initial release of Payment Method Discount plugin
- Russian localization
- Plugin configuration and discount calculation logic
