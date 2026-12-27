<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

use JDZ\JsonLd\Entity;

/**
 * schema.org WebPage, identified by its URL (`@id`).
 */
class WebPageEntity extends Entity
{
    protected string $type = 'WebPage';

    /** @return $this */
    public function make(string $url)
    {
        $this->set('@id', $url);

        return $this;
    }
}
