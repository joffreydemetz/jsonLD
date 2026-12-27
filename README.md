# JDZ JSON-LD

Utilities to manage JSON-LD display.

## Installation

To install the library, use Composer:

```sh
composer require jdz/jsonld
``` 

## Requirements

- PHP 8.5 or higher (tested on 8.5 and 8.6), no other dependency; on PHP 8.2 to 8.4, use the 1.1
  line (`^1.1`)

## How it works

Every schema.org type is an entity class in `JDZ\JsonLd\` extending `Entity`:

- `new XxxEntity(bool $inContext = false)` — pass `true` for the top-level
  entity: it carries `@context` and is the one that exports. Nested entities
  keep the default `false`.
- `make(...)` sets the type's main properties and returns the entity.
- `validate()` completes derived values and recurses into nested entities: an
  `AggregateOffer`'s currency, price range and offer count, an `ItemList`'s item
  count. Each only when it is not set, so the values given to `make()` win: give
  `ItemListEntity::make($url, $count)` a count when the list shows a part of the
  items, and leave it out to have them counted. Prices compare as numbers
  (`9,90` reads 9.90) and keep their form; an offer without a numeric price is
  left out of the range.
- `export(bool $pretty = true)` returns the
  `<script type="application/ld+json">` block — an empty string for an entity
  created without context. `<` and `>` in a value are written as JSON
  escapes, so a value cannot close the `<script>` element.
- `get()` / `set()` / `has()` / `clear()` read and write any property; `set()`
  skips empty values (`null`, `''`, `false`, `[]`) and keeps a zero. The
  properties are the public `$json` array (nested entities stay objects there);
  `jsonSerialize()` returns it, so `json_encode($entity)` gives the JSON alone.
- Images: `ImageObjectEntity::make($url, $width, $height)` takes the size when you
  know it. `readSize()` reads it from the image: a remote one is **downloaded**
  (PHP's socket timeout applies), so do not call it while a page renders. An
  image that cannot be read leaves the size as it is.

Lists: `ItemListEntity::make()` (and `BreadcrumbListEntity`'s) **empties the
list**, so call it first, then add the items; positions are numbered 1, 2, … per
list. `ProductEntity::addOffer()` sets the one offer, replacing any previous one
(`addOffers()` takes an `AggregateOfferEntity` for several).

## Usage

### Blog Posting

```php
<?php
try {
    $BlogPostingJsonLD = new \JDZ\JsonLd\BlogPostingEntity(true);
    $BlogPostingJsonLD->make(
        'https://localhost/blog/article/',
        'My Article',
        'My article short description',
        (new \DateTimeImmutable('2024-06-10 22:11:45'))->format(\DateTime::RFC3339),
        'https://localhost/image.jpg',
        'The Author',
        (new \DateTimeImmutable('2024-09-14 14:14:14'))->format(\DateTime::RFC3339),
        'The publisher'
    );
    $BlogPostingJsonLD->validate();

    echo 'BlogPostingJsonLD' . "\n";
    echo $BlogPostingJsonLD->export(true) . "\n\n";
} catch (\Throwable $e) {
    echo $e->getMessage();
}
```

### Geo Coordinates

```php
<?php
try {
    $GeoCoordinatesJsonLD = new \JDZ\JsonLd\GeoCoordinatesEntity(true);
    $GeoCoordinatesJsonLD->make('43.92370387039706', '1.781505605753222');
    $GeoCoordinatesJsonLD->validate();

    echo 'GeoCoordinatesJsonLD' . "\n";
    echo $GeoCoordinatesJsonLD->export(true) . "\n\n";
} catch (\Throwable $e) {
    echo $e->getMessage();
}
```

### Nested Entities (Product)

```php
<?php
use JDZ\JsonLd\ProductEntity;
use JDZ\JsonLd\BrandEntity;
use JDZ\JsonLd\OfferEntity;

$product = (new ProductEntity(true))
    ->make('Blue mug', 'MUG-001', 'A blue ceramic mug', 'https://example.com/mug.jpg', 'https://example.com/mug/')
    ->setBrand((new BrandEntity())->make('Acme'))
    ->addOffer((new OfferEntity())->make('12.90', 'EUR', OfferEntity::AVAILABLE_IN_STOCK));

echo $product->validate()->export(true);
```

### Breadcrumbs

```php
<?php
use JDZ\JsonLd\BreadcrumbListEntity;

$crumbs = (new BreadcrumbListEntity(true))
    ->make('https://example.com/shop/mug/')
    ->addListItemWithUrl('https://example.com/', 'Home')
    ->addListItemWithUrl('https://example.com/shop/', 'Shop')
    ->addListItemWithUrl('https://example.com/shop/mug/', 'Blue mug');

echo $crumbs->validate()->export(false);
```

## Entities

| Entity | `make()` | Extra methods |
|--------|----------|---------------|
| `ArticleEntity` | `$url, $headline, $abstract, $datePublished` | `setMainEntityOfPage()`, `setAuthor()`, `setPublisher()` |
| `BlogPostingEntity` | `$url, $headline, $abstract, $datePublished, $image, $author = '', $dateModified = '', $publisher = ''` | `setMainEntityOfPage()`, `setAuthor()`, `setPublisher()` |
| `WebPageEntity` | `$url` | |
| `ImageObjectEntity` | `$url, ?int $width = null, ?int $height = null` | `readSize()` |
| `PersonEntity` | `$name` | |
| `OrganizationEntity` | `$name, $url, $logo, $email = '', $telephone = ''` | `setLogo()` |
| `SellerEntity` | same as `OrganizationEntity` | |
| `BrandEntity` | `$name, $logo = '', $url = ''` | `setLogo()` |
| `ProductEntity` | `$name, $sku, $description, $image, $url` | `setBrand()`, `setLogo()`, `addOffer()`, `addOffers()` (an `AggregateOfferEntity`) |
| `OfferEntity` | `$price, $priceCurrency, $availability = AVAILABLE_IN_STOCK, $condition = CONDITION_NEW` | `setAvailability()`, `setItemCondition()`, `setCategory()`, `setUrl()`, `setSeller()`; `AVAILABLE_*` availabilities and `CONDITION_*` conditions. An unknown availability is taken as in stock, an unknown condition as new. |
| `AggregateOfferEntity` | `$lowPrice, $highPrice, $priceCurrency, ?int $offerCount = null` | `init()`, `addOfferItem()` |
| `ItemListEntity` | `$url, ?int $numberOfItems = null` | `addListItem()`, `addListItemWithUrl()` |
| `BreadcrumbListEntity` | same as `ItemListEntity` | |
| `ListItemEntity` | `$url, $name = '', int $position = 0` | |
| `PlaceEntity` | `$name, $mapUrl = '', $latitude = '', $longitude = ''` | `setGeo()` |
| `GeoCoordinatesEntity` | `$latitude, $longitude` | |
| `EducationalOccupationalProgramEntity` | `$url` | `setApplicationStartDate()`, `setApplicationDeadline()` |

## Tests

```sh
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md); [UPGRADE.md](UPGRADE.md) shows how to move from 1.x to 2.0.0.

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Author

- Joffrey Demetz - [joffreydemetz.com](https://joffreydemetz.com)

For more examples, see the examples directory.
