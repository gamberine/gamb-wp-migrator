<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Addons\ProBase\License\License;
use GambWPMigrator\Addons\ProBase\LicensingController;
use GambWPMigrator\Core\Controllers\ControllersManager;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */

$global = GAMB_WP_MIGRATOR_Global_Entity::getInstance();
?>
<div class="dup-accordion-wrapper display-separators close" >
    <div class="accordion-header" >
        <h3 class="title">
            <?php esc_html_e("License Key Visibility", 'gamb-wp-migrator') ?>
        </h3>
    </div>
    <div class="accordion-content">
        <p>
            <?php
            esc_html_e(
                "This is an optional setting that prevents the 'License Key' from being copied. 
                Select the desired visibility mode, enter a password and hit the 'Change Visibility' button.",
                'gamb-wp-migrator'
            );
            ?>
        </p>

        <form
            id="dup-license-visibility-form"
            action="<?php echo esc_url(ControllersManager::getCurrentLink()); ?>"
            method="post"
            data-parsley-validate
        >
            <?php $tplData['actions'][LicensingController::ACTION_CHANGE_VISIBILITY]->getActionNonceFileds(); ?>

            <label class="lbl-larger" >
                <?php esc_html_e("Visibility", 'gamb-wp-migrator'); ?>
            </label>
            <div class="margin-bottom-1" >
                <label class="inline-display margin-right-1">
                    <input
                        type="radio"
                        name="license_key_visible"
                        value="<?php echo (int) License::VISIBILITY_ALL;?>"
                        class="margin-0"
                        onclick="DupPro.Licensing.VisibilityTemporary(<?php echo (int) License::VISIBILITY_ALL;?>);"
                        <?php checked($global->license_key_visible, License::VISIBILITY_ALL); ?>
                    >
                    <?php esc_html_e("License Visible", 'gamb-wp-migrator'); ?>
                </label>
                <label class="inline-display margin-right-1">
                    <input
                        type="radio"
                        name="license_key_visible"
                        value="<?php echo (int) License::VISIBILITY_INFO;?>"
                        class="margin-0"
                        onclick="DupPro.Licensing.VisibilityTemporary(<?php echo (int) License::VISIBILITY_INFO;?>);"
                        <?php checked($global->license_key_visible, License::VISIBILITY_INFO); ?>
                    >
                    <?php esc_html_e("Info Only", 'gamb-wp-migrator'); ?>
                </label>
                <label class="inline-display">
                    <input
                        type="radio"
                        name="license_key_visible"
                        value="<?php echo (int) License::VISIBILITY_NONE;?>"
                        class="margin-0"
                        onclick="DupPro.Licensing.VisibilityTemporary(<?php echo (int) License::VISIBILITY_NONE;?>);"
                        <?php checked($global->license_key_visible, License::VISIBILITY_NONE); ?>
                    >
                    <?php esc_html_e("License Invisible", 'gamb-wp-migrator'); ?>
                </label>
            </div>

            <label class="lbl-larger" >
                <?php esc_html_e("Password", 'gamb-wp-migrator'); ?>
            </label>
            <div class="margin-bottom-1" >
                <input 
                    type="password" 
                    class="dup-wide-input" 
                    name="_key_password" 
                    id="_key_password" size="50" 
                >
            </div>
            <?php if ($global->license_key_visible == License::VISIBILITY_ALL) { ?>
                <label class="lbl-larger" >
                    <?php esc_html_e("Retype Password", 'gamb-wp-migrator'); ?>
                </label>
                <div class="margin-bottom-1" >
                    <input
                        type="password"
                        class="dup-wide-input"
                        name="_key_password_confirmation"
                        id="_key_password_confirmation"
                        data-parsley-equalto="#_key_password"
                        size="50"
                    >
                </div>
            <?php } ?>

            <label class="lbl-larger" >
                &nbsp;
            </label>
            <div class="margin-bottom-1" >
                <button
                    class="button secondary hollow small margin-0"
                    id="show_hide"
                    onclick="DupPro.Licensing.ChangeKeyVisibility(); return false;"
                >
                    <?php  esc_html_e('Change Visibility', 'gamb-wp-migrator'); ?>
                </button>
            </div>
        </form>
    </div>
</div>
