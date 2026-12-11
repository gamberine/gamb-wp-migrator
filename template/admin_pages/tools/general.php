<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Controllers\ToolsPageController;
use GambWPMigrator\Core\CapMng;
use GambWPMigrator\Core\Controllers\ControllersManager;
use GambWPMigrator\Utils\Support\SupportToolkit;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */

$orphaned_filepaths = GAMB_WP_MIGRATOR_Server::getOrphanedPackageFiles();
$tplMng->render('admin_pages/diagnostics/purge_orphans_message');
$tplMng->render('admin_pages/diagnostics/clean_tmp_cache_message');
$tplMng->render('parts/migration/migration-message');

$resetPackagesDialog                 = new GAMB_WP_MIGRATOR_UI_Dialog();
$resetPackagesDialog->title          = __('Reset Backups ?', 'gamb-wp-migrator');
$resetPackagesDialog->message        = __('This will clear and reset all of the current temporary Backups.  Would you like to continue?', 'gamb-wp-migrator');
$resetPackagesDialog->progressText   = __('Resetting settings, Please Wait...', 'gamb-wp-migrator');
$resetPackagesDialog->jsCallback     = 'DupPro.Pack.ResetPackages()';
$resetPackagesDialog->progressOn     = false;
$resetPackagesDialog->okText         = __('Yes', 'gamb-wp-migrator');
$resetPackagesDialog->cancelText     = __('No', 'gamb-wp-migrator');
$resetPackagesDialog->closeOnConfirm = true;
$resetPackagesDialog->initConfirm();

$deleteRecordsDialog                 = new GAMB_WP_MIGRATOR_UI_Dialog();
$deleteRecordsDialog->title          = __('Delete Backup Records?', 'gamb-wp-migrator');
$deleteRecordsDialog->message        = '';
$deleteRecordsDialog->progressText   = __('Deleting backup records, Please Wait...', 'gamb-wp-migrator');
$deleteRecordsDialog->jsCallback     = 'DupPro.Pack.DeleteBackupRecords()';
$deleteRecordsDialog->progressOn     = false;
$deleteRecordsDialog->okText         = __('Yes', 'gamb-wp-migrator');
$deleteRecordsDialog->cancelText     = __('No', 'gamb-wp-migrator');
$deleteRecordsDialog->closeOnConfirm = true;
$deleteRecordsDialog->initConfirm();
?>
<form id="dup-tools-form" action="<?php echo ControllersManager::getCurrentLink(); ?>" method="post">
    <h2>
        <?php esc_html_e('General Tools', 'gamb-wp-migrator'); ?>
    </h2>
    <hr>
    
    <div class="dup-settings-wrapper">
        <label class="lbl-larger">
            <?php esc_html_e('Diagnostic Data', 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <button 
                type="button" 
                id="download-diagnostic-data-btn" 
                class="button secondary small margin-bottom-0" 
                data-url="<?php echo esc_attr(SupportToolkit::getSupportToolkitDownloadUrl()); ?>"
                <?php disabled(!SupportToolkit::isAvailable()); ?>
            >
                <?php esc_html_e('Get Diagnostic Data', 'gamb-wp-migrator'); ?>
            </button>
            <p class="description">
                <?php if (SupportToolkit::isAvailable()) : ?>
                    <?php esc_html_e('Downloads a ZIP archive with all relevant diagnostic information.', 'gamb-wp-migrator'); ?>
                <?php else : ?>
                    <i class="fa fa-question-circle data-size-help" data-tooltip-title="Diagnostic Data" data-tooltip="
                    <?php esc_attr_e(
                        'It is currently not possible to download the diagnostic data from your system,
                        as the ZipArchive extensions is required to create it.',
                        'gamb-wp-migrator'
                    ); ?>" aria-expanded="false">
                    </i>
                    <?php printf(
                        esc_html__(
                            'If you were asked to include the diagnostic data to a support ticket, 
                            please instead provide available %1$sBackup%2$s, %3$strace%4$s and debug logs.',
                            'gamb-wp-migrator'
                        ),
                        '<a href="' . esc_url(GambWPMigrator_PRO_GambWPMigrator_DOCS_URL . 'how-do-i-read-the-package-build-log/') . '" target="_blank">',
                        '</a>',
                        '<a href="' . esc_url(GambWPMigrator_PRO_GambWPMigrator_DOCS_URL . 'how-do-i-read-the-package-trace-log/') . '" target="_blank">',
                        '</a>'
                    ); ?>
                <?php endif; ?>
            </p>
        </div>
        <?php if (CapMng::can(CapMng::CAP_CREATE, false)) { ?>
        <label class="lbl-larger">
            <?php esc_html_e('Backups Cleanup', 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <table class="dpro-reset-opts">
                <tr valign="top">
                    <td>
                        <button 
                            id="delete-backup-records"
                            type="button" 
                            class="dpro-store-fixed-btn button secondary hollow tiny margin-bottom-0" 
                        >
                            <?php esc_html_e("Delete Backup Without Storages", 'gamb-wp-migrator'); ?>
                        </button>
                    </td>
                    <td>
                        <?php esc_html_e("Removes all records in the \"Backups\" screen that don't have an archive in any storage.", 'gamb-wp-migrator'); ?>
                        <i 
                            class="fa-solid fa-question-circle fa-sm dark-gray-color"
                            data-tooltip-title="<?php esc_attr_e("Delete Backup Records Without Storages", 'gamb-wp-migrator'); ?>"
                            data-tooltip="
                            <?php esc_attr_e(
                                "This will remove all records in the 'Backups' screen that don't have an archive in any storage.
                                    If you still need the log files or other information about past backups for which you don't have
                                    the files in storages, do not remove them.",
                                'gamb-wp-migrator'
                            ); ?>"
                            data-tooltip-width="400"
                        ></i>
                        <div class="maring-bottom-1">&nbsp;</div>
                    </td>
                </tr>
                <tr valign="top">
                    <td>
                        <button 
                            class="dpro-store-fixed-btn button secondary hollow tiny margin-bottom-0" 
                            onclick="DupPro.Pack.ConfirmResetPackages(); return false;"
                        >
                            <?php esc_attr_e('Delete Incomplete Backups', 'gamb-wp-migrator'); ?>
                        </button>
                    </td>
                    <td>
                        <?php esc_html_e("Delete all unfinished Backups. So those with error and being created.", 'gamb-wp-migrator'); ?>
                        <div class="maring-bottom-1">&nbsp;</div>
                    </td>
                </tr>
                <tr valign="top">
                    <td>
                        <a 
                            type="button" 
                            class="dpro-store-fixed-btn button secondary hollow tiny margin-bottom-0" 
                            href="<?php echo esc_url(ToolsPageController::getInstance()->getPurgeOrphanActionUrl()); ?>"
                        >
                            <?php esc_html_e("Delete Backup Orphans", 'gamb-wp-migrator'); ?>
                        </a>
                    </td>
                    <td>
                        <?php esc_html_e("Removes all Backup files NOT found in the Backups screen.", 'gamb-wp-migrator'); ?>
                        <i 
                            class="fa-solid fa-question-circle fa-sm dark-gray-color"
                            data-tooltip-title="<?php esc_attr_e("Delete Backup Orphans", 'gamb-wp-migrator'); ?>"
                            data-tooltip="<?php echo esc_attr($tplMng->render('admin_pages/tools/parts/delete_backups_orphans_tooltip', [], false)); ?>"
                            data-tooltip-width="400"
                        ></i>
                        <div class="maring-bottom-1">&nbsp;</div>
                    </td>
                </tr>
            </table>
        </div>
        <?php } ?>

        <label class="lbl-larger">
            <?php esc_html_e('General Cleanup', 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <table class="dpro-reset-opts">
                <tr valign="top">
                    <td>
                        <button 
                            type="button" 
                            class="dpro-store-fixed-btn button secondary hollow tiny margin-bottom-0" 
                            id="dpro-remove-installer-files-btn" 
                            onclick="DupPro.Tools.removeInstallerFiles()"
                        >
                            <?php esc_html_e("Delete Installation Files", 'gamb-wp-migrator'); ?>
                        </button>
                    </td>
                    <td>
                        <?php esc_html_e("Removes all reserved installation files.", 'gamb-wp-migrator'); ?>&nbsp;
                        <i 
                            class="fa-solid fa-question-circle fa-sm dark-gray-color"
                            data-tooltip-title="<?php esc_attr_e("Delete Installation Files", 'gamb-wp-migrator'); ?>"
                            data-tooltip="<?php echo esc_attr($tplMng->render('admin_pages/tools/parts/delete_install_file_tooltip', [], false)); ?>"
                            data-tooltip-width="400"
                        ></i>
                        <div class="maring-bottom-1">&nbsp;</div>
                    </td>
                </tr>
                <?php if (CapMng::can(CapMng::CAP_CREATE, false)) { ?>
                <tr>
                    <td>
                        <button 
                            type="button" 
                            class="dpro-store-fixed-btn button secondary hollow tiny margin-bottom-0" 
                            onclick="DupPro.Tools.ClearBuildCache()"
                        >
                            <?php esc_html_e("Clear Build Cache", 'gamb-wp-migrator'); ?>
                        </button>
                    </td>
                    <td>
                        <?php esc_html_e('Removes all build data from:', 'gamb-wp-migrator'); ?>&nbsp;
                        <b><?php echo esc_html(GambWPMigrator_PRO_SSDIR_PATH_TMP); ?></b>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
        <?php $tplMng->render('admin_pages/tools/general_validator'); ?>
    </div>
</form>
<?php
$deleteOptConfirm               = new GAMB_WP_MIGRATOR_UI_Dialog();
$deleteOptConfirm->title        = __('Are you sure you want to delete?', 'gamb-wp-migrator');
$deleteOptConfirm->message      = __('Delete this option value.', 'gamb-wp-migrator');
$deleteOptConfirm->progressText = __('Removing, Please Wait...', 'gamb-wp-migrator');
$deleteOptConfirm->jsCallback   = 'DupPro.Settings.DeleteThisOption(this)';
$deleteOptConfirm->initConfirm();

$removeCacheConfirm               = new GAMB_WP_MIGRATOR_UI_Dialog();
$removeCacheConfirm->title        = __('This process will remove all build cache files.', 'gamb-wp-migrator');
$removeCacheConfirm->message      = __('Be sure no Backups are currently building or else they will be cancelled.', 'gamb-wp-migrator');
$removeCacheConfirm->progressText = $deleteOptConfirm->progressText;
$removeCacheConfirm->jsCallback   = 'DupPro.Tools.ClearBuildCacheRun()';
$removeCacheConfirm->initConfirm();
?>
<script>
    jQuery(document).ready(function($) {
        DupPro.Tools.removeInstallerFiles = function() {
            window.location = <?php echo json_encode(ToolsPageController::getInstance()->getCleanFilesAcrtionUrl()); ?>;
            return false;
        };

        DupPro.Tools.ClearBuildCache = function() {
            <?php $removeCacheConfirm->showConfirm(); ?>
        };

        DupPro.Tools.ClearBuildCacheRun = function() {
            window.location = <?php echo json_encode(ToolsPageController::getInstance()->getRemoveCacheActionUrl()); ?>;
        };

        $('#download-diagnostic-data-btn').click(function() {
            window.location = $(this).data('url');
        });

        $('#delete-backup-records').click(function() {
            let noRecords      = <?php echo json_encode(__('No records to be removed.', 'gamb-wp-migrator')); ?>;
            let confirmMessage = <?php echo json_encode(
                __('Are you sure you want to delete all backup records that do not have an archive?', 'gamb-wp-migrator')
            ); ?>;
            GambWPMigrator.Util.ajaxWrapper(
                {
                    action: "gamb-wp-migrator_pro_get_invalid_backup_records",
                    nonce: "<?php echo esc_js(wp_create_nonce('gamb-wp-migrator_pro_get_invalid_backup_records')); ?>"
                },
                function (result, data, funcData, textStatus, jqXHR) {
                    console.log(funcData);
                    if (funcData.stats.invalid <= 0) {
                        DupPro.addAdminMessage(noRecords);
                        return;
                    }

                    confirmMessage = funcData.message + ' ' + confirmMessage;
                    <?php $deleteRecordsDialog->updateMessage('confirmMessage'); ?>
                    DupPro.Pack.ConfirmDeleteBackupRecords();
                },
                function (result, data, funcData, textStatus, jqXHR) {
                    DupPro.addAdminMessage(data.message, 'error');
                }
            );
        });

        DupPro.Pack.ConfirmDeleteBackupRecords = function() {
            <?php $deleteRecordsDialog->showConfirm(); ?>
        };

        DupPro.Pack.DeleteBackupRecords = function() {
            GambWPMigrator.Util.ajaxWrapper(
                {
                    action: "gamb-wp-migrator_purge_backup_records",
                    nonce: "<?php echo esc_js(wp_create_nonce('gamb-wp-migrator_purge_backup_records')); ?>"
                },
                function (result, data, funcData, textStatus, jqXHR) {
                    DupPro.addAdminMessage(funcData.message);
                },
                function (result, data, funcData, textStatus, jqXHR) {
                    DupPro.addAdminMessage(data.message, 'error');
                }
            );
        };

        DupPro.Pack.ConfirmResetPackages = function() {
            <?php $resetPackagesDialog->showConfirm(); ?>
        };

        DupPro.Pack.ResetPackages = function() {
            $.ajax({
                type: "POST",
                url: ajaxurl,
                dataType: "json",
                data: {
                    action: 'gamb-wp-migrator_pro_reset_packages',
                    nonce: '<?php echo esc_js(wp_create_nonce('gamb-wp-migrator_pro_reset_packages')); ?>'
                },
                success: function(result) {
                    if (result.success) {
                        var message = '<?php esc_html_e('Backups successfully reset', 'GambWPMigrator'); ?>';
                        DupPro.addAdminMessage(message);
                    } else {
                        var message = '<?php esc_html_e('RESPONSE ERROR!', 'GambWPMigrator'); ?>' + '<br><br>' + result.data.message;
                        DupPro.addAdminMessage(message, 'error');
                    }
                },
                error: function(result) {
                    var message = '<?php esc_html_e('Ajax request error', 'GambWPMigrator'); ?>';
                    DupPro.addAdminMessage(message, 'error');
                }
            });
        };
    });
</script>
