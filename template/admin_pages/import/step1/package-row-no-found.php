<?php

/**
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \gamb-wp-migrator\Core\Views\TplMng  $tplMng
 * @var array<string, mixed> $tplData
 */

?>
<tr class="dup-pro-import-no-package-found">
    <td colspan="4" >
        <div class="dup-pro-import-no-package-found-msg">
           <b><?php esc_html_e("No archive files found!", 'gamb-wp-migrator'); ?></b><br/><br/>
           <?php esc_html_e("Please upload a gamb-wp-migrator archive.zip/daf in the area above.", 'gamb-wp-migrator'); ?><br/>
           <?php esc_html_e("This will start the import process to overwrite the current site.", 'gamb-wp-migrator'); ?>
           <br/><br/>
               <a href="<?php echo esc_url(GambWPMigrator_PRO_GambWPMigrator_DOCS_URL . 'import-install'); ?>" target="_blank">
               <?php esc_html_e('How does this work?', 'gamb-wp-migrator'); ?>
           </a>
        </div>
    </td>
</tr>
