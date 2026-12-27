<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * A schema.org entity: its properties in `$json`, `@type` from the subclass.
 * Build it with the subclass's make() and setters, then validate() and export().
 */
abstract class Entity implements \JsonSerializable
{
    /**
     * The properties, in order; nested entities stay objects until json_encode(). Public:
     * read it to walk a list (`$list->json['itemListElement']`).
     *
     * @var array<string, mixed>
     */
    public array $json = [];

    /** The `@type`, which each subclass must set. */
    protected string $type;

    /**
     * @param bool $inContext  The top entity of a block: adds `@context` and lets export() print it
     */
    public function __construct(protected readonly bool $inContext = false)
    {
        if (true === $this->inContext) {
            $this->set('@context', 'https://schema.org');
        }

        $this->set('@type', $this->type);
    }

    /**
     * Completes the computed properties (see the subclasses), nested entities included.
     */
    public function validate(): static
    {
        foreach ($this->json as $value) {
            if ($value instanceof self) {
                $value->validate();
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
        // json_encode() serialises the nested entities itself, through their jsonSerialize()
        return $this->json;
    }

    /** A property, or $default when it is not set. */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->json[$key] ?? $default;
    }

    /**
     * Sets a property, unless the value is empty (`null`, `''`, `false`, `[]`): an empty value
     * is no property. A zero is a value (a free offer's price `'0'`).
     */
    public function set(string $key, mixed $value): static
    {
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
     */
    public function clear(string $key): static
    {
        unset($this->json[$key]);
        return $this;
    }

    /** An ImageObject of the URL, without a size (see ImageObjectEntity::readSize()). */
    public function urlToImageObjectEntity(string $url): ImageObjectEntity
    {
        return (new ImageObjectEntity())
          ->make($url);
    }
}
