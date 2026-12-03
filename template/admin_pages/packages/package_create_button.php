<?php

/**
 * gamb-wp-migrator Backup row in table Backups list
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

use GambWPMigrator\Controllers\PackagesPageController;
use GambWPMigrator\Core\CapMng;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \gamb-wp-migrator\Core\Views\TplMng  $tplMng
 * @var array<string, mixed> $tplData
 * @var bool $blur
 */
$blur          = $tplData['blur'];
$disableCreate = GAMB_WP_MIGRATOR_Package::isPackageRunning() || GAMB_WP_MIGRATOR_Package::isPackageCancelling();

if (CapMng::can(CapMng::CAP_CREATE, false) && !$blur) {
    $tipContent = __(
        'Create a new backup. If a backup is currently running then this button will be disabled.',
        'gamb-wp-migrator'
    );
    ?>  
    <span
        class="dup-new-package-wrapper"
        data-tooltip="<?php echo esc_attr($tipContent); ?>"
    >
        <a  
            href="<?php echo esc_url(PackagesPageController::getInstance()->getPackageBuildS1Url()); ?>"
            id="dup-pro-create-new" 
            class="button primary tiny font-bold margin-bottom-0 <?php echo $disableCreate ? 'disabled' : ''; ?>"
        >
            <b><?php esc_html_e('Add New', 'gamb-wp-migrator'); ?></b>
        </a>
    </span>
    <?php
}
