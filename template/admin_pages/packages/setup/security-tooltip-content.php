<?php

/**
 * @package gamb-wp-migrator
 */

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \gamb-wp-migrator\Core\Views\TplMng  $tplMng
 * @var array<string, mixed> $tplData
 */

echo esc_html(
    __('When enabled the archive file will be encrypted with a password that is required to open.', 'gamb-wp-migrator') . ' ' .
    __('The installer will also prompt for the password at install time.', 'gamb-wp-migrator') . ' ' .
    __('Encryption is a general deterrent and should not be substituted for properly keeping your files secure.', 'gamb-wp-migrator') . ' ' .
    __('Be sure to remove all installer files when the install process is completed.', 'gamb-wp-migrator')
);
?>
<ul>
    <li>
        <b>
            <?php esc_html_e('None:', 'gamb-wp-migrator'); ?>
        </b>
        <?php esc_html_e(
            "No protection system activated!  The installer or archive files can be accessed by any resource that knows the full URL to either file.",
            'gamb-wp-migrator'
        ); ?>
    </li>
    <li>
        <b>
            <?php esc_html_e('Installer password:', 'gamb-wp-migrator'); ?>
        </b>
        <?php esc_html_e(
            'The archive is NOT encrypted. When the installer starts, it will prompt for a password to prevent anyone from running the installer.',
            'gamb-wp-migrator'
        ); ?>       
    </li>
    <li>
    <b>
        <?php esc_html_e('Archive encryption:', 'gamb-wp-migrator'); ?>
        </b>
        <?php
        esc_html_e(
            'The archive IS encrypted with a password, and the installer will ask for a password when started.',
            'gamb-wp-migrator'
        );
        esc_html_e(
            'This option is the recommended maximum level of security.',
            'gamb-wp-migrator'
        );
        ?>  
    </li>
</ul>
