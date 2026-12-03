<?php

/**
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

namespace GambWPMigrator\Package\Create\DupArchive;

use GAMB_WP_MIGRATOR_Log;
use GambWPMigrator\Libs\DupArchive\DupArchiveLoggerBase;

/**
 * Dup archive logger
 */
class Logger extends DupArchiveLoggerBase
{
    /**
     * Log function
     *
     * @param string  $s                       string to log
     * @param boolean $flush                   if true flish log
     * @param ?string $callingFunctionOverride calling function
     *
     * @return void
     */
    public function log($s, $flush = false, $callingFunctionOverride = null)
    {
        // rsr todo ignoring flush for now
        GAMB_WP_MIGRATOR_Log::trace($s, true, $callingFunctionOverride);
    }
}
