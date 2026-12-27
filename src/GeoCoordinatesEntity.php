<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org GeoCoordinates.
 */
class GeoCoordinatesEntity extends Entity
{
    protected string $type = 'GeoCoordinates';

    public function make(string $latitude, string $longitude): static
    {
        $this->set('latitude', $latitude);
        $this->set('longitude', $longitude);

        return $this;
    }
}
