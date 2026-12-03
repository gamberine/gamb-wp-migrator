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

if (!isset($tplData['purgeOrphansSuccess'])) {
    return;
}

$messageClasses = [
    'notice',
    'dpro-admin-notice',
    'is-dismissible',
    'dpro-diagnostic-action-purge-orphans',
    ($tplData['purgeOrphansSuccess'] ? 'notice-success' : 'notice-error'),
];
?>
<div id="message" class="<?php echo esc_attr(implode(' ', $messageClasses)); ?>">
    <p>
        <?php esc_html_e('Cleaned up orphaned Backup files!', 'gamb-wp-migrator'); ?>
    </p>
    <?php
    foreach ($tplData['purgeOrphansFiles'] as $path => $deleted) {
        if ($deleted) {
            ?>
            <div class='success'>
                <i class='fa fa-check'></i> <?php echo esc_html($path); ?>
            </div>
        <?php } else { ?>
            <div class='failed'>
                <i class='fa fa-exclamation-triangle'></i> <?php echo esc_html($path); ?>
            </div>
            <?php
        }
    }
    ?>
    <p>
        <i>
            <?php esc_html_e('If any orphaned files didn\'t get removed then delete them manually', 'gamb-wp-migrator') ?>.
        </i>
    </p>
</div>
