<?php

/**
 * gamb-wp-migrator Backup row in table Backups list
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */

$tooltipStatusContent  = $tplMng->render('admin_pages/packages/packages_table_head_status_icons', [], false);
$tooltopCreatedContent = __(
    'Backup date and time expressed in UTC (Coordinated Universal Time). 
    The displayed date corresponds to the server\'s international time, independent of local time zones.',
    'gamb-wp-migrator'
);
?>
<h2 class="screen-reader-text"><?php esc_html_e('Backups list', 'gamb-wp-migrator') ?></h2>
<thead>
    <tr>
        <th class="dup-check-column" style="width:10px;">
            <input 
                type="checkbox" 
                id="dup-chk-all" 
                title="<?php esc_attr_e("Select all Backups", 'gamb-wp-migrator') ?>"
                onclick="DupPro.Pack.SetDeleteAll()" 
            >
        </th>
        <th class="dup-name-column" >
            <?php esc_html_e("Name", 'gamb-wp-migrator') ?>
        </th>
        <th class="dup-note-column">
            <?php esc_html_e("Note", 'gamb-wp-migrator') ?>
        </th>
        <th class="dup-storages-column">
            <?php esc_html_e("Storages", 'gamb-wp-migrator') ?>
        </th>
        <th class="dup-flags-column">
            <?php esc_html_e("Status", 'gamb-wp-migrator') ?>&nbsp;
            <i 
                class="fa-solid fa-circle-info"
                data-tooltip-title="<?php esc_attr_e("Status Icons", 'gamb-wp-migrator'); ?>"
                data-tooltip="<?php echo esc_attr($tooltipStatusContent); ?>"
            ></i>
        </th>
        <th class="dup-size-column">
            <?php esc_html_e("Size", 'gamb-wp-migrator') ?>
        </th>
        <th class="dup-created-column">
            <?php esc_html_e("Created", 'gamb-wp-migrator') ?>&nbsp;
            <i 
                class="fa-solid fa-circle-info"
                data-tooltip-title="<?php esc_attr_e('Backup Date/Time', 'gamb-wp-migrator'); ?>"
                data-tooltip="<?php echo esc_attr($tooltopCreatedContent); ?>"
            ></i>
        </th>
        <th class="dup-age-column">
            <?php esc_html_e("Age", 'gamb-wp-migrator') ?>
        </th>
        <th class="dup-download-column" style="width:75px;"></th>
        <th class="dup-restore-column" style="width:25px;"></th>
        <th id="dup-header-chkall" class="dup-details-column" >
        <?php if ($tplData['totalElements'] > 0) { ?>
                <span class="link-style" title="<?php esc_attr_e('Expand/Collapse All', 'gamb-wp-migrator'); ?>" >
                    <i class="fa-solid fa-plus"></i>
                </span>
        <?php } ?>
        </th>
    </tr>
</thead>
