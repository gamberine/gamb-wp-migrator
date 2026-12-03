<?php

/**
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

namespace GambWPMigrator\Libs\DupArchive\Info;

use GambWPMigrator\Libs\DupArchive\Headers\DupArchiveDirectoryHeader;
use GambWPMigrator\Libs\DupArchive\Headers\DupArchiveFileHeader;
use GambWPMigrator\Libs\DupArchive\Headers\DupArchiveHeader;

class DupArchiveInfo
{
    /** @var ?DupArchiveHeader */
    public $archiveHeader;
    /** @var DupArchiveFileHeader[] */
    public $fileHeaders = [];
    /** @var DupArchiveDirectoryHeader[] */
    public $directoryHeaders = [];

    /**
     * Class constructor
     */
    public function __construct()
    {
    }
}
