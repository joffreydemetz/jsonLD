<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\JsonLd;

use JDZ\JsonLd\ItemListEntity;

/**
 * schema.org BreadcrumbList: an ItemList of the crumbs, first to last.
 */
class BreadcrumbListEntity extends ItemListEntity
{
    protected string $type = 'BreadcrumbList';
}
