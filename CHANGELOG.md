# Changelog

All notable changes to `laravel-hotwire-turbo` will be documented in this file.

## 0.14.0 - 2026-12-03

<!-- Release notes generated using configuration in .github/release.yml at b06ad02e0a81f185ab5b4fe5ac938040b7b009c1 -->

### What's Changed
#### Added
* Apply the validation redirect to failures after FormRequest validation by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/30


**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.13.0...0.14.0

## 0.13.0 - 2026-11-26

<!-- Release notes generated using configuration in .github/release.yml at 72e1e7643adfab489e0fd22df1981b939b6135e9 -->
### What's Changed

#### Added

* Track request variation when consulting Turbo headers by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/28

#### Removed

* Drop Laravel 11 support by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/29

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.12.2...0.13.0

## 0.12.2 - 2026-10-06

<!-- Release notes generated using configuration in .github/release.yml at 3f555598cc2baf95cd7e6e02a71ad32db9d0a16d -->
### What's Changed

#### Fixed

* Fix UTF-8 parsing in Turbo Stream assertions by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/27

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.12.1...0.12.2

## 0.12.1 - 2026-08-25

<!-- Release notes generated using configuration in .github/release.yml at main -->
### What's Changed

#### Other Changes

* Remove laravel-package-tools dependency by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/26

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.12.0...0.12.1

## 0.12.0 - 2026-08-02

<!-- Release notes generated using configuration in .github/release.yml at 0.12.0 -->
### What's Changed

#### Added

* Expose validated Turbo Frame source URLs by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/25

#### Other Changes

* Bump actions/cache from 4 to 5 by @dependabot[bot] in https://github.com/emaia/laravel-hotwire-turbo/pull/22
* Bump actions/checkout from 6 to 7 by @dependabot[bot] in https://github.com/emaia/laravel-hotwire-turbo/pull/23
* Bump actions/cache from 5 to 6 by @dependabot[bot] in https://github.com/emaia/laravel-hotwire-turbo/pull/24

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.11.1...0.12.0

## 0.11.1 - 2026-06-08

<!-- Release notes generated using configuration in .github/release.yml at main -->
### What's Changed

#### Documentation

* Position the package vs sibling packages with a comparison table in the README by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/21

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.11.0...0.11.1

## 0.11.0 - 2026-06-08

<!-- Release notes generated using configuration in .github/release.yml at main -->
### What's Changed

#### Added

* Add [x-turbo::refreshes-with](x-turbo::refreshes-with) component, turboRequestId() macro, and Model-aware frame :id by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/19
* Add assertTurboStreamCount/Has shortcuts and withoutTurbo() test helper by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/20

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.10.0...0.11.0

## 0.10.0 - 2026-06-08

<!-- Release notes generated using configuration in .github/release.yml at main -->
### What's Changed

#### Added

* Make streams echoable in Blade via Htmlable; expose Stream::macro() by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/15
* Add view()/partial() and escape() content helpers on Stream and TurboStreamBuilder by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/16
* Introduce TurboStreamResponseFailedException for stream build failures (back-compat) by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/17
* Trim Windows CI matrix to 2 smoke jobs + cache Composer downloads by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/18

#### Documentation

* Configure auto-generated release notes by category by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/14

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.9.3...0.10.0

## 0.9.3 - 2026-05-29

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.9.2...0.9.3

## 0.9.2 - 2026-05-24

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.9.1...0.9.2

## 0.9.1 - 2026-05-22

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.9.0...0.9.1

## 0.9.0 - 2026-05-22

### What's Changed

* add @turboFrameSrc directive and deterministic redirect resolution by @emaia in https://github.com/emaia/laravel-hotwire-turbo/pull/13

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.8.12...0.9.0

## 0.8.10 - 2026-05-13

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/0.8.9...0.8.10

### Added

- **`<x-turbo::stream-source>` component** — anonymous Blade component for `<turbo-stream-source>`, used to connect a page to an SSE or WebSocket endpoint that pushes Turbo Stream updates.
- **`dom_id()` / `dom_class()` accept non-Eloquent objects** — any object with a public `$id` property (DTOs, readonly classes, value objects) now works in addition to objects with `getKey()`. `getKey()` still takes precedence when both are present.

### Changed

- **Standard action strings are now normalized to lowercase** — passing `new Stream('APPEND', ...)` or `new Stream('Refresh')` now emits `action="append"` / `action="refresh"` instead of preserving the original casing. Custom action strings (e.g. `'console-log'`) are unchanged. The internal refresh check no longer needs case-insensitive comparison.

### Fixed

- **Duplicate component entries in IDE autocomplete (e.g. Laravel Idea)** — views were being registered twice with the same namespace (once via Spatie's `->hasViews()` and again manually in `packageBooted()`). The redundant `loadViewsFrom()` call was removed.

### Removed

- **`Turbo` facade and `Emaia\LaravelHotwireTurbo\Turbo` class** — the facade alias was pointing to a non-existent class (`Facades\LaravelHotwireTurbo`) and the underlying `Turbo::response()` method only wrapped `new TurboResponse(...)`. Use `response()->turboStream($content)` or `turbo_stream()` instead.
- **Laravel 10 support** — minimum Laravel version is now 11. `illuminate/*` requires `^11.0|^12.0|^13.0`.

## 0.8.7 - 2026-04-30

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/v0.8.6...0.8.7

## 0.8.6 - 2026-04-13

### Added

- **Blade directives** — `@turboCdn` loads Turbo via CDN. New meta tag directives for full spec conformance: `@turboVisitControl`, `@turboRoot`, `@viewTransition`, `@turboPrefetch`.

## 0.8.5 - 2026-04-13

### Added

- **Turbo Drive redirect 303** — New `TurboMiddleware` automatically converts redirects to HTTP 303 (See Other) for Turbo visits, which is required by Turbo Drive for form submission redirects. Enabled by default via `auto_redirect_303` config option. Can be disabled and registered manually on specific routes.

## 0.8.4 - 2026-04-13

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/v0.8.3...v0.8.4

## v0.8.0 - 2026-04-12

### Breaking Changes

- Removed `Action::MORPH` enum case, `Stream::morph()` and `turbo_stream()->morph()` — `morph` was never a valid Turbo Stream action. Use `method: 'morph'` on `replace()`, `update()`, or `refresh()` instead, per the [official spec](https://turbo.hotwired.dev/reference/streams).

### Added

- **Model-aware targets** — All action methods now accept Eloquent models (or any object with `getKey()`) in addition to strings. The target is resolved automatically via `dom_id()`.
- **CSS selector targeting** — New `*All()` methods (`appendAll`, `prependAll`, `replaceAll`, `updateAll`, `removeAll`, `afterAll`, `beforeAll`) to target multiple elements via CSS selectors using Turbo's `targets` attribute.
- **Conditional chaining** — `when()` and `unless()` on `TurboStreamBuilder` via Laravel's `Conditionable` trait.
- **Publishable config** — `config/turbo.php` with `model_namespaces` for custom model directory structures.
- **`refresh()` parameters** — `method`, `scroll`, and `requestId` named arguments for `refresh()`.
- **`replaceAll`/`updateAll` with morph** — `method: 'morph'` support on CSS selector variants.

### Fixed

- `turbo_stream_view()` now returns `Emaia\LaravelHotwireTurbo\Response` instead of `Illuminate\Http\Response`.

### Migration Guide

```php
// Before (v0.7)
turbo_stream()->morph('card', $content);

// After (v0.8)
turbo_stream()->replace('card', $content, method: 'morph');  // morph entire element
turbo_stream()->update('card', $content, method: 'morph');   // morph children only














```
## v0.7.0 - 2026-04-11

**Full Changelog**: https://github.com/emaia/laravel-hotwire-turbo/compare/v0.6.0...v0.7.0
