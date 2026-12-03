<?php

/**
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

defined("ABSPATH") or die("");

use GambWPMigrator\Addons\DropboxAddon\Models\DropboxStorage;
use GambWPMigrator\Core\Views\TplMng;

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 * @var GAMB_WP_MIGRATOR_Package $package
 */
$package = $tplData['package'];
$global  = GAMB_WP_MIGRATOR_Global_Entity::getInstance();

global $wp_version;
?>
<!-- ================================================================
SETUP
================================================================ -->
<div class="details-title">
    <i class="fas fa-tasks fa-sm fa-fw"></i> <?php esc_html_e("Setup", 'gamb-wp-migrator'); ?>
    <div class="dup-more-details">
        <a href="site-health.php" target="_blank" title="<?php esc_attr_e('Site Health', 'gamb-wp-migrator'); ?>">
            <i class="fas fa-file-medical-alt"></i>
        </a>
    </div>
</div>

<!-- ======================
SYSTEM SETTINGS -->
<?php TplMng::getInstance()->render(
    'admin_pages/packages/scan/items/setup/system',
    ['hasDropbox' => $package->contains_storage_type(DropboxStorage::getSType())]
); ?>
<!-- ======================
WP SETTINGS -->
<?php TplMng::getInstance()->render(
    'admin_pages/packages/scan/items/setup/wordpress',
    ['wpVersion' => $wp_version]
); ?>

<!-- ======================
Restore only Backup -->
<?php TplMng::getInstance()->render('admin_pages/packages/scan/items/setup/restore'); ?>
