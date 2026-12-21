# Changelog

All notable changes to `larapack/command-validation` are documented in this file.

## [1.1.0] - Unreleased

### Added
- Support for Laravel 6 – 13 and PHP 7.2 – 8.5.
- Test suite and GitHub Actions CI for every supported Laravel version.
- README badges, compatibility table, CHANGELOG and CONTRIBUTING guide.

### Changed
- `validate()` asks again in a loop instead of calling itself, so many wrong answers can't overflow the stack.
- The class now lives in `src/Validateable.php` with a standard PSR-4 autoloader. The namespace is unchanged.

## [1.0.0] - 2017-02-10

- Initial release.
