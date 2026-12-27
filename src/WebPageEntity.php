<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org WebPage, identified by its URL (`@id`).
 */
class WebPageEntity extends Entity
{
    protected string $type = 'WebPage';

    public function make(string $url): static
    {
        $this->set('@id', $url);

        return $this;
    }
}
