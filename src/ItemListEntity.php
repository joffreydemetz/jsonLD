<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

use JDZ\JsonLd\Entity;
use JDZ\JsonLd\ListItemEntity;

/**
 * schema.org ItemList: numbered ListItem entries.
 */
class ItemListEntity extends Entity
{
    protected string $type = 'ItemList';

    /**
     * Sets numberOfItems to the item count when it is not set; make()'s count wins.
     *
     * @return $this
     */
    public function validate()
    {
        if (false === $this->has('numberOfItems')) {
            // a list with no item counts 0 (a warning, then a TypeError)
            $this->set('numberOfItems', count($this->json['itemListElement'] ?? []));
        }

        return parent::validate();
    }

    /**
     * Sets the URL and the count, and **empties the list**: call it before adding items.
     *
     * @return $this
     */
    public function make(string $url, int $numberOfItems)
    {
        $this->set('url', $url);
        $this->set('numberOfItems', $numberOfItems);

        $this->json['itemListElement'] = [];

        return $this;
    }

    /**
     * Adds a ListItem of a URL and a name.
     *
     * @return $this
     */
    public function addListItemWithUrl(string $url, string $name = '')
    {
        $listItem = (new ListItemEntity())
          ->make($url, $name);

        $this->addListItem($listItem);

        return $this;
    }

    /**
     * Adds an item, its position the next of this list (1, 2, …).
     *
     * @return $this
     */
    public function addListItem(ListItemEntity $listItem)
    {
        // position is per list: the next slot of THIS instance, never a counter
        // shared across instances (or across subclasses, as a static would be)
        $listItem->set('position', count($this->json['itemListElement'] ?? []) + 1);

        $this->json['itemListElement'][] = $listItem;

        return $this;
    }
}
