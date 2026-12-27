<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

use JDZ\JsonLd\Entity;
use JDZ\JsonLd\OfferEntity;

/**
 * schema.org AggregateOffer: several offers of a product, with their price range.
 */
class AggregateOfferEntity extends Entity
{
    protected string $type = 'AggregateOffer';

    /**
     * Completes priceCurrency (the first offer's), lowPrice, highPrice and offerCount from the
     * offers, each only when it is not set: make()'s values win. Prices compare as numbers
     * (`9,90` reads 9.90) and keep their form; an offer without a numeric price is left out.
     *
     * @return $this
     */
    public function validate()
    {
        // [number, price as given]: prices compare as numbers, a decimal comma included
        // ('9,90' was above '12,90' as text); an offer without a numeric price is left out
        // (one without price made both bounds disappear)
        $lowPrice = null;
        $highPrice = null;
        $priceCurrency = null;
        $offers = $this->json['offers'] ?? [];

        foreach ($offers as $offer) {
            if (null === $priceCurrency) {
                $priceCurrency = $offer->get('priceCurrency');
            }

            $price = $offer->get('price');
            $number = null === $price ? '' : \str_replace(',', '.', (string) $price);
            if (!\is_numeric($number)) {
                continue;
            }

            if (null === $lowPrice || (float) $number < $lowPrice[0]) {
                $lowPrice = [(float) $number, $price];
            }
            if (null === $highPrice || (float) $number > $highPrice[0]) {
                $highPrice = [(float) $number, $price];
            }
        }

        $lowPrice = $lowPrice[1] ?? null;
        $highPrice = $highPrice[1] ?? null;

        if (false === $this->has('priceCurrency')) {
            $this->set('priceCurrency', $priceCurrency);
        }

        if (false === $this->has('lowPrice')) {
            $this->set('lowPrice', $lowPrice);
        }

        if (false === $this->has('highPrice')) {
            $this->set('highPrice', $highPrice);
        }

        if (false === $this->has('offerCount')) {
            $this->set('offerCount', count($offers));
        }

        return parent::validate();
    }

    /**
     * Starts the offers list, unless there is one.
     *
     * @return $this
     */
    public function init()
    {
        if (!isset($this->json['offers'])) {
            $this->json['offers'] = [];
        }
        return $this;
    }

    /**
     * Sets the price range and the count given (validate() keeps them), and starts the offers.
     *
     * @return $this
     */
    public function make(string $lowPrice, string $highPrice, string $priceCurrency, string $offerCount)
    {
        $this->set('lowPrice', $lowPrice);
        $this->set('highPrice', $highPrice);
        $this->set('priceCurrency', $priceCurrency);
        $this->set('offerCount', $offerCount);

        return $this->init();
    }

    /**
     * Adds an offer, its position the next of this aggregate.
     *
     * @return $this
     */
    public function addOfferItem(OfferEntity $offer)
    {
        // position is per aggregate: the next slot of THIS instance
        $offer->set('position', count($this->json['offers'] ?? []) + 1);

        $this->json['offers'][] = $offer;
        return $this;
    }
}
