<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org Product, with a brand and one offer or an AggregateOffer.
 */
class ProductEntity extends Entity
{
    protected string $type = 'Product';

    public function make(string $name, string $sku, string $description, string $image, string $url): static
    {
        $this->set('name', $name);
        $this->set('sku', $sku);
        $this->set('description', $description);
        $this->set('image', $image);
        $this->set('url', $url);
        return $this;
    }

    public function setBrand(BrandEntity $brand): static
    {
        $this->json['brand'] = $brand;
        return $this;
    }

    public function setLogo(ImageObjectEntity $logo): static
    {
        $this->json['logo'] = $logo;
        return $this;
    }

    /**
     * Set THE offer of the product (schema.org `offers` as a single Offer).
     * For several offers use addOffers() with an AggregateOfferEntity.
     */
    public function addOffer(OfferEntity $offer): static
    {
        $this->json['offers'] = $offer;
        return $this;
    }

    /**
     * Sets the offers as an AggregateOffer (replacing a single offer set by addOffer()).
     */
    public function addOffers(AggregateOfferEntity $offers): static
    {
        $this->json['offers'] = $offers;
        return $this;
    }
}
