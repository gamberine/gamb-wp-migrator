<?php

namespace VendorGambWPMigrator;

if (\class_exists('VendorGambWPMigrator\Google_Client', \false)) {
    // Prevent error with preloading in PHP 7.4
    // @see https://github.com/googleapis/google-api-php-client/issues/1976
    return;
}
$classMap = ['VendorGambWPMigrator\Google\Client' => 'VendorGambWPMigrator\\Google_Client', 'VendorGambWPMigrator\Google\Service' => 'VendorGambWPMigrator\\Google_Service', 'VendorGambWPMigrator\Google\AccessToken\Revoke' => 'VendorGambWPMigrator\\Google_AccessToken_Revoke', 'VendorGambWPMigrator\Google\AccessToken\Verify' => 'VendorGambWPMigrator\\Google_AccessToken_Verify', 'VendorGambWPMigrator\Google\Model' => 'VendorGambWPMigrator\\Google_Model', 'VendorGambWPMigrator\Google\Utils\UriTemplate' => 'VendorGambWPMigrator\\Google_Utils_UriTemplate', 'VendorGambWPMigrator\Google\AuthHandler\Guzzle6AuthHandler' => 'VendorGambWPMigrator\\Google_AuthHandler_Guzzle6AuthHandler', 'VendorGambWPMigrator\Google\AuthHandler\Guzzle7AuthHandler' => 'VendorGambWPMigrator\\Google_AuthHandler_Guzzle7AuthHandler', 'VendorGambWPMigrator\Google\AuthHandler\AuthHandlerFactory' => 'VendorGambWPMigrator\\Google_AuthHandler_AuthHandlerFactory', 'VendorGambWPMigrator\Google\Http\Batch' => 'VendorGambWPMigrator\\Google_Http_Batch', 'VendorGambWPMigrator\Google\Http\MediaFileUpload' => 'VendorGambWPMigrator\\Google_Http_MediaFileUpload', 'VendorGambWPMigrator\Google\Http\REST' => 'VendorGambWPMigrator\\Google_Http_REST', 'VendorGambWPMigrator\Google\Task\Retryable' => 'VendorGambWPMigrator\\Google_Task_Retryable', 'VendorGambWPMigrator\Google\Task\Exception' => 'VendorGambWPMigrator\\Google_Task_Exception', 'VendorGambWPMigrator\Google\Task\Runner' => 'VendorGambWPMigrator\\Google_Task_Runner', 'VendorGambWPMigrator\Google\Collection' => 'VendorGambWPMigrator\\Google_Collection', 'VendorGambWPMigrator\Google\Service\Exception' => 'VendorGambWPMigrator\\Google_Service_Exception', 'VendorGambWPMigrator\Google\Service\Resource' => 'VendorGambWPMigrator\\Google_Service_Resource', 'VendorGambWPMigrator\Google\Exception' => 'VendorGambWPMigrator\\Google_Exception'];
foreach ($classMap as $class => $alias) {
    \class_alias($class, $alias);
}
/**
 * This class needs to be defined explicitly as scripts must be recognized by
 * the autoloader.
 */
class Google_Task_Composer extends \VendorGambWPMigrator\Google\Task\Composer
{
}
/**
 * This class needs to be defined explicitly as scripts must be recognized by
 * the autoloader.
 */
