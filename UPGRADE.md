# Upgrade Guide

## From 1.x to 2.0.0

2.0.0 requires **PHP 8.5** and runs on 8.6. On PHP 8.2 to 8.4, stay on the 1.1 line (`^1.1`): it still gets
fixes. The JSON is the same but for the size of the images.

### Images are not read any more

`ImageObjectEntity::make($url)`, `urlToImageObjectEntity($url)` and the `$logo` of `OrganizationEntity::make()`
(and `SellerEntity`'s) set the URL alone. In 1.x they opened the image for its width and height, which
downloaded it on every page.

```php
// the size you know
$logo = (new ImageObjectEntity())->make('https://example.com/logo.png', 200, 80);
$organization = (new OrganizationEntity())->make('Acme', 'https://example.com/', '')->setLogo($logo);

// as in 1.x: read it now (a local path is quick, a URL is downloaded)
$logo = (new ImageObjectEntity())->make($url)->readSize();
```

### Counts

- `ItemListEntity::make($url, ?int $numberOfItems = null)`: without a count, `validate()` counts the items.
- `AggregateOfferEntity::make($low, $high, $currency, ?int $offerCount = null)`: the same. A strict file must
  pass an int; the JSON holds an integer where it held a string.

### Removed

| 1.x | 2.0.0 |
|---|---|
| `OfferEntity::AVAILABLE_USED` (deprecated since 1.1.0) | `OfferEntity::CONDITION_USED`: the same value |
| `ProductEntity::addOffer($offer, $index)` (`$index` deprecated since 1.0.4) | `addOffer($offer)`: the index did nothing |

`OfferEntity::AVAILABLE_DISCOUNTINUED` was misspelt: use `AVAILABLE_DISCONTINUED`. The old name goes in 3.0.0.

### If you extend an entity

- The fluent methods and `validate()` declare `: static`, `get()` `: mixed`: an override must declare it too.
- `Entity` is abstract: `new Entity()` failed already.
- `OfferEntity`'s lists of accepted values are private constants.

### Also in 2.0.0

- `declare(strict_types=1)` in every file. It applies to the package's own code: how your code calls it
  does not change.
- PHPUnit 13 for the package's own tests.
