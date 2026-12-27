<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

use JDZ\JsonLd\ImageObjectEntity;

/**
 * A schema.org entity: its properties in `$json`, `@type` from the subclass.
 * Build it with the subclass's make() and setters, then validate() and export().
 */
class Entity implements \JsonSerializable
{
    /**
     * The properties, in order; nested entities stay objects until json_encode(). Public:
     * read it to walk a list (`$list->json['itemListElement']`).
     *
     * @var array<string, mixed>
     */
    public array $json = [];
    protected string $type;
    protected bool $inContext;

    /**
     * @param bool $inContext  The top entity of a block: adds `@context` and lets export() print it
     */
    public function __construct(bool $inContext = false)
    {
        $this->inContext = $inContext;

        if (true === $this->inContext) {
            $this->set('@context', 'https://schema.org');
        }

        $this->set('@type', $this->type);
    }

    /**
     * Completes the computed properties (see the subclasses), nested entities included.
     *
     * @return $this
     */
    public function validate()
    {
        foreach ($this->json as $key => $value) {
            if ($value instanceof Entity) {
                $this->json[$key]->validate();
            }
        }

        return $this;
    }

    /**
     * The `<script type="application/ld+json">` block, `''` unless the entity is in context.
     * `<` and `>` are written `\u003C` / `\u003E`, so no value can close the element.
     */
    public function export(bool $pretty = true): string
    {
        $str = '';

        if (true === $this->inContext) {
            // JSON_HEX_TAG writes < and > as \u003C and \u003E: a value holding
            // "</script>" cannot close the element (the decoded JSON is the same)
            $mask = \JSON_HEX_TAG | \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES | \JSON_PARTIAL_OUTPUT_ON_ERROR;
            if (true === $pretty) {
                $mask |= \JSON_PRETTY_PRINT;
            }

            $str  = '<script type="application/ld+json">' . \PHP_EOL;
            $str .= \json_encode($this->json, $mask) . \PHP_EOL;
            $str .= '</script>' . \PHP_EOL;
        }

        return $str;
    }

    /** The properties, for json_encode(). */
    public function jsonSerialize(): mixed
    {
        // nested entities are serialised by json_encode() itself, through their own
        // jsonSerialize() (a loop here assigned them to a variable and dropped it)
        return $this->json;
    }

    /** A property, or $default when it is not set. */
    public function get(string $key, mixed $default = null)
    {
        if (isset($this->json[$key])) {
            return $this->json[$key];
        }
        return $default;
    }

    /**
     * Sets a property, unless the value is empty (`null`, `''`, `false`, `[]`): an empty value
     * is no property. A zero is a value (a free offer's price `'0'`).
     *
     * @return $this
     */
    public function set(string $key, mixed $value)
    {
        // an empty value is no property, a zero is a value (a free offer's price "0")
        if (null !== $value && '' !== $value && false !== $value && [] !== $value) {
            $this->json[$key] = $value;
        }
        return $this;
    }

    /** Whether a property is set. */
    public function has(string $key): bool
    {
        return isset($this->json[$key]);
    }

    /**
     * Removes a property.
     *
     * @return $this
     */
    public function clear(string $key)
    {
        if (true === $this->has($key)) {
            unset($this->json[$key]);
        }
        return $this;
    }

    /** An ImageObject of the URL (see ImageObjectEntity::make(): the image is read for its size). */
    public function urlToImageObjectEntity(string $url): ImageObjectEntity
    {
        return (new ImageObjectEntity())
          ->make($url);
    }
}
