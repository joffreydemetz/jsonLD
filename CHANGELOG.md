# Changelog

All notable changes to `jdz/jsonld`. Versions follow [semantic versioning](https://semver.org/).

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
