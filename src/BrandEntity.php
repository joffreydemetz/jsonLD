<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org Brand.
 */
class BrandEntity extends Entity
{
    protected string $type = 'Brand';

    /**
     * @param string $logo  The logo URL, as is (setLogo() takes an ImageObject)
     */
    public function make(string $name, string $logo = '', string $url = ''): static
    {
        $this->set('name', $name);
        $this->set('logo', $logo);
        $this->set('url', $url);

        return $this;
    }

    public function setLogo(ImageObjectEntity $logo): static
    {
        $this->set('logo', $logo);
        return $this;
    }
}
