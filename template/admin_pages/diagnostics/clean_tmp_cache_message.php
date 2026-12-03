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

if (!isset($tplData['tmpCleanUpSuccess'])) {
    return;
}

$messageClasses = [
    'notice',
    'dpro-admin-notice',
    'is-dismissible',
    'dpro-diagnostic-action-tmp-cache',
    'notice-success',
];

?>
<div id="message" class="<?php echo esc_attr(implode(' ', $messageClasses)); ?>">
    <p>
        <?php esc_html_e('Build cache removed.', 'gamb-wp-migrator'); ?>
    </p>
</div>
