<?php

/**
 * Map item class
 *
 * @package VendorGambWPMigrator\Amk\JsonSerialize
 */
namespace VendorGambWPMigrator\Amk\JsonSerialize;

/**
 * Map item element
 */
class MapItem
{
    /** @var ?string */
    public $type = null;
    /** @var self[] */
    public $childs = [];
}
