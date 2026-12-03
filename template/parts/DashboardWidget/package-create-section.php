<?php

/**
 * gamb-wp-migrator Backup row in table Backups list
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

use GambWPMigrator\Addons\ProBase\License\License;
use GambWPMigrator\Controllers\PackagesPageController;
use GambWPMigrator\Core\CapMng;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \gamb-wp-migrator\Core\Views\TplMng  $tplMng
 * @var array<string, mixed> $tplData
 */

$tooltipTitle   = esc_attr__('Backup creation', 'gamb-wp-migrator');
$tooltipContent = esc_attr__(
    'This will create a new Backup. If a Backup is currently running then this button will be disabled.',
    'gamb-wp-migrator'
);
$disableCreate  = GAMB_WP_MIGRATOR_Package::isPackageRunning() || GAMB_WP_MIGRATOR_Package::isPackageCancelling();
?>
<div class="dup-section-package-create dup-flex-content">
    <span>
        <?php esc_html_e('Last backup:', 'gamb-wp-migrator'); ?>
        <span class="dup-last-backup-info">
            <?php
                echo wp_kses(
                    $tplData['lastBackupString'],
                    [
                        'b'    => [],
                        'span' => [
                            'class' => [],
                        ],
                    ]
                );
                ?>
        </span>
    </span>
    <?php if (CapMng::can(CapMng::CAP_CREATE, false) && (!is_multisite() || License::can(License::CAPABILITY_MULTISITE))) { ?>
    <span
        class="dup-new-package-wrapper"
        data-tooltip-title="<?php echo esc_attr($tooltipTitle); ?>"
        data-tooltip="<?php echo esc_attr($tooltipContent); ?>"
    >
        <a  
            id="dup-pro-create-new" 
            class="button button-primary <?php echo $disableCreate ? 'disabled' : ''; ?>"
            href="<?php echo esc_url(PackagesPageController::getInstance()->getPackageBuildS1Url()); ?>"
        >
            <?php esc_html_e('Create New', 'gamb-wp-migrator'); ?>
        </a>
    </span>
    <?php } ?>
</div>
