<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Core\CapMng;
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

if (!CapMng::can(CapMng::CAP_BACKUP_RESTORE, false)) {
    return;
}

$isRunning  = GAMB_WP_MIGRATOR_Package::isPackageRunning();
$canEnabled = ($package->haveRemoteStorage() || $package->haveLocalStorage());
?>
<button 
    type="button" 
    class="full-cell-button dup-restore-backup link-style <?php echo ($canEnabled ? 'can-enabled' : ''); ?>"
    data-package-id="<?php echo (int) $package->ID; ?>"
    data-needs-download="<?php echo $package->haveLocalStorage() ? "false" : "true"; ?>"
    aria-label="<?php esc_attr_e("Restore backup", 'gamb-wp-migrator') ?>"
    title="<?php esc_attr_e("Restore backup.", 'gamb-wp-migrator') ?>"
    <?php disabled(!$canEnabled || $isRunning); ?>
>
    <?php ViewHelper::restoreIcon(); ?> <?php esc_html_e("Restore", 'gamb-wp-migrator'); ?>
</button>
