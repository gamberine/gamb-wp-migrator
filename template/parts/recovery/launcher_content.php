<?php

/**
 * gamb-wp-migrator Backup row in table Backups list
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

use GambWPMigrator\Package\Recovery\RecoveryPackage;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \gamb-wp-migrator\Core\Views\TplMng  $tplMng
 * @var array<string, mixed> $tplData
 * @var RecoveryPackage $recoverPackage
 */

$recoverPackage = $tplData['recoverPackage'];
?><!DOCTYPE html>
<html lang="en-US" >
    <head>
        <title><?php esc_html_e('Recovery Backup Launcher', 'gamb-wp-migrator'); ?></title>
    </head>
    <body>
        <h2><?php printf(esc_html__('Recovery Backup Launcher created on %s', 'gamb-wp-migrator'), esc_html($recoverPackage->getCreated())); ?></h2>
        <p>
            <?php
            printf(
                esc_html_x(
                    'If the installer does not start automatically, you can click on this %1$slink and start it manually%2$s.',
                    '%1$s and %2$s represent the opening and closing link tags (<a> and </a>)',
                    'gamb-wp-migrator'
                ),
                '<a href="' . esc_url($recoverPackage->getInstallLink()) . '">',
                '</a>'
            );
            ?>
        </p>
        <script>
            window.location.href = <?php echo json_encode($recoverPackage->getInstallLink()); ?>;
        </script>
    </body>
</html>