<?php

/**
 * Singlethon class that manages rest endpoints
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

namespace GambWPMigrator\Core\REST;

final class RESTManager
{
    /**
     *
     * @var ?self
     */
    private static $instance;

    /**
     *
     * @return self
     */
    public static function getInstance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Class constructor
     */
    protected function __construct()
    {
        add_action('rest_api_init', [$this, 'register']);
    }

    /**
     * get rest points list
     *
     * @return AbstractRESTPoint[]
     */
    private function getRestPoints()
    {
        $basicRestPoints   = [];
        $basicRestPoints[] = new \GambWPMigrator\RESTPoints\Versions();
        $basicRestPoints[] = new \GambWPMigrator\RESTPoints\SubsiteActions();

        return array_filter(
            apply_filters(
                'gamb-wp-migrator_endpoints',
                $basicRestPoints
            ),
            fn($restPoint): bool => is_subclass_of($restPoint, AbstractRESTPoint::class)
        );
    }

    /**
     * Register rest points
     *
     * @return void
     */
    public function register()
    {
        foreach ($this->getRestPoints() as $obj) {
            $obj->register();
        }
    }
}
