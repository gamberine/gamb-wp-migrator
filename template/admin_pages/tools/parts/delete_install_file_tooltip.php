<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Core\MigrationMng;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */

?>
<p>
    <?php
    esc_html_e(
        "Clicking on the 'Remove Installation Files' button will remove the following installation files. 
        These files are typically from a previous gamb-wp-migrator install.
        If you are unsure of the source, please validate the files.  
        These files should never be left on production systems for security reasons.  
        Below is a list of all the installation files used by gamb-wp-migrator.
        Please be sure these are removed from your server.",
        'gamb-wp-migrator'
    );
    ?>
<p>
<ul>
    <?php
    foreach (MigrationMng::getGenericInstallerFiles() as $instFileName) {
        ?>
        <li>
            <?php echo esc_html($instFileName); ?>
        </li>
        <?php
    }
    ?>
</ul>