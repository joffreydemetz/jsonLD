# Upgrade Guide

## From 1.x to 2.0.0

2.0.0 requires **PHP 8.5**. Until you move, stay on `^1.1`: 1.1.0 runs on PHP 8.2 to 8.6 without a
deprecation and keeps receiving fixes on the `1.1` branch.

### Requirements

- `"php": ">=8.5"`; the test suite moves to PHPUnit 13.

### Strict types

Every file in `src/` declares `strict_types=1`. Your own calls are not affected: strict mode follows
the file that makes the call. A strict caller must pass the declared types: a string to
`OfferEntity::make()`'s prices, an int to `ItemListEntity::make()`'s count.

### Removed

- `ProductEntity::addOffer()`'s `$index` parameter (deprecated in 1.0.4; it never did anything).
- `OfferEntity::AVAILABLE_USED` (deprecated in 1.1.0): use `OfferEntity::CONDITION_USED`.

### Changed

- **Return types**: the fluent methods declare `: static`, `Entity::get()` `: mixed`, `validate()`
  `: static`. A subclass that overrides one of them must declare it too.
- **`Entity` is abstract**: `new Entity()` failed anyway (no `@type`).
- **Counts**: `ItemListEntity::make(string $url, ?int $numberOfItems = null)`; with `null`,
  `validate()` counts the items. `AggregateOfferEntity::make()` takes `?int $offerCount = null`
  the same way (an integer in the JSON, as when it is counted).
- **`OfferEntity::setCategory(string|int $category)`** (schema.org's `category` is text).
- **Image size**: `ImageObjectEntity::make()` no longer downloads the image; the width and height
  are given, or the probe is asked for explicitly.
