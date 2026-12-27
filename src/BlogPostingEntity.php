<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org BlogPosting, its page as mainEntityOfPage.
 */
class BlogPostingEntity extends Entity
{
    protected string $type = 'BlogPosting';

    /**
     * Sets the page, headline, abstract, image and dates; an author name gives a Person, a
     * publisher name an Organization.
     */
    public function make(string $url, string $headline, string $abstract, string $datePublished, string $image, string $author = '', string $dateModified = '', string $publisher = ''): static
    {
        $this->setMainEntityOfPage(
            (new WebPageEntity())
            ->make($url),
        );

        $this->set('headline', $headline);
        $this->set('abstract', $abstract);
        $this->set('image', $image);
        $this->set('datePublished', $datePublished);
        $this->set('dateModified', $dateModified);

        if ('' !== $author) {
            $this->setAuthor(
                (new PersonEntity())
                ->make($author),
            );
        }

        if ('' !== $publisher) {
            $this->setPublisher(
                (new OrganizationEntity())
                ->make($publisher, '', ''),
            );
        }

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
