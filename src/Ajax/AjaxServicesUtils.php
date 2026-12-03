<?php

/**
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

namespace GambWPMigrator\Ajax;

use GambWPMigrator\Ajax\ServicesBrand;
use GambWPMigrator\Ajax\ServicesDashboard;
use GambWPMigrator\Ajax\ServicesImport;
use GambWPMigrator\Ajax\ServicesNotifications;
use GambWPMigrator\Ajax\ServicesPackage;
use GambWPMigrator\Ajax\ServicesRecovery;
use GambWPMigrator\Ajax\ServicesSchedule;
use GambWPMigrator\Ajax\ServicesSettings;
use GambWPMigrator\Ajax\ServicesStorage;
use GambWPMigrator\Ajax\ServicesTools;

class AjaxServicesUtils
{
    /**
     * Init ajax hooks
     *
     * @return void
     */
    public static function loadServices()
    {
        (new ServicesImport())->init();
        (new ServicesRecovery())->init();
        (new ServicesSchedule())->init();
        (new ServicesStorage())->init();
        (new ServicesDashboard())->init();
        (new ServicesSettings())->init();
        (new ServicesNotifications())->init();
        (new ServicesPackage())->init();
        (new ServicesTools())->init();
        (new ServicesBrand())->init();
    }
}