\class_alias('VendorGambWPMigrator\Google_Task_Composer', 'VendorGambWPMigrator\\Google_Task_Composer', \false);
/** @phpstan-ignore-next-line */
if (\false) {
    class Google_AccessToken_Revoke extends \VendorGambWPMigrator\Google\AccessToken\Revoke
    {
    }
    \class_alias('VendorGambWPMigrator\Google_AccessToken_Revoke', 'VendorGambWPMigrator\\Google_AccessToken_Revoke', \false);
    class Google_AccessToken_Verify extends \VendorGambWPMigrator\Google\AccessToken\Verify
    {
    }
    \class_alias('VendorGambWPMigrator\Google_AccessToken_Verify', 'VendorGambWPMigrator\\Google_AccessToken_Verify', \false);
    class Google_AuthHandler_AuthHandlerFactory extends \VendorGambWPMigrator\Google\AuthHandler\AuthHandlerFactory
    {
    }
    \class_alias('VendorGambWPMigrator\Google_AuthHandler_AuthHandlerFactory', 'VendorGambWPMigrator\\Google_AuthHandler_AuthHandlerFactory', \false);
    class Google_AuthHandler_Guzzle6AuthHandler extends \VendorGambWPMigrator\Google\AuthHandler\Guzzle6AuthHandler
    {
    }
    \class_alias('VendorGambWPMigrator\Google_AuthHandler_Guzzle6AuthHandler', 'VendorGambWPMigrator\\Google_AuthHandler_Guzzle6AuthHandler', \false);
    class Google_AuthHandler_Guzzle7AuthHandler extends \VendorGambWPMigrator\Google\AuthHandler\Guzzle7AuthHandler
    {
    }
    \class_alias('VendorGambWPMigrator\Google_AuthHandler_Guzzle7AuthHandler', 'VendorGambWPMigrator\\Google_AuthHandler_Guzzle7AuthHandler', \false);
    class Google_Client extends \VendorGambWPMigrator\Google\Client
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Client', 'VendorGambWPMigrator\\Google_Client', \false);
    class Google_Collection extends \VendorGambWPMigrator\Google\Collection
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Collection', 'VendorGambWPMigrator\\Google_Collection', \false);
    class Google_Exception extends \VendorGambWPMigrator\Google\Exception
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Exception', 'VendorGambWPMigrator\\Google_Exception', \false);
    class Google_Http_Batch extends \VendorGambWPMigrator\Google\Http\Batch
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Http_Batch', 'VendorGambWPMigrator\\Google_Http_Batch', \false);
    class Google_Http_MediaFileUpload extends \VendorGambWPMigrator\Google\Http\MediaFileUpload
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Http_MediaFileUpload', 'VendorGambWPMigrator\\Google_Http_MediaFileUpload', \false);
    class Google_Http_REST extends \VendorGambWPMigrator\Google\Http\REST
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Http_REST', 'VendorGambWPMigrator\\Google_Http_REST', \false);
    class Google_Model extends \VendorGambWPMigrator\Google\Model
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Model', 'VendorGambWPMigrator\\Google_Model', \false);
    class Google_Service extends \VendorGambWPMigrator\Google\Service
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Service', 'VendorGambWPMigrator\\Google_Service', \false);
    class Google_Service_Exception extends \VendorGambWPMigrator\Google\Service\Exception
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Service_Exception', 'VendorGambWPMigrator\\Google_Service_Exception', \false);
    class Google_Service_Resource extends \VendorGambWPMigrator\Google\Service\Resource
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Service_Resource', 'VendorGambWPMigrator\\Google_Service_Resource', \false);
    class Google_Task_Exception extends \VendorGambWPMigrator\Google\Task\Exception
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Task_Exception', 'VendorGambWPMigrator\\Google_Task_Exception', \false);
    interface Google_Task_Retryable extends \VendorGambWPMigrator\Google\Task\Retryable
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Task_Retryable', 'VendorGambWPMigrator\\Google_Task_Retryable', \false);
    class Google_Task_Runner extends \VendorGambWPMigrator\Google\Task\Runner
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Task_Runner', 'VendorGambWPMigrator\\Google_Task_Runner', \false);
    class Google_Utils_UriTemplate extends \VendorGambWPMigrator\Google\Utils\UriTemplate
    {
    }
    \class_alias('VendorGambWPMigrator\Google_Utils_UriTemplate', 'VendorGambWPMigrator\\Google_Utils_UriTemplate', \false);
}
