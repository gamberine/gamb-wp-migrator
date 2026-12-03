<?php

/**
 * @package gamb-wp-migrator
 */

defined("ABSPATH") or die("");
use GambWPMigrator\Models\BrandEntity;

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 * @var gamb-wp-migrator\Models\BrandEntity $brand
 */
$brand = $tplData['brand'];

?>
<label class="lbl-larger" >
    <?php esc_html_e("Name", 'gamb-wp-migrator'); ?>
</label>
<div class="margin-bottom-1" >
    <?php echo esc_html($brand->name); ?>
</div>

<label class="lbl-larger" >
    <?php esc_html_e("Notes", 'gamb-wp-migrator'); ?>
</label>
<div class="margin-bottom-1" >
    <?php echo esc_html($brand->notes); ?>
</div>

<label class="lbl-larger" >
    <?php esc_html_e("Logo", 'gamb-wp-migrator'); ?>
</label>
<div class="margin-bottom-1" >
    <div class="width-xlarge" >
        <div class="style-guide-link float-right">
            <a href="javascript:void(0)" class="button secondary hollow small" onclick="DupPro.Brand.ShowStyleGuide();">
                <?php esc_html_e("Style Guide", 'gamb-wp-migrator'); ?>
            </a>
        </div>
        <textarea id="brand-default-logo" readonly="true"><?php echo esc_html($brand->logo); ?></textarea>
    </div>
</div>

<label class="lbl-larger" >
    <?php esc_html_e("Activation", 'gamb-wp-migrator'); ?>
</label>
<div class="margin-bottom-1 width-xlarge" >
    <?php esc_html_e(
        "This brand can be activated by using the installer brand drop-down during the Backup creation process. 
        It can also be set via a template.",
        'gamb-wp-migrator'
    ); ?>
</div>

<i><?php esc_html_e("The default brand cannot be changed", 'gamb-wp-migrator'); ?></i>
