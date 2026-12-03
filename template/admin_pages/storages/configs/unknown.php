<?php

/**
 * gamb-wp-migrator messages sections
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

use GambWPMigrator\Models\Storages\UnknownStorage;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \gamb-wp-migrator\Core\Views\TplMng  $tplMng
 * @var array<string, mixed> $tplData
 * @var UnknownStorage $storage
 */
$storage = $tplData["storage"];

$tplMng->render('admin_pages/storages/parts/provider_head');
?>
<tr valign="top">
    <th scope="row">
        <label>
            <?php esc_html_e("Unknown Storage Type", 'gamb-wp-migrator'); ?>
        </label>
    </th>
    <td>
    </td>
</tr>
<?php $tplMng->render('admin_pages/storages/parts/provider_foot');

