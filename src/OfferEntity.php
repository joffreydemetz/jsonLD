<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

use JDZ\JsonLd\Entity;
use JDZ\JsonLd\SellerEntity;

/**
 * schema.org Offer: price, currency, availability, item condition.
 * The AVAILABLE_* constants are the availabilities, CONDITION_* the item conditions.
 */
class OfferEntity extends Entity
{
    public const AVAILABLE_IN_STOCK = 'InStock';
    public const AVAILABLE_IN_STORE_ONLY = 'InStoreOnly';
    public const AVAILABLE_ONLINE_ONLY = 'OnlineOnly';
    public const AVAILABLE_SOLD_OUT = 'SoldOut';
    public const AVAILABLE_PRE_ORDER = 'PreOrder';
    public const AVAILABLE_PRE_SALE = 'PreSale';
    public const AVAILABLE_DISCOUNTINUED = 'Discontinued';
    public const AVAILABLE_LIMITED_AVAILABILITY = 'LimitedAvailability';
    public const AVAILABLE_OUT_OF_STOCK = 'OutOfStock';

    public const CONDITION_NEW = 'NewCondition';
    public const CONDITION_DAMAGED = 'DamagedCondition';
    public const CONDITION_REFURBISHED = 'RefurbishedCondition';
    public const CONDITION_USED = 'UsedCondition';
    /** @deprecated since 1.1.0, removed in 2.0.0: a condition, use CONDITION_USED */
    public const AVAILABLE_USED = self::CONDITION_USED;

    protected array $validAvailableStatus = [
        self::AVAILABLE_DISCOUNTINUED,
        self::AVAILABLE_IN_STOCK,
        self::AVAILABLE_IN_STORE_ONLY,
        self::AVAILABLE_LIMITED_AVAILABILITY,
        self::AVAILABLE_ONLINE_ONLY,
        self::AVAILABLE_OUT_OF_STOCK,
        self::AVAILABLE_PRE_ORDER,
        self::AVAILABLE_PRE_SALE,
        self::AVAILABLE_SOLD_OUT,
    ];

    protected array $validItemConditionStatus = [
        self::CONDITION_NEW,
        self::CONDITION_DAMAGED,
        self::CONDITION_REFURBISHED,
        self::CONDITION_USED,
    ];

    protected string $type = 'Offer';

    /**
     * @param string $price  As written: `'0'` is kept (a free offer)
     * @return $this
     */
    public function make(string $price, string $priceCurrency, string $availability = self::AVAILABLE_IN_STOCK, string $condition = self::CONDITION_NEW)
    {
        $this->set('price', $price);
        $this->set('priceCurrency', $priceCurrency);

        $this->setAvailability($availability);
        $this->setItemCondition($condition);

        return $this;
    }

    /**
     * An AVAILABLE_* value; any other is taken as AVAILABLE_IN_STOCK.
     *
     * @return $this
     */
    public function setAvailability(string $availability = self::AVAILABLE_IN_STOCK)
    {
        if (!in_array($availability, $this->validAvailableStatus)) {
            $availability = self::AVAILABLE_IN_STOCK;
        }
        $this->set('availability', 'https://schema.org/' . $availability);

        return $this;
    }

    /**
     * A CONDITION_* value; any other is taken as CONDITION_NEW.
     *
     * @return $this
     */
    public function setItemCondition(string $itemCondition = self::CONDITION_NEW)
    {
        if (!in_array($itemCondition, $this->validItemConditionStatus)) {
            $itemCondition = self::CONDITION_NEW;
        }
        $this->set('itemCondition', 'https://schema.org/' . $itemCondition);

        return $this;
    }

    /**
     * A product category id (Google's taxonomy).
     *
     * @return $this
     */
    public function setCategory(int $category)
    {
        $this->set('category', $category);
        return $this;
    }

    /**
     * The offer's page.
     *
     * @return $this
     */
    public function setUrl(string $url)
    {
        $this->set('url', $url);
        return $this;
    }

    /** @return $this */
    public function setSeller(SellerEntity $seller)
    {
        $this->set('seller', $seller);
        return $this;
    }
}
