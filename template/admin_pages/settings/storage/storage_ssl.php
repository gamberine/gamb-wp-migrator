<?php

/**
 * @package gamb-wp-migrator
 */

defined("ABSPATH") or die("");

use GambWPMigrator\Controllers\SettingsPageController;

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */

$global = GAMB_WP_MIGRATOR_Global_Entity::getInstance();
?>
<h3 class="title">
    <?php esc_html_e("SSL", 'gamb-wp-migrator'); ?>
</h3>
<hr>
<p class="description">
    <?php esc_html_e("Do not modify SSL settings unless you know the expected result or have talked to support.", 'gamb-wp-migrator'); ?>
</p>

<label class="lbl-larger" >
    <?php esc_html_e("SSL certificates", 'gamb-wp-migrator'); ?>
</label>
<div class="margin-bottom-1" >
    <input 
        type="checkbox" 
        name="ssl_useservercerts" 
        id="ssl_useservercerts" 
        value="1"
        class="margin-0"
        <?php checked($global->ssl_useservercerts); ?> 
    >
    <label for="ssl_useservercerts">
        <?php esc_html_e("Use server's SSL certificates", 'gamb-wp-migrator'); ?>
    </label>
    <p class="description">
        <?php
        esc_html_e(
            "To use server's SSL certificates please enable it. 
            By default gamb-wp-migrator Pro uses its own store of SSL certificates to verify the identity of remote storage sites.",
            'gamb-wp-migrator'
        );
        ?>
    </p>

    <input 
        type="checkbox" 
        name="ssl_disableverify" 
        id="ssl_disableverify" 
        value="1"
        class="margin-0"
        <?php checked($global->ssl_disableverify); ?> 
    >
    <label for="ssl_disableverify">
        <?php esc_html_e("Disable verification of SSL certificates", 'gamb-wp-migrator'); ?>
    </label>
    <p class="description">
        <?php
        esc_html_e("To disable verification of a host and the peer's SSL certificate.", 'gamb-wp-migrator');
        ?>
    </p>
</div>

<label class="lbl-larger" >
    <?php esc_html_e("Use IPv4 only", 'gamb-wp-migrator'); ?>
</label>
<div class="margin-bottom-1" >
    <input
        type="checkbox" 
        name="ipv4_only" 
        id="ipv4_only" 
        value="1"
        class="margin-0"
        <?php checked($global->ipv4_only); ?> 
    >
    <label for="ipv4_only">
        <?php esc_html_e("Use IPv4 only", 'gamb-wp-migrator'); ?>
    </label>
    <p class="description">
        <?php
        esc_html_e(
            "To use IPv4 only, which can help if your host has a broken IPv6 setup (currently only supported by Google Drive)",
            'gamb-wp-migrator'
        );
        ?>
    </p>
</div>