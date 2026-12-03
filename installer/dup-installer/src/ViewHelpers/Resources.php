<?php

/**
 * @package gamb-wp-migrator\Installer
 */

namespace GambWPMigrator\Installer\ViewHelpers;

use GambWPMigrator\Installer\Core\Security;
use GambWPMigrator\Installer\Core\InstState;

class Resources
{
    /**
     * Return assets base URL
     *
     * @return string
     */
    public static function getAssetsBaseUrl()
    {
        if (InstState::isBridgeInstall()) {
            return Security::getInstance()->getOriginalInstallerUrl();
        } else {
            return DUPX_INIT_URL;
        }
    }
}
