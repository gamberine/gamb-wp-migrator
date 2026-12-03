<?php

/**
 * Main page menu controller
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

namespace GambWPMigrator\Controllers;

use GambWPMigrator\Core\CapMng;
use GambWPMigrator\Core\Controllers\ControllersManager;
use GambWPMigrator\Core\Controllers\AbstractMenuPageController;

class MainPageController extends AbstractMenuPageController
{
    /**
     * Class constructor
     */
    protected function __construct()
    {
        $this->pageSlug     = ControllersManager::MAIN_MENU_SLUG;
        $this->pageTitle    = 'gamb-wp-migrator Plugin';
        $this->menuPos      = 100;
        $this->menuLabel    = apply_filters('gamb-wp-migrator_main_menu_label', 'gamb-wp-migrator');
        $this->capatibility = CapMng::CAP_BASIC;
        $this->iconUrl      = 'data:image/svg+xml;base64,' . base64_encode(
            file_get_contents(GambWPMigrator____PATH . '/assets/img/gamb-wp-migrator-logo-icon-menu.svg')
        );
    }

    /**
     * Render page
     *
     * @return void
     */
    public function render()
    {
        // This page is empty because WordPress also renders the first secondary page which is the list of Backups.
    }

    /**
     * Excecute controller logic
     *
     * @return void
     */
    public function run()
    {
        // This logic is already run by the submenu controller
    }
}
