<?php

/**
 * Interface that collects the functions of initial gamb-wp-migrator Bootstrap
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

namespace GambWPMigrator\Core;

use GambWPMigrator\MuPlugin\MuGenerator;
use GambWPMigrator\Utils\ExpireOptions;
use GambWPMigrator\Utils\UsageStatistics\CommStats;
use GambWPMigrator\Utils\UsageStatistics\PluginData;

/**
 * Uninstall class
 */
class Unistall
{
    /**
     * Registrer unistall hoosk
     *
     * @return void
     */
    public static function registreHooks()
    {
        if (is_admin()) {
            register_deactivation_hook(GambWPMigrator____FILE, [self::class, 'deactivate']);
        }
    }

    /**
     * Deactivation Hook:
     * Hooked into `register_deactivation_hook`.  Routines used to deactivate the plugin
     * For uninstall see uninstall.php  WordPress by default will call the uninstall.php file
     *
     * @return void
     */
    public static function deactivate()
    {
        MigrationMng::renameInstallersPhpFiles();

        //Logic has been added to uninstall.php
        //Force recalculation of next run time on activation
        //see the function \GAMB_WP_MIGRATOR_Package_Runner::calculate_earliest_schedule_run_time()
        \GAMB_WP_MIGRATOR_Log::trace("Resetting next run time for active schedules");
        $activeSchedules = \GAMB_WP_MIGRATOR_Schedule_Entity::get_active();
        ExpireOptions::deleteAll();
        foreach ($activeSchedules as $activeSchedule) {
            $activeSchedule->next_run_time = -1;
            $activeSchedule->save();
        }

        // Unschedule custom cron event for cleanup if it's scheduled
        if (wp_next_scheduled(\GAMB_WP_MIGRATOR_Global_Entity::CLEANUP_HOOK)) {
            // Unschedule the hook
            $timestamp = wp_next_scheduled(\GAMB_WP_MIGRATOR_Global_Entity::CLEANUP_HOOK);
            wp_unschedule_event($timestamp, \GAMB_WP_MIGRATOR_Global_Entity::CLEANUP_HOOK);
        }

        MuGenerator::remove();

        do_action('gamb-wp-migrator_pro_after_deactivation');
    }
}
