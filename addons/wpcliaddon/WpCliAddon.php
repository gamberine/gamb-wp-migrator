<?php

/**
 * Add wp cli commands
 *
 * Name: WP-CLI Addon
 * Version: 1
 * Author: gamb-wp-migrator
 * Author URI: http://snapcreek.com
 *
 * PHP version 7.4
 *
 * @category  gamb-wp-migrator
 * @package   Plugin
 * @author    gamb-wp-migrator
 * @copyright 2011-2024  Snapcreek LLC
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GPLv3
 * @version   GIT: $Id$
 * @link      https://gamb-wp-migrator.com/
 */

namespace GambWPMigrator\Addons\WpCliAddon;

/**
 * Version Pro Base addon class
 *
 * @category gamb-wp-migrator
 * @package  Plugin
 * @author   Snapcreek <admin@snapcreek.com>
 * @license  https://www.gnu.org/licenses/gpl-3.0.html GPLv3
 * @link     http://snapcreek.com
 */
class WpCliAddon extends \GambWPMigrator\Core\Addons\AbstractAddonCore
{
    /**
     * @return void
     */
    public function init()
    {
        $cli = new GambWPMigratorCli();
    }

    /**
     *
     * @return string
     */
    public static function getAddonPath()
    {
        return __DIR__;
    }

    /**
     *
     * @return string
     */
    public static function getAddonFile()
    {
        return __FILE__;
    }
}
