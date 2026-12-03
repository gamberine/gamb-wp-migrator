<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Controllers\PackagesPageController;
use GambWPMigrator\Core\CapMng;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 * @var gamb-wp-migrator\Package\Recovery\RecoveryPackage $recoverPackage
 */
$recoverPackage = $tplData['recoverPackage'];
$packagesURL    = PackagesPageController::getInstance()->getPageUrl();
?>
<div class="dup-pro-recovery-point-selector">
    <?php if (empty($tplData['recoverablePackages'])) { ?>
        <div class="dup-pro-notice-details">
            <div class="margin-bottom-1" >
                <b><?php _e('Would you like to create a Recovery Point before running this import?', 'gamb-wp-migrator'); ?></b>
            </div>
            <b><?php _e('How to create:', 'gamb-wp-migrator'); ?></b>
            <ol class="dup-pro-simple-style-list" >
                <li>
                    <?php
                        printf(
                            esc_html_x(
                                'Open the %1$sBackups screen%2$s and create a valid recovery Backup.',
                                '1 and 2 are opening and closing anchor or link tags',
                                'gamb-wp-migrator'
                            ),
                            '<a href="' . esc_url($packagesURL) . '" target="_blank">',
                            '</a><i class="fas fa-external-link-alt fa-small" ></i>'
                        );
                    ?>
                </li>
                <li>
                    <?php _e('On the Backups screen click the Backup\'s Hamburger menu and select "Set Recovery Point".', 'gamb-wp-migrator'); ?>
                </li>
                <li>
                    <?php
                    printf(
                        esc_html_x(
                            '%1$sRefresh%2$s this page to show and choose the recovery point.',
                            '1 and 2 are opening and closing span tags',
                            'gamb-wp-migrator'
                        ),
                        '<span class="dup-pro-recovery-windget-refresh link-style">',
                        '</span>'
                    );
                    ?>
                </li>
            </ol>
        </div>
    <?php } else {
        $tooltipContent = __(
            'A Recovery Point allows one to quickly restore the site to a prior state. 
            To use this, mark a Backup as the Recovery Point, then copy and save off the associated URL. 
            Then, if a problem occurs, browse to the URL to launch a streamlined installer to quickly restore the site.',
            'gamb-wp-migrator'
        );
        ?>
        <div class="dup-pro-recovery-point-selector-area-wrapper" >
            <?php if (CapMng::can(CapMng::CAP_CREATE, false)) { ?>
                <span class="dup-pro-opening-packages-windows" >
                    <a href="<?php echo esc_url($packagesURL); ?>" >[<?php _e('Create New', 'gamb-wp-migrator'); ?>]</a>
                </span> 
            <?php } ?>
            <label>
                <i class="fa-solid fa-question-circle fa-sm dark-gray-color"
                    data-tooltip-title="<?php esc_attr_e("Choose Recovery Point Archive", 'gamb-wp-migrator'); ?>"
                    data-tooltip="<?php echo esc_attr($tooltipContent); ?>">
                </i>
                <b><?php _e('Step 1 ', 'gamb-wp-migrator'); ?>:</b> <i><?php _e('Choose Recovery Point Archive', 'gamb-wp-migrator'); ?></i>
            </label>
            <div class="dup-pro-recovery-point-selector-area">
                <select class="recovery-select" name="recovery_package" >
                    <option value=""> -- <?php _e('Not selected', 'gamb-wp-migrator'); ?> -- </option>
                    <?php
                    $currentDay = null;
                    foreach ($tplData['recoverablePackages'] as $package) {
                        $packageDay = date("Y/m/d", strtotime($package['created']));
                        if ($packageDay != $currentDay) {
                            if (!is_null($currentDay)) {
                                ?>
                                </optgroup>
                            <?php } ?>
                            <optgroup label="<?php echo esc_attr($packageDay); ?>">
                                <?php
                                $currentDay = $packageDay;
                        }
                        ?>
                            <option value="<?php echo $package['id']; ?>" <?php selected($tplData['recoverPackageId'], $package['id']) ?>>
                                <?php echo '[' . $package['created'] . '] ' . $package['name']; ?>
                            </option>
                    <?php } ?>
                    </optgroup>
                </select>             
                <button type="button" class="button secondary hollow small recovery-reset" ><?php echo _e('Reset', 'gamb-wp-migrator'); ?></button>
                <button type="button" class="button primary small recovery-set" ><?php echo _e('Set', 'gamb-wp-migrator'); ?></button>
            </div>
        </div>
    <?php } ?>
</div>
