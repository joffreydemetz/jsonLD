<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org Place: a name, a map URL, coordinates.
 */
class PlaceEntity extends Entity
{
    protected string $type = 'Place';

    /**
     * The coordinates are added when both are given.
     */
    public function make(string $name, string $mapUrl = '', string $latitude = '', string $longitude = ''): static
    {
        $this->set('name', $name);

        // "0" is a coordinate (the equator and the Greenwich meridian had no geo)
        if ('' !== $latitude && '' !== $longitude) {
            $geo = (new GeoCoordinatesEntity())
              ->make($latitude, $longitude);

            $this->setGeo($geo);
        }

        if ($mapUrl) {
            $this->set('hasMap', $mapUrl);
        }

        return $this;
    }

    public function setGeo(GeoCoordinatesEntity $geo): static
    {
        $this->set('geo', $geo);

        return $this;
    }
}
