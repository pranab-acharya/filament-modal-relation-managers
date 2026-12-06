# Changelog

All notable changes to `filament-modal-relation-managers` will be documented in this file.

## Unreleased

- Support Laravel 13 (`illuminate/contracts` is now `^11.28|^12.0|^13.0`; Laravel 10 is dropped as Filament 4 requires Laravel 11.28+).
- Require PHP `^8.2`.
- `RelationManagerAction` now hooks into Filament's `setUp()` instead of overriding `configure()`, so global `Action::configureUsing()` callbacks apply to it.
- Properties passed through `RelationManager::make([...])` are now forwarded to the embedded relation manager component.
- Use the Tailwind CSS 4 `!` (important) suffix syntax in the modal view.
- Updated dev tooling (Pest 3/4, Testbench 9-11, Larastan 3) and the CI matrix (PHP 8.2-8.4 x Laravel 11-13).
