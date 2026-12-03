<?php

/**
 * cloudways custom hosting class
 *
 * Standard: PSR-2
 *
 * @package SC\DUPX\HOST
 * @link    http://www.php-fig.org/psr/psr-2/
 */

use GambWPMigrator\Libs\Snap\SnapUtil;

class GAMB_WP_MIGRATOR_Cloudways_Host implements GAMB_WP_MIGRATOR_Host_interface
{
    public static function getIdentifier(): string
    {
        return GAMB_WP_MIGRATOR_Custom_Host_Manager::HOST_CLOUDWAYS;
    }

    public function isHosting()
    {
        ob_start();
        SnapUtil::phpinfo();
        $serverinfo = ob_get_clean();
        return (strpos($serverinfo, "cloudwaysapps") !== false);
    }

    public function init()
    {
    }
}
