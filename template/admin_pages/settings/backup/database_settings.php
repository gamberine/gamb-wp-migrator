<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Controllers\SettingsPageController;
use GambWPMigrator\Libs\Shell\Shell;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */

$global          = GAMB_WP_MIGRATOR_Global_Entity::getInstance();
$is_shellexec_on = Shell::test();
$mysqlDumpPath   = GAMB_WP_MIGRATOR_DB::getMySqlDumpPath();
$mysqlDumpFound  = (bool) $mysqlDumpPath;
?>

<h3 class="title">
    <?php esc_html_e("Database", 'gamb-wp-migrator') ?>
</h3>
<hr size="1" />

<label class="lbl-larger" >
    <?php esc_html_e("SQL Mode", 'gamb-wp-migrator'); ?>
</label>
<div class="margin-bottom-1" >
    <div class="margin-bottom-1" >
        <div class="engine-radio <?php echo ($is_shellexec_on) ? '' : 'engine-radio-disabled'; ?> inline-display">
            <input
                type="radio" 
                name="_package_dbmode" 
                value="mysql"
                id="package_mysqldump"
                class="margin-0"
                <?php checked($global->package_mysqldump); ?>  onclick="DupPro.UI.SetDBEngineMode();"
            >
            <label for="package_mysqldump"><?php esc_html_e("Mysqldump", 'gamb-wp-migrator'); ?> </label> &nbsp; &nbsp; &nbsp;
        </div>

        <div class="engine-radio inline-display">
            <input
                type="radio" 
                name="_package_dbmode"
                id="package_phpdump" 
                value="php"
                class="margin-0"
                <?php checked(!$global->package_mysqldump); ?>  onclick="DupPro.UI.SetDBEngineMode();"
            >
            <label for="package_phpdump"><?php esc_html_e("PHP Code", 'gamb-wp-migrator'); ?></label>
        </div>
    </div>

    <!-- SHELL EXEC  -->
    <div class="engine-sub-opts" id="dbengine-details-1" style="display:none">
        <!-- MYSQLDUMP IN-ACTIVE -->
        <?php if (!$is_shellexec_on) :
            ?>
            <div class="dup-feature-notfound">
                <?php
                esc_html_e(
                    'In order to use Mysqldump, one of the PHP functions has to be enabled: popen/pclose, exec or shell_exec.',
                    'gamb-wp-migrator'
                );
                echo ' ';
                esc_html_e('Please contact your host or server admin to enable one or more these functions.', 'gamb-wp-migrator');
                echo ' ';
                printf(
                    esc_html_x(
                        'For a list of approved providers that support these functions, %1$sclick here%2$s.',
                        '%1$s and %2$s are the opening and closing tags of a link.',
                        'gamb-wp-migrator'
                    ),
                    '<a href="' . esc_url(GambWPMigrator_PRO_GambWPMigrator_DOCS_URL . 'what-host-providers-are-recommended-for-gamb-wp-migrator/')
                    . '" target="_blank">',
                    '</a>'
                );
                echo ' ';
                esc_html_e('The "PHP Code" setting will be used until this issue is resolved by your hosting provider.', 'gamb-wp-migrator');
                ?>
                <p>
                    <?php
                    esc_html_e('Below is a list of possible functions to activate to solve the problem.', 'gamb-wp-migrator');
                    echo ' ';
                    esc_html_e('If the problem persists, look at the log for a more thorough analysis.', 'gamb-wp-migrator');
                    ?>
                </p>
                <br/>
                <b><?php esc_html_e('Disabled Functions:', 'gamb-wp-migrator'); ?></b>
                <code class="display-block margin-bottom-1">
                    <?php
                    foreach (['escapeshellarg', 'escapeshellcmd', 'extension_loaded', 'exec', 'popen', 'pclose', 'shell_exec'] as $func) {
                        if (Shell::hasDisabledFunctions($func)) {
                            echo esc_html($func);
                            echo '<br>';
                        }
                    }
                    ?>
                </code>
                <?php
                printf(
                    esc_html_x(
                        'FAQ: %1$sHow to enable disabled PHP functions.%2$s',
                        '%1$s and %2$s are the opening and closing tags of a link.',
                        'gamb-wp-migrator'
                    ),
                    '<a href="' . esc_url(GambWPMigrator_PRO_GambWPMigrator_DOCS_URL . 'how-to-resolve-dependency-checks') . '" target="_blank">',
                    '</a>'
                );
                ?>
            </div>
            <!-- MYSQLDUMP ACTIVE -->
            <?php
        else :
            $tipContent =  esc_attr__(
                'Add a custom path if the path to mysqldump is not properly detected.   
                For all paths use a forward slash as the path seperator.  
                On Linux systems use mysqldump for Windows systems use mysqldump.exe.
                If the path tried does not work please contact your hosting provider for details on the correct path.',
                'gamb-wp-migrator'
            );
            ?>
            <span><?php esc_html_e("Current Path:", 'gamb-wp-migrator'); ?></span>&nbsp;
            <?php
            SettingsPageController::getMySQLDumpMessage(
                $mysqlDumpFound,
                (!empty($mysqlDumpPath) ? $mysqlDumpPath : $global->package_mysqldump_path)
            ); ?><br><br>
            <span><?php esc_html_e("Custom Path:", 'gamb-wp-migrator'); ?></span>&nbsp;
            <input
                class="width-large inline-display"
                type="text"
                name="_package_mysqldump_path"
                id="_package_mysqldump_path"
                value="<?php echo esc_attr($global->package_mysqldump_path); ?>"
                placeholder="<?php esc_attr_e("/usr/bin/mypath/mysqldump", 'gamb-wp-migrator'); ?>"
            >&nbsp;
            <i class="fa-solid fa-question-circle fa-sm dark-gray-color"
                data-tooltip-title="<?php esc_attr_e("mysqldump", 'gamb-wp-migrator'); ?>"
                data-tooltip="<?php echo esc_attr($tipContent); ?>">
            </i><br>

            <label><?php esc_html_e("Switch Options:", 'gamb-wp-migrator'); ?></label>
            <div class="dup-group-option-wrapper">
                <?php
                    $mysqldumpOptions = $global->getMysqldumpOptions();
                foreach ($mysqldumpOptions as $key => $option) {
                    ?>
                    <div class="dup-group-option-item">
                        <input 
                            type="checkbox" 
                            name="<?php echo esc_attr($option->getInputName()); ?>"
                            id="<?php echo esc_attr($option->getInputName()); ?>"
                            class="margin-0"
                            <?php checked($option->getEnabled()); ?>
                        >
                        --<?php echo esc_html($option->getOptionName()); ?>
                    </div>
                <?php } ?>
            </div>
            <?php
        endif; ?>
    </div>

    <!-- PHP OPTION -->
    <div class="engine-sub-opts" id="dbengine-details-2" style="display:none; line-height: 35px; margin-top:-5px">
        <span><?php esc_html_e("Process Mode", 'gamb-wp-migrator'); ?></span>&nbsp;
        <select name="_phpdump_mode" class="width-medium inline-display margin-0" >
            <option
                <?php selected($global->package_phpdump_mode, GAMB_WP_MIGRATOR_DB::PHPDUMP_MODE_MULTI); ?>
                value="<?php echo (int) GAMB_WP_MIGRATOR_DB::PHPDUMP_MODE_MULTI; ?>"
            >
                <?php esc_html_e("Multi-Threaded", 'gamb-wp-migrator'); ?>
            </option>
            <option
                <?php selected($global->package_phpdump_mode, GAMB_WP_MIGRATOR_DB::PHPDUMP_MODE_SINGLE); ?>
                value="<?php echo (int) GAMB_WP_MIGRATOR_DB::PHPDUMP_MODE_SINGLE; ?>"
            >
                <?php esc_html_e("Single-Threaded", 'gamb-wp-migrator'); ?>
            </option>
        </select>&nbsp;
        <i style="margin-right:7px;" class="fa-solid fa-question-circle fa-sm dark-gray-color"
            data-tooltip-title="<?php esc_attr_e("PHP Code Mode", 'gamb-wp-migrator'); ?>"
            data-tooltip="<?php
            esc_attr_e(
                'Single-Threaded mode attempts to create the entire database script in one request. 
                Multi-Threaded mode allows the database script to be chunked over multiple requests.
                Multi-Threaded mode is typically slower but much more reliable especially for larger databases.',
                'gamb-wp-migrator'
            );
            ?>"></i>
    </div>
</div>

<label class="lbl-larger" for="_package_mysqldump_qrylimit" >
    <?php esc_html_e("Query Size", 'gamb-wp-migrator'); ?>
</label>
<div class="margin-bottom-1" >
    <select name="_package_mysqldump_qrylimit" id="_package_mysqldump_qrylimit" class="width-small inline-display margin-0" >
        <?php
        foreach (GAMB_WP_MIGRATOR_Constants::getMysqlDumpChunkSizes() as $value => $label) {
            echo '<option ' . selected($global->package_mysqldump_qrylimit, $value, false) . ' value="' . (int) $value . '">'
            . esc_html($label) . '</option>';
        }
        ?>
    </select>&nbsp;
    <?php $tipContent = __(
        'A higher limit size will speed up the database build time, however it will use more memory.
        If your host has memory caps start off low.',
        'gamb-wp-migrator'
    ); ?>
    <i style="margin-right:7px" class="fa-solid fa-question-circle fa-sm dark-gray-color"
        data-tooltip-title="<?php esc_attr_e("MYSQL Query Limit Size", 'gamb-wp-migrator'); ?>"
        data-tooltip="<?php echo esc_attr($tipContent); ?>">
    </i>
</div>