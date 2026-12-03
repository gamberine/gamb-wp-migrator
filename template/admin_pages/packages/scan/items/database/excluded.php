<?php

/**
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */
?>

<div class="scan-item">
    <div class="title" onclick="DupPro.Pack.toggleScanItem(this);">
        <div class="text"><i class="fa fa-caret-right"></i> <?php esc_html_e('Database excluded', 'gamb-wp-migrator');?></div>
        <div id="data-db-status-size1"></div>
    </div>
    <div class="info">
        <?php esc_html_e(
            'The database is excluded from the Backup build process. 
            To include it make sure to check the "Database" Backup component checkbox at Step 1 of the build process.',
            'gamb-wp-migrator'
        ); ?>
    </div>
</div> 
