<?php

namespace VendorGambWPMigrator\Aws\Sts\RegionalEndpoints\Exception;

use VendorGambWPMigrator\Aws\HasMonitoringEventsTrait;
use VendorGambWPMigrator\Aws\MonitoringEventsInterface;
/**
 * Represents an error interacting with configuration for sts regional endpoints
 */
class ConfigurationException extends \RuntimeException implements MonitoringEventsInterface
{
    use HasMonitoringEventsTrait;
}
