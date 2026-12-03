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
?>
<div class="dup-pro-recovery-message" >
    <p class="recovery-set-message-error">
        <i class="fa fa-exclamation-triangle"></i>&nbsp;<b><?php _e('Recovery Backup Issue Detected!', 'gamb-wp-migrator'); ?></b>
    <p>
    <p class="recovery-error-message">
        <!-- here is set the message received from the server -->
    </p>
    <p>
        <?php
        printf(
            _x(
                'For more information see %1$s[the documentation]%2$s',
                '%1$s and %2$s represents the opening and closing HTML tags for an anchor or link',
                'gamb-wp-migrator'
            ),
            '<a href="' . GambWPMigrator_PRO_GambWPMigrator_DOCS_URL . 'how-to-handle-recovery-install-setup-launch-issues" target="_blank">',
            '</a>'
        );
        ?>
    </p>
</div>
