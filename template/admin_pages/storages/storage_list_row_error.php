<?php

/**
 * @package gamb-wp-migrator
 */

defined("ABSPATH") or die("");

use GambWPMigrator\Core\Views\TplMng;
use GambWPMigrator\Models\Storages\AbstractStorageEntity;

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 * @var GAMB_WP_MIGRATOR_Schedule_Entity $schedule
 */


?>
<tr>
    <td colspan="3">
        <div class="maroon">
            <?php esc_html_e('Error reading storages', 'gamb-wp-migrator'); ?>
        </div>
    </td>
</tr>