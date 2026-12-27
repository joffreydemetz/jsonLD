<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org Article, its page as mainEntityOfPage.
 */
class ArticleEntity extends Entity
{
    protected string $type = 'Article';

    /**
     * Sets the page (a WebPage of the URL), headline, abstract and publication date.
     */
    public function make(string $url, string $headline, string $abstract, string $datePublished): static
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

    public function setMainEntityOfPage(WebPageEntity $mainEntityOfPage): static
    {
        $this->set('mainEntityOfPage', $mainEntityOfPage);
        return $this;
    }

    public function setAuthor(PersonEntity $author): static
    {
        $this->set('author', $author);
        return $this;
    }

    public function setPublisher(OrganizationEntity $publisher): static
    {
        $this->set('publisher', $publisher);
        return $this;
    }
}
