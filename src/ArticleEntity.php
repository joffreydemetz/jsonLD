<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

use JDZ\JsonLd\Entity;
use JDZ\JsonLd\WebPageEntity;
use JDZ\JsonLd\PersonEntity;
use JDZ\JsonLd\OrganizationEntity;

/**
 * schema.org Article, its page as mainEntityOfPage.
 */
class ArticleEntity extends Entity
{
    protected string $type = 'Article';

    /**
     * Sets the page (a WebPage of the URL), headline, abstract and publication date.
     *
     * @return $this
     */
    public function make(string $url, string $headline, string $abstract, string $datePublished)
    {
        $this->setMainEntityOfPage(
            (new WebPageEntity())
            ->make($url),
        );

        $this->set('headline', $headline);
        $this->set('abstract', $abstract);
        $this->set('datePublished', $datePublished);

        return $this;
    }

    /** @return $this */
    public function setMainEntityOfPage(WebPageEntity $mainEntityOfPage)
    {
        $this->set('mainEntityOfPage', $mainEntityOfPage);
        return $this;
    }

    /** @return $this */
    public function setAuthor(PersonEntity $author)
    {
        $this->set('author', $author);
        return $this;
    }

    /** @return $this */
    public function setPublisher(OrganizationEntity $publisher)
    {
        $this->set('publisher', $publisher);
        return $this;
    }
}
