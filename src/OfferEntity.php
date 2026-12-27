<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org Offer: price, currency, availability, item condition.
 * The AVAILABLE_* constants are the availabilities, CONDITION_* the item conditions.
 */
class OfferEntity extends Entity
{
    public const string AVAILABLE_IN_STOCK = 'InStock';
    public const string AVAILABLE_IN_STORE_ONLY = 'InStoreOnly';
    public const string AVAILABLE_ONLINE_ONLY = 'OnlineOnly';
    public const string AVAILABLE_SOLD_OUT = 'SoldOut';
    public const string AVAILABLE_PRE_ORDER = 'PreOrder';
    public const string AVAILABLE_PRE_SALE = 'PreSale';
    public const string AVAILABLE_DISCONTINUED = 'Discontinued';
    /** @deprecated since 2.0.0, removed in 3.0.0: misspelt, use AVAILABLE_DISCONTINUED */
    public const string AVAILABLE_DISCOUNTINUED = self::AVAILABLE_DISCONTINUED;
    public const string AVAILABLE_LIMITED_AVAILABILITY = 'LimitedAvailability';
    public const string AVAILABLE_OUT_OF_STOCK = 'OutOfStock';

    public const string CONDITION_NEW = 'NewCondition';
    public const string CONDITION_DAMAGED = 'DamagedCondition';
    public const string CONDITION_REFURBISHED = 'RefurbishedCondition';
    public const string CONDITION_USED = 'UsedCondition';

    private const array AVAILABILITIES = [
        self::AVAILABLE_DISCONTINUED,
        self::AVAILABLE_IN_STOCK,
        self::AVAILABLE_IN_STORE_ONLY,
        self::AVAILABLE_LIMITED_AVAILABILITY,
        self::AVAILABLE_ONLINE_ONLY,
        self::AVAILABLE_OUT_OF_STOCK,
        self::AVAILABLE_PRE_ORDER,
        self::AVAILABLE_PRE_SALE,
        self::AVAILABLE_SOLD_OUT,
    ];

    private const array CONDITIONS = [
        self::CONDITION_NEW,
        self::CONDITION_DAMAGED,
        self::CONDITION_REFURBISHED,
        self::CONDITION_USED,
    ];

    protected string $type = 'Offer';

    /**
     * @param string $price  As written: `'0'` is kept (a free offer)
     */
    public function make(string $price, string $priceCurrency, string $availability = self::AVAILABLE_IN_STOCK, string $condition = self::CONDITION_NEW): static
    {
        $this->set('price', $price);
        $this->set('priceCurrency', $priceCurrency);

        $this->setAvailability($availability);
        $this->setItemCondition($condition);

        return $this;
    }

    /**
     * An AVAILABLE_* value; any other is taken as AVAILABLE_IN_STOCK.
     */
    public function setAvailability(string $availability = self::AVAILABLE_IN_STOCK): static
    {
        if (!in_array($availability, self::AVAILABILITIES, true)) {
            $availability = self::AVAILABLE_IN_STOCK;
        }
        $this->set('availability', 'https://schema.org/' . $availability);

        return $this;
    }

    /**
     * A CONDITION_* value; any other is taken as CONDITION_NEW.
     */
    public function setItemCondition(string $itemCondition = self::CONDITION_NEW): static
    {
        if (!in_array($itemCondition, self::CONDITIONS, true)) {
            $itemCondition = self::CONDITION_NEW;
        }
        $this->set('itemCondition', 'https://schema.org/' . $itemCondition);

        return $this;
    }

    /**
     * A product category: its name, URL, or id in Google's taxonomy.
     */
    public function setCategory(string|int $category): static
    {
        $this->set('category', $category);
        return $this;
    }

    /**
     * The offer's page.
     */
    public function setUrl(string $url): static
    {
        $this->set('url', $url);
        return $this;
    }

    public function setSeller(SellerEntity $seller): static
    {
        $this->set('seller', $seller);
        return $this;
    }
}
