<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org Person.
 */
class PersonEntity extends Entity
{
    protected string $type = 'Person';

    public function make(string $name): static
    {
        $this->set('name', $name);

        return $this;
    }
}
