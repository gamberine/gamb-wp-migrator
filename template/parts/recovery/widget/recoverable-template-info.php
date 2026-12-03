<?php

/**
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

defined('ABSPATH') || defined('DUPXABSPATH') || exit;

use GambWPMigrator\Package\Recovery\RecoveryStatus;
use GambWPMigrator\Views\ViewHelper;

/**
 * Variables
 *
 * @var array<string, mixed> $tplData
 * @var GAMB_WP_MIGRATOR_Package_Template_Entity $template
 * @var GAMB_WP_MIGRATOR_Schedule_Entity|null $schedule
 * @var bool $isList
 */

$isList   = $tplData['isList'] ?? false;
$template = $tplData['template'] ?? null;
$schedule = $tplData['schedule'] ?? null;

if (isset($schedule)) {
    $recoveryStatus = new RecoveryStatus($schedule);
} else {
    $recoveryStatus = new RecoveryStatus($template);
}

$isRecoveable          = $recoveryStatus->isRecoveable();
$templareRecoveryAlter = new GAMB_WP_MIGRATOR_UI_Dialog();

if (!$isRecoveable) {
    $templareRecoveryAlter->title        = (
        isset($schedule) ?
            __('Schedule: Recovery Point', 'gamb-wp-migrator') :
            __('Template: Recovery Point', 'gamb-wp-migrator')
        );
    $templareRecoveryAlter->width        = 600;
    $templareRecoveryAlter->height       = 600;
    $templareRecoveryAlter->showButtons  = false;
    $templareRecoveryAlter->templatePath = 'parts/recovery/widget/template-filters-info';
    $templareRecoveryAlter->templateArgs = ['recoveryStatus' => $recoveryStatus];
    $templareRecoveryAlter->initAlert();
    ?>
    <script>
        jQuery(document).ready(function ($) {
            $('#dup-template-recoveable-info-<?php echo (int) $templareRecoveryAlter->getUniqueIdCounter(); ?>').click(function () {
    <?php $templareRecoveryAlter->showAlert(); ?>
            });
        });
    </script>
    <?php
}
?>
<span class="dup-template-recoveable-info-wrapper" >
    <?php
    if ($isRecoveable) {
        ?>
            <?php esc_html_e('Available', 'gamb-wp-migrator'); ?>
            <sup><?php ViewHelper::disasterIcon(); ?></sup>
        <?php
    } else {
        ?>
        <a href="javascript:void(0)"
            id="dup-template-recoveable-info-<?php echo (int) $templareRecoveryAlter->getUniqueIdCounter(); ?>" 
            class="dup-template-recoveable-info"><u><?php esc_html_e('Disabled', 'gamb-wp-migrator'); ?></u></a>
        <?php
    }

    if (!$isList) {
        ?>
        &nbsp;
        <i class="fa-solid fa-question-circle fa-sm dark-gray-color"
            data-tooltip-title="<?php esc_attr_e("Recovery Status", 'gamb-wp-migrator'); ?>"
            data-tooltip="<?php
            if (!isset($schedule)) {
                esc_html_e(
                    "The Recovery Status can be either 'Available' or 'Disabled'. 
                    An 'Available' status allows the templates archive to be restored through the recovery point wizard. 
                    A 'Disabled' status means the archive can still be used but just not ran as a rapid recovery point.",
                    'gamb-wp-migrator'
                );
            } else {
                esc_html_e(
                    "The Recovery Status can be either 'Available' or 'Disabled'. 
                    An 'Available' status allows the schedules archive to be restored through the recovery point wizard. 
                    A 'Disabled' status means the archive can still be used but just not ran as a rapid recovery point.",
                    'gamb-wp-migrator'
                );
            }
            ?>"
        ></i>
    <?php } ?>
</span>
