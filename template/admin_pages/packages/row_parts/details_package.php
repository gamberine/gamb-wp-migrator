<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Controllers\PackagesPageController;
use GambWPMigrator\Core\CapMng;
use GambWPMigrator\Package\Recovery\RecoveryPackage;
use GambWPMigrator\Views\ViewHelper;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 * @var ?GAMB_WP_MIGRATOR_Package $package
 */

$package = $tplData['package'];

$pack_dbonly       = $package->isDBOnly();
$pack_format       = strtolower($package->Archive->Format);
$packageDetailsURL = PackagesPageController::getInstance()->getPackageDetailsURL($package->ID);
$txt_DBOnly        = __('DB Only', 'gamb-wp-migrator');
$archive_exists    = ($package->getLocalPackageFilePath(GAMB_WP_MIGRATOR_Package_File_Type::Archive) != false);
$isRecoveable      = RecoveryPackage::isPackageIdRecoveable($package->ID);

?>
<td colspan="9">
    <div  class="dup-package-row-details-wrapper" >
        <div class="dup-ovr-hdr">
            <h3 class="font-bold" >
                <i class="fas fa-archive"></i>
                <?php esc_html_e('Backup Overview', 'gamb-wp-migrator'); ?>
            </h3>
        </div>

        <div class="dup-ovr-bar-flex-box">
            <div>
                <label><?php esc_html_e('WordPress', 'gamb-wp-migrator');?></label>
                <?php echo esc_html($package->VersionWP); ?> &nbsp;
            </div>
            <div>
                <label><?php esc_html_e('Format', 'gamb-wp-migrator');?></label>
                <?php echo esc_html(strtoupper($pack_format)); ?>
            </div>
            <div>
                <label><?php esc_html_e('Files', 'gamb-wp-migrator');?></label>
                <?php echo ($pack_dbonly)
                    ? '<i>' . esc_html($txt_DBOnly) . '</i>'
                    : number_format($package->Archive->FileCount); ?>
            </div>
            <div>
                <label><?php esc_html_e('Folders', 'gamb-wp-migrator');?></label>
                <?php echo ($pack_dbonly)
                    ? '<i>' . esc_html($txt_DBOnly) . '</i>'
                    :  number_format($package->Archive->DirCount) ?>
            </div>
            <div>
                <label><?php esc_html_e('Tables', 'gamb-wp-migrator');?></label>
                <?php
                printf(
                    esc_html_x(
                        '%1$d of %2$d',
                        'Example: 7 of 10',
                        'gamb-wp-migrator'
                    ),
                    (int) $package->Database->info->tablesFinalCount,
                    (int) $package->Database->info->tablesBaseCount
                );
                ?>
            </div>
        </div>

        <div class="dup-ovr-ctrls-flex-box">
            <div class="flex-item">
                <?php
                if (CapMng::can(CapMng::CAP_EXPORT, false)) {
                    $tplMng->render('admin_pages/packages/row_parts/details_download_block');
                }
                ?>
            </div>

            <div class="flex-item dup-ovr-opts">
                <div class="dup-ovr-ctrls-hdrs">
                    <h3 class="font-bold margin-bottom-0">
                        <?php esc_html_e('Options', 'gamb-wp-migrator');?>
                    </h3>
                    <small class="xsmall dark-gray-color">
                        <i><?php esc_html_e('Backup actions.', 'gamb-wp-migrator'); ?></i>
                    </small>
                </div>
                <ul class="no-bullet">
                    <li>
                        <a
                            aria-label="<?php esc_attr_e("Go to Backup details screen", 'gamb-wp-migrator') ?>"
                            class="button hollow secondary expanded dup-details"
                            href="<?php echo esc_url($packageDetailsURL); ?>"
                        >
                            <span><i class="fas fa-search"></i> <?php esc_html_e("View Details", 'gamb-wp-migrator') ?></span>
                        </a>
                    </li>
                <?php if (CapMng::can(CapMng::CAP_STORAGE, false)) { ?>
                    <li>
                        <?php if ($archive_exists) : ?>
                            <button class="button hollow secondary expanded dup-transfer"
                                aria-label="<?php esc_attr_e('Go to Backup transfer screen', 'gamb-wp-migrator') ?>"
                                onclick="DupPro.Pack.OpenPackTransfer(<?php echo (int) $package->ID; ?>); return false;">
                                <span><i class="fa fa-exchange-alt fa-fw"></i> <?php esc_html_e("Transfer Backup", 'gamb-wp-migrator') ?></span>
                            </button>
                        <?php else : ?>
                            <span title="<?php esc_attr_e('Transfer Backups requires the use of built-in default storage!', 'gamb-wp-migrator') ?>">
                                <button class="button hollow secondary expanded disabled" >
                                    <span><i class="fa fa-exchange-alt fa-fw"></i> <?php esc_html_e("Transfer Backup", 'gamb-wp-migrator') ?></span>
                                </button>
                            </span>
                        <?php endif; ?>
                        </li>
                <?php } ?>

                <?php if (CapMng::can(CapMng::CAP_BACKUP_RESTORE, false)) { ?>
                    <li>
                        <button
                            aria-label="<?php esc_attr_e("Recover this Backup", 'gamb-wp-migrator') ?>"
                            class="button hollow secondary expanded dpro-btn-open-recovery-box <?php echo ($isRecoveable) ? '' : 'maroon'?>"
                            data-package-id="<?php echo (int) $package->ID; ?>"
                        >
                            <?php ViewHelper::disasterIcon(true); ?>
                            <?php esc_html_e("Disaster Recovery", 'gamb-wp-migrator'); ?>
                        </button>
                    </li>
                <?php } ?>
                </ul>
        </div>
    </div>
</td>
