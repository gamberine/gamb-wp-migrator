<?php

namespace VendorGambWPMigrator\Aws\SSO;

use VendorGambWPMigrator\Aws\AwsClient;
/**
 * This client is used to interact with the **AWS Single Sign-On** service.
 * @method \VendorGambWPMigrator\Aws\Result getRoleCredentials(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getRoleCredentialsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listAccountRoles(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listAccountRolesAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listAccounts(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listAccountsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result logout(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise logoutAsync(array $args = [])
 */
class SSOClient extends AwsClient
{
}
