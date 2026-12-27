<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org ItemList: numbered ListItem entries.
 */
class ItemListEntity extends Entity
{
    protected string $type = 'ItemList';

    /**
     * Sets numberOfItems to the item count when it is not set; make()'s count wins.
     */
    public function validate(): static
    {
        if (false === $this->has('numberOfItems')) {
            $this->set('numberOfItems', $this->countItems());
        }

        return parent::validate();
    }

    /**
     * Sets the URL and the count, and **empties the list**: call it before adding items.
     *
     * @param int|null $numberOfItems  When the list shows a part of the items, how many there are;
     *                                 null lets validate() count those of the list
     */
    public function make(string $url, ?int $numberOfItems = null): static
    {
        $this->set('url', $url);
        null === $numberOfItems ? $this->clear('numberOfItems') : $this->set('numberOfItems', $numberOfItems);

        $this->json['itemListElement'] = [];

        return $this;
    }

    /**
     * Adds a ListItem of a URL and a name.
     */
    public function addListItemWithUrl(string $url, string $name = ''): static
    {
        $listItem = (new ListItemEntity())
          ->make($url, $name);

        $this->addListItem($listItem);

        return $this;
    }

    /**
     * Adds an item, its position the next of this list (1, 2, …).
     */
    public function addListItem(ListItemEntity $listItem): static
    {
        // position is per list: the next slot of THIS instance, never a counter
        // shared across instances (or across subclasses, as a static would be)
        $listItem->set('position', $this->countItems() + 1);

        $this->json['itemListElement'][] = $listItem;

        return $this;
    }

    private function countItems(): int
    {
        return count($this->json['itemListElement'] ?? []);
    }
}
