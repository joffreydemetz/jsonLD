<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org Organization.
 */
class OrganizationEntity extends Entity
{
    protected string $type = 'Organization';

    /**
     * @param string $logo  The logo URL, `''` for none; setLogo() takes one with its size
     */
    public function make(string $name, string $url, string $logo, string $email = '', string $telephone = ''): static
    {
        $this->set('name', $name);
        $this->set('url', $url);
        $this->set('email', $email);
        $this->set('telephone', $telephone);

        if ('' !== $logo) {
            $this->setLogo($this->urlToImageObjectEntity($logo));
        }

        return $this;
    }

    public function setLogo(ImageObjectEntity $logo): static
    {
        $this->set('logo', $logo);
        return $this;
    }
}
