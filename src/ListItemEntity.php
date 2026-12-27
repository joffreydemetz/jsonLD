<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org ListItem: a position and an item (`@id`, name).
 */
class ListItemEntity extends Entity
{
    protected string $type = 'ListItem';

    /**
     * @param int $position  Replaced by the list's own numbering when the item is added to one
     */
    public function make(string $url, string $name = '', int $position = 0): static
    {
        $this->set('position', $position);

        $item = [];
        $item['@id'] = $url;
        if ('' !== $name) {
            $item['name'] = $name;
        }
        $this->set('item', (object) $item);

        return $this;
    }
}
