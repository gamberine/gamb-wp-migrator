<?php

namespace VendorGambWPMigrator\Aws\Endpoint\UseDualstackEndpoint\Exception;

use VendorGambWPMigrator\Aws\HasMonitoringEventsTrait;
use VendorGambWPMigrator\Aws\MonitoringEventsInterface;
/**
 * Represents an error interacting with configuration for useDualstackRegion
 */
class ConfigurationException extends \RuntimeException implements MonitoringEventsInterface
{
    use HasMonitoringEventsTrait;
}
