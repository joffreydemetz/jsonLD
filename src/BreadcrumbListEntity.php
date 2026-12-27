<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

/**
 * schema.org BreadcrumbList: an ItemList of the crumbs, first to last.
 */
class BreadcrumbListEntity extends ItemListEntity
{
    protected string $type = 'BreadcrumbList';
}
