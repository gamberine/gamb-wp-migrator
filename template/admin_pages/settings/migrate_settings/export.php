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

$nonce = wp_create_nonce('gamb-wp-migrator_pro_export_settings');
?>
<form id="dup-tools-form-export" method="post">
    <input type="hidden"  name="action" value="dpro-export">
    <div class="dup-settings-wrapper margin-bottom-1" >
        <h3 class="title">
            <?php esc_html_e("Export gamb-wp-migrator Settings", 'gamb-wp-migrator') ?>
        </h3>
        <hr size="1" />
        <p class="width-xxlarge" >
            <?php
            esc_html_e(
                'Exports all schedules, storage locations, templates and settings from this gamb-wp-migrator Pro instance into a downloadable export file.
                The export file can then be used to import data settings from this instance of gamb-wp-migrator Pro into another plugin instance of gamb-wp-migrator Pro.',
                'gamb-wp-migrator'
            );
            ?>
        </p>
        <label class="lbl-larger">
            <?php esc_html_e("Export Settings File", 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <input 
                type="button" 
                class="button secondary small margin-0" 
                value="<?php esc_attr_e("Export Data", 'gamb-wp-migrator'); ?>"
                onclick="return DupPro.Tools.ExportDialog();"
            >
        </div>
    </div>
</form>

<div id="modal-window-export" style="display:none;">
    <p>
        <?php esc_html_e("This process will:", 'gamb-wp-migrator') ?><br/>
        <i class="far fa-check-circle"></i> 
        <?php esc_html_e("Export schedules, storage and templates to a file for import into another gamb-wp-migrator instance.", 'gamb-wp-migrator'); ?> <br/>
        <span class="alert-color">
            <i class="fas fa-exclamation-triangle fa-sm"></i>
            <?php esc_html_e("For security purposes, restrict access to this file and delete after use.", 'gamb-wp-migrator'); ?>
        </span>
    </p>
    <div class="float-right" >
        <input 
            type="button" 
            class="button secondary hollow small" 
            value="<?php esc_attr_e("Cancel", 'gamb-wp-migrator') ?>"
            onclick="tb_remove();" 
        >&nbsp;
        <input 
            type="button" 
            class="button primary small" 
            value="<?php esc_attr_e("Run Export", 'gamb-wp-migrator') ?>"
            onclick="DupPro.Tools.ExportProcess();setTimeout(function() { tb_remove(); }, 4000);" 
            title="<?php esc_attr_e("Generate and Download the Export File.", 'gamb-wp-migrator') ?>"
        >
    </div>
</div>
<script>
    DupPro.Tools.ExportProcess = function () 
    {
        var actionLocation = ajaxurl + '?action=gamb-wp-migrator_pro_export_settings' + '&nonce=' + '<?php echo esc_js($nonce); ?>';
        location.href = actionLocation;
    }

    DupPro.Tools.ExportDialog = function () 
    {
        var url = "#TB_inline?width=610&height=250&inlineId=modal-window-export";
        tb_show("<?php esc_html_e("Export GambWPMigrator Pro Data ?", 'gamb-wp-migrator') ?>", url);
        jQuery('#TB_window').addClass(<?php echo json_encode(GAMB_WP_MIGRATOR_UI_Dialog::TB_WINDOW_CLASS); ?>);
        return false;
    }
</script>
