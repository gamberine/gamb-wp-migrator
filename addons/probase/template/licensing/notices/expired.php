<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Core\CapMng;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */

$renewal_url = $tplData['renewal_url'];
?>
<span class='dashicons dashicons-warning'></span>
<div class="dup-sub-content">
    <h3>
        <?php esc_html_e('Warning! Your gamb-wp-migrator Pro license has expired...', 'gamb-wp-migrator');?>
    </h3>
    <?php esc_html_e('You\'re currently missing:', 'gamb-wp-migrator'); ?>
    <ul class="dup-pro-simple-style-disc" >
        <li><?php esc_html_e('Access to Advanced Features', 'gamb-wp-migrator'); ?></li>
        <li><?php $tplMng->render('licensing/notices/drm_schedules_msg'); ?></li>
        <li><?php esc_html_e('Storages Management', 'gamb-wp-migrator'); ?></li>
        <li><?php esc_html_e('Templates Management', 'gamb-wp-migrator'); ?></li>
        <li><?php esc_html_e('New Features', 'gamb-wp-migrator'); ?></li>
        <li><?php esc_html_e('Important Updates for Security Patches', 'gamb-wp-migrator'); ?></li>
        <li><?php esc_html_e('Bug Fixes', 'gamb-wp-migrator'); ?></li>
        <li><?php esc_html_e('Support Requests', 'gamb-wp-migrator'); ?></li>
    </ul>
    <?php if (CapMng::can(CapMng::CAP_LICENSE, false)) { ?>
        <a class="button primary small" target="_blank" href="<?php echo esc_url($renewal_url); ?>">
            <?php esc_html_e('Renew Now!', 'gamb-wp-migrator'); ?>
        </a>
    <?php } else { ?>
        <?php
        echo '<b>' . esc_html__(
            'Please contact the gamb-wp-migrator license manager to activate it.',
            'gamb-wp-migrator'
        ) . '</b>';
        ?>
    <?php } ?>
</div>
