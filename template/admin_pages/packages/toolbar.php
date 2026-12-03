<?php

/**
 * gamb-wp-migrator Backup row in table Backups list
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

use GambWPMigrator\Controllers\ImportPageController;
use GambWPMigrator\Controllers\SettingsPageController;
use GambWPMigrator\Controllers\ToolsPageController;
use GambWPMigrator\Core\CapMng;
use GambWPMigrator\Package\Recovery\RecoveryPackage;
use GambWPMigrator\Views\ViewHelper;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */

$settingsUrl = esc_url($ctrlMng->getMenuLink($ctrlMng::SETTINGS_SUBMENU_SLUG, SettingsPageController::L2_SLUG_PACKAGE));
$templateUrl = esc_url($ctrlMng->getMenuLink($ctrlMng::TOOLS_SUBMENU_SLUG, ToolsPageController::L2_SLUG_TEMPLATE));
$recoveryUrl = esc_url($ctrlMng->getMenuLink($ctrlMng::TOOLS_SUBMENU_SLUG, ToolsPageController::L2_SLUG_RECOVERY));
?>
<div class="dup-toolbar">
    <label for="dup-pack-bulk-actions" class="screen-reader-text">Select bulk action</label>
    <select id="dup-pack-bulk-actions" class="small" >
        <option value="-1" selected="selected">
            <?php esc_html_e("Bulk Actions", 'gamb-wp-migrator') ?>
        </option>
        <?php if (CapMng::can(CapMng::CAP_CREATE, false)) { ?>
        <option value="delete" title="<?php esc_attr_e("Delete selected Backup(s)", 'gamb-wp-migrator') ?>">
            <?php esc_html_e("Delete", 'gamb-wp-migrator') ?>
        </option>
        <?php } ?>
    </select>
    <input 
        type="button"
        id="dup-pack-bulk-apply" 
        class="button hollow secondary small"
        value="<?php esc_attr_e("Apply", 'gamb-wp-migrator') ?>"
        onclick="DupPro.Pack.ConfirmDelete()" 
    >

    <span class="separator"></span>

    <?php if (CapMng::can(CapMng::CAP_SETTINGS, false)) { ?>
    <a href="<?php echo esc_url($settingsUrl); ?>"
        class="button hollow secondary small dpro-toolbar-settings"
        data-tooltip-title="<?php esc_attr_e("Backup Settings", 'gamb-wp-migrator'); ?>"
        data-tooltip="<?php esc_attr_e("Advanced settings for backups.", 'gamb-wp-migrator'); ?>"
    >
        <i class="fas fa-sliders-h fa-fw"></i>
    </a>
    <?php } ?>
    <?php if (CapMng::can(CapMng::CAP_CREATE, false)) { ?>
    <a href="<?php echo esc_url($templateUrl); ?>" 
        class="button hollow secondary small dpro-toolbar-templates"
        data-tooltip-title="<?php esc_attr_e("Templates", 'gamb-wp-migrator'); ?>"
        data-tooltip="<?php esc_attr_e("Create Backup Templates with Preset Configurations.", 'gamb-wp-migrator'); ?>"
    >
        <i class="far fa-clone fa-fw"></i>
    </a>
    <?php } ?>

    <?php if (CapMng::can(CapMng::CAP_IMPORT, false)) { ?>
    <a href="<?php echo esc_url(ImportPageController::getImportPageLink()); ?>" 
        id="btn-logs-dialog"
        class="button hollow secondary small dpro-toolbar-import" 
        data-tooltip-title="<?php esc_attr_e("Import", 'gamb-wp-migrator'); ?>"
        data-tooltip="<?php esc_attr_e("Import a backups from a file or link.", 'gamb-wp-migrator'); ?>"
    >
        <i class="fas fa-arrow-alt-circle-down fa-fw"></i>
    </a>
    <?php } ?>
    <?php if (CapMng::can(CapMng::CAP_BACKUP_RESTORE, false)) { ?>
    <span 
        class="dpro-toolbar-recovery-info 
        button hollow secondary small <?php echo (RecoveryPackage::getRecoverPackageId() === false ? 'dup-recovery-unset' : ''); ?>"
        data-tooltip-title="<?php esc_attr_e("Disaster Recovery", 'gamb-wp-migrator') ?>"
        data-tooltip="<?php esc_attr_e("Quickly restore this site to a specific point in time.", 'gamb-wp-migrator') ?>"
    >
        <?php ViewHelper::disasterIcon(); ?> 
    </span>
    <?php } ?>
</div>
