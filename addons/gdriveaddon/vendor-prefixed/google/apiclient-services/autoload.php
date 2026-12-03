<?php

namespace VendorGambWPMigrator;

// For older (pre-2.7.2) verions of google/apiclient
if (\file_exists(__DIR__ . '/../apiclient/src/Google/Client.php') && !\class_exists('VendorGambWPMigrator\Google_Client', \false)) {
    require_once __DIR__ . '/../apiclient/src/Google/Client.php';
    if (\defined('VendorGambWPMigrator\\Google_Client::LIBVER') && \version_compare(Google_Client::LIBVER, '2.7.2', '<=')) {
        $servicesClassMap = ['VendorGambWPMigrator\Google\Client' => 'VendorGambWPMigrator\\Google_Client', 'VendorGambWPMigrator\Google\Service' => 'VendorGambWPMigrator\\Google_Service', 'VendorGambWPMigrator\Google\Service\Resource' => 'VendorGambWPMigrator\\Google_Service_Resource', 'VendorGambWPMigrator\Google\Model' => 'VendorGambWPMigrator\\Google_Model', 'VendorGambWPMigrator\Google\Collection' => 'VendorGambWPMigrator\\Google_Collection'];
        foreach ($servicesClassMap as $alias => $class) {
            \class_alias($class, $alias);
        }
    }
}
\spl_autoload_register(function ($class) {
    if (0 === \strpos($class, 'VendorGambWPMigrator\\Google_Service_')) {
        // Autoload the new class, which will also create an alias for the
        // old class by changing underscores to namespaces:
        //     Google_Service_Speech_Resource_Operations
        //      => Google\Service\Speech\Resource\Operations
        $classExists = \class_exists($newClass = \str_replace('_', '\\', $class));
        if ($classExists) {
            return \true;
        }
    }
}, \true, \true);
