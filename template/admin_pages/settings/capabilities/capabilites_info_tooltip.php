<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Core\CapMng;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */

$info = $tplData['info'];
?>
<p>
    <?php echo esc_html($info['desc']); ?>
</p>
<?php if (strlen($info['parent']) > 0) { ?>
    <br>
    <?php esc_html_e('Parent', 'gamb-wp-migrator'); ?>: <b><?php echo esc_html($tplData['pLabel']); ?></b>
<?php } ?>