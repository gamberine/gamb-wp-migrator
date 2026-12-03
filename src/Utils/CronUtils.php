<?php

namespace GambWPMigrator\Utils;

class CronUtils
{
    const INTERVAL_DAILTY  = 'gamb-wp-migrator_daily_cron';
    const INTERVAL_WEEKLY  = 'gamb-wp-migrator_weekly_cron';
    const INTERVAL_MONTHLY = 'gamb-wp-migrator_monthly_cron';

    /**
     * Init WordPress hooks
     *
     * @return void
     */
    public static function init()
    {
        add_filter('cron_schedules', [self::class, 'defaultCronIntervals']);
    }

    /**
     * Add gamb-wp-migrator pro cron schedules
     *
     * @param array<string, array<string,int|string>> $schedules schedules
     *
     * @return array<string, array<string,int|string>>
     */
    public static function defaultCronIntervals($schedules)
    {
        $schedules[self::INTERVAL_DAILTY] = [
            'interval' => DAY_IN_SECONDS,
            'display'  => __('Once a Day', 'gamb-wp-migrator'),
        ];

        $schedules[self::INTERVAL_WEEKLY] = [
            'interval' => WEEK_IN_SECONDS,
            'display'  => __('Once a Week', 'gamb-wp-migrator'),
        ];

        $schedules[self::INTERVAL_MONTHLY] = [
            'interval' => MONTH_IN_SECONDS,
            'display'  => __('Once a Month', 'gamb-wp-migrator'),
        ];

        return $schedules;
    }
}
