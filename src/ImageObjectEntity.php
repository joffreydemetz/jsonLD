<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

use JDZ\JsonLd\Entity;

/**
 * schema.org ImageObject: url, width, height.
 */
class ImageObjectEntity extends Entity
{
    protected string $type = 'ImageObject';

    /**
     * Sets the URL, and the width and height read from the image itself.
     *
     * `getimagesize()` opens the URL: a remote image is downloaded while the page renders
     * (PHP's socket timeout, 60 s by default, applies), and nothing reports a slow or dead host;
     * an unreadable image just has no width / height.
     *
     * @return $this
     */
    public function make(string $url)
    {
        $this->set('url', $url);

        // An unreadable or unreachable image only means no width/height: never a warning
        // a NUL byte is no image either (getimagesize() threw a ValueError, which @ does not hide)
        if ($url && !\str_contains($url, "\0") && ($size = @\getimagesize($url))) {
            $this->set('width', $size[0]);
            $this->set('height', $size[1]);
        }

        return $this;
    }
}
