<?php

/**
 * @package gamb-wp-migrator
 */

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
        <h3 class="title" id="advanced-section-header">
            <?php esc_html_e('Advanced', 'gamb-wp-migrator') ?>
        </h3>
    </div>
        <div class="accordion-content">

        <label class="lbl-larger">
            <?php esc_html_e('Settings', 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1">
            <button 
                id="dup-pro-reset-all" 
                class="button secondary hollow small margin-0" 
                onclick="DupPro.Pack.ConfirmResetAll(); return false"
            >
                <i class="fas fa-redo fa-sm"></i> <?php esc_html_e('Reset All Settings', 'gamb-wp-migrator'); ?>
            </button>
            <p class="description">
                <?php
                    esc_html_e("Reset all settings to their defaults.", 'gamb-wp-migrator');
                    $tContent = __(
                        'Resets standard settings to defaults. Does not affect capabilities, license key, storage or schedules.',
                        'gamb-wp-migrator'
                    );
                    ?>
                <i 
                    class="fa-solid fa-question-circle fa-sm dark-gray-color" 
                    data-tooltip-title="<?php esc_attr_e("Reset Settings", 'gamb-wp-migrator'); ?>"
                    data-tooltip="<?php echo esc_attr($tContent); ?>"
                >
                </i>
            </p>
        </div>

        <label class="lbl-larger">
            <?php esc_html_e("Foreign JavaScript", 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1">
            <input
                type="checkbox"
                name="_unhook_third_party_js"
                id="_unhook_third_party_js"
                value="1"
                class="margin-0"
                <?php checked($global->unhook_third_party_js); ?>
            >
            <label for="_unhook_third_party_js"><?php esc_html_e("Disable", 'gamb-wp-migrator'); ?></label> <br />
            <p class="description">
                <?php
                esc_html_e("Check this option if JavaScript from the theme or other plugins conflicts with gamb-wp-migrator Pro pages.", 'gamb-wp-migrator');
                ?>
                <br>
                <?php
                esc_html_e("Do not modify this setting unless you know the expected result or have talked to support.", 'gamb-wp-migrator');
                ?>
            </p>  
        </div>

        <label class="lbl-larger">
            <?php esc_html_e("Foreign CSS", 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1">
            <input
                type="checkbox"
                name="_unhook_third_party_css"
                id="unhook_third_party_css"
                value="1"
                class="margin-0"
                <?php checked($global->unhook_third_party_css); ?>
            >
            <label for="unhook_third_party_css"><?php esc_html_e("Disable", 'gamb-wp-migrator'); ?></label> <br />
            <p class="description">
                <?php
                esc_html_e("Check this option if CSS from the theme or other plugins conflicts with gamb-wp-migrator Pro pages.", 'gamb-wp-migrator');
                ?>
                <br>
                <?php
                esc_html_e("Do not modify this setting unless you know the expected result or have talked to support.", 'gamb-wp-migrator');
                ?>
            </p>
        </div>
    </div>
</div>
