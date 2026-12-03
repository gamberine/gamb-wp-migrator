<?php

/**
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

namespace GambWPMigrator\Addons\GDriveAddon\Models;

use GambWPMigrator\Models\Storages\StoragePathInfo;
use VendorGambWPMigrator\Google\Service\Drive\DriveFile;

class GDriveStoragePathInfo extends StoragePathInfo
{
    /** @var string */
    public $id = '';

    /** @var string */
    public $name = '';

    /** @var string */
    public $mimeType = '';

    /** @var string */
    public $webUrl = '';

    /** @var string */
    public $md5Checksum = '';

    /** @var DriveFile */
    public $file;
}
