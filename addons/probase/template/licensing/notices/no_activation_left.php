<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Addons\ProBase\LicensingController;
use GambWPMigrator\Controllers\SettingsPageController;
use GambWPMigrator\Core\CapMng;
use GambWPMigrator\Core\Controllers\ControllersManager;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */

$licensing_tab_url = ControllersManager::getMenuLink(
    ControllersManager::SETTINGS_SUBMENU_SLUG,
    SettingsPageController::L2_SLUG_GENERAL
);
$dashboard_url     = GambWPMigrator_PRO_BLOG_URL . 'my-account';
$img_url           = plugins_url('gamb-wp-migrator/assets/img/warning.png');

?>
<span class='dashicons dashicons-warning'></span>
<div class="dup-sub-content">
    <h3>
        <?php esc_html_e('gamb-wp-migrator Pro\'s license is deactivated because you\'re out of site activations.', 'gamb-wp-migrator'); ?>
    </h3>
    <?php esc_html_e('You\'re currently missing:', 'gamb-wp-migrator'); ?>
    <ul class="dup-pro-simple-style-disc" >
        <li><?php esc_html_e('Access to Advanced Features', 'gamb-wp-migrator'); ?></li>
        <li><?php esc_html_e('Scheduled Backups', 'gamb-wp-migrator'); ?></li>
        <li><?php esc_html_e('Storages Management', 'gamb-wp-migrator'); ?></li>
        <li><?php esc_html_e('Templates Management', 'gamb-wp-migrator'); ?></li>
        <li><?php esc_html_e('New Features', 'gamb-wp-migrator'); ?></li>
        <li><?php esc_html_e('Important Updates for Security Patches', 'gamb-wp-migrator'); ?></li>
        <li><?php esc_html_e('Bug Fixes', 'gamb-wp-migrator'); ?></li>
        <li><?php esc_html_e('Support Requests', 'gamb-wp-migrator'); ?></li>
    </ul>
    <?php
    if (CapMng::can(CapMng::CAP_LICENSE, false)) {
        printf(
            wp_kses(
                _x(
                    'Upgrade your license using the %1$sgamb-wp-migrator Dashboard%2$s or deactivate plugin on old sites.<br/>
                    After making necessary changes %3$srefresh the license status%4$s.',
                    '1 and 2 are opening and 3 and 4 are closing anchor tags (<a> and </a>)',
                    'gamb-wp-migrator'
                ),
                [
                    'br' => [],
                ]
            ),
            '<a href="' . esc_url($dashboard_url) . '" target="_blank">',
            '</a>',
            '<a href="' . esc_url($licensing_tab_url) . '">',
            '</a>'
        );
    } else {
        echo '<b>' . esc_html__(
            'Please contact the gamb-wp-migrator license manager to activate it.',
            'gamb-wp-migrator'
        ) . '</b>';
    }
    ?>
</div>