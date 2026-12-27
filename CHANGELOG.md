# Changelog

All notable changes to `jdz/jsonld`. Versions follow [semantic versioning](https://semver.org/).

## 2.0.0 — 2026-12-27

PHP >= 8.5, tested on 8.5 and 8.6. The 1.1 line stays open for fixes on PHP 8.2 to 8.4. How to move:
[UPGRADE.md](UPGRADE.md).

### Changed

- `ImageObjectEntity::make()` no longer opens the image: it downloaded a remote one while the page rendered.
  It takes the width and height; `readSize()` reads them. The same goes for `urlToImageObjectEntity()` and
  the logo of `OrganizationEntity::make()`, which lose their size in the output.
- `ItemListEntity::make()` and `AggregateOfferEntity::make()`: the count is optional, and `validate()` counts
  the items or offers when it is left out. `offerCount` is an integer in the JSON (a string from `make()`).
- `OfferEntity::setCategory()` takes a name or a URL as well as an id.
- `Entity` is abstract. The fluent methods declare `: static`, `get()` `: mixed`.
- `declare(strict_types=1)` in every file.

### Added

- `ImageObjectEntity::readSize()`, `OrganizationEntity::setLogo()` (a seller has it too).
- `OfferEntity::AVAILABLE_DISCONTINUED`. The misspelt `AVAILABLE_DISCOUNTINUED` still works, deprecated.

### Removed

- `OfferEntity::AVAILABLE_USED`: use `CONDITION_USED`.
- The `$index` parameter of `ProductEntity::addOffer()`, which did nothing.
- For subclasses: `OfferEntity::$validAvailableStatus` and `$validItemConditionStatus`.

### Tests

- PHPUnit 13.

## 1.1.0 — 2026-12-20

PHP 8.2 to 8.6 compatibility; still `php >=8.2`. Read [UPGRADE.md](UPGRADE.md) for what 2.0.0 changes.

- `OfferEntity::CONDITION_USED`, the name of the "used" condition; `AVAILABLE_USED` (same value) is deprecated.
- **Fixed**: `AggregateOfferEntity::validate()` compares the offers' prices as numbers, a decimal comma included (`'9,90'` was above `'12,90'` as text), keeps them as written, and leaves out an offer without a numeric price (one without price made both bounds disappear).
- **Fixed**: an `AggregateOfferEntity` or `ItemListEntity` with no offer / item validates, with a count of 0 (a warning, then a `TypeError`).
- **Fixed**: `PlaceEntity::make()` keeps a coordinate `'0'` (a place on the equator or the Greenwich meridian had no `geo`).
- **Fixed**: `ImageObjectEntity::make()` with a URL holding a NUL byte sets the URL only, as for any unreadable image (`getimagesize()` threw a `ValueError`, which `@` does not hide).
- `Entity::jsonSerialize()` loses a loop that did nothing (nested entities are serialised by `json_encode()` itself); same output.
- Docblocks on every class and method. README: what `validate()` completes and that `make()`'s values win (an `ItemList`'s count, since 1.0.6 keeps a zero), the image download of `ImageObjectEntity::make()`, `make()` emptying a list, `addOffer()` replacing the offer, the `$json` array and `jsonSerialize()`, the fallbacks of the availability and condition setters.
- Composer description and keywords; `ext-gd` in `require-dev` (the tests draw images). Examples: stray `;;` and `exit()` removed.
- Development: tests fail on any PHP deprecation (the tests no longer call `imagedestroy()`, deprecated in 8.5); run on PHP 8.2 to 8.6.

## 1.0.7 — 2026-12-18

- **Security**: `export()` escapes `<` and `>` in the JSON (`JSON_HEX_TAG`): a value containing `</script>` (a title, a product name) closed the `<script>` element and let the rest be read as HTML. The decoded JSON is unchanged.

## 1.0.6 — 2026-10-10

- `Entity::set()` keeps a zero (`0`, `0.0`, `'0'`): a free offer's price `"0"` was dropped. Empty values (`''`, `null`, `false`, `[]`) are still skipped. A side effect: `ItemListEntity::make($url, 0)` now stores `numberOfItems: 0`, which `validate()` keeps.

## 1.0.5 — 2026-10-10

- `ImageObjectEntity::make()` no longer emits a PHP warning when the image cannot be read (missing file, unreachable host): the entity just carries no width/height.

## 1.0.4 — 2026-10-04

- List and offer positions are numbered per instance: a second `ItemListEntity`, `BreadcrumbListEntity` or `AggregateOfferEntity` in the same request starts again at 1 (a shared static counter continued the numbering).
- `ProductEntity::addOffer()`'s `$index` is documented as unused (deprecated).

## 1.0.3 — 2026-04-09

- PHP >= 8.2; unit test suite.

## 1.0.1 / 1.0.2 — 2025-03-06

- License and README updates.

## 1.0.0 — 2025-01-07

- Initial release.
