<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org ImageObject: url, width, height.
 */
class ImageObjectEntity extends Entity
{
    protected string $type = 'ImageObject';

    /**
     * Sets the URL, and the size in pixels when it is known. Nothing is read: see readSize().
     */
    public function make(string $url, ?int $width = null, ?int $height = null): static
    {
        $this->set('url', $url);
        $this->set('width', $width);
        $this->set('height', $height);

        return $this;
    }

    /**
     * Reads the width and height from the image itself. A remote image is **downloaded**, while
     * the page renders if you call it there (PHP's socket timeout applies, 60 s by default):
     * give make() a local path or a size you stored instead. An image that cannot be read
     * leaves the size as it is.
     */
    public function readSize(): static
    {
        $url = $this->get('url');

        // a NUL byte is no image either (getimagesize() throws, which @ does not hide)
        if (is_string($url) && !\str_contains($url, "\0") && ($size = @\getimagesize($url))) {
            $this->set('width', $size[0]);
            $this->set('height', $size[1]);
        }

        return $this;
    }
}
