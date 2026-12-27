<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

use JDZ\JsonLd\Entity;

/**
 * schema.org Person.
 */
class PersonEntity extends Entity
{
    protected string $type = 'Person';

    /** @return $this */
    public function make(string $name)
    {
        $this->set('name', $name);

        return $this;
    }
}
