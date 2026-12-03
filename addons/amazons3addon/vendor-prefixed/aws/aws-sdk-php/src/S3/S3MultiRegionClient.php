<?php

namespace VendorGambWPMigrator\Aws\S3;

use VendorGambWPMigrator\Aws\CacheInterface;
use VendorGambWPMigrator\Aws\CommandInterface;
use VendorGambWPMigrator\Aws\LruArrayCache;
use VendorGambWPMigrator\Aws\MultiRegionClient as BaseClient;
use VendorGambWPMigrator\Aws\Exception\AwsException;
use VendorGambWPMigrator\Aws\S3\Exception\PermanentRedirectException;
use VendorGambWPMigrator\GuzzleHttp\Promise;
/**
 * **Amazon Simple Storage Service** multi-region client.
 *
 * @method \VendorGambWPMigrator\Aws\Result abortMultipartUpload(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise abortMultipartUploadAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result completeMultipartUpload(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise completeMultipartUploadAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result copyObject(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise copyObjectAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result createBucket(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise createBucketAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result createBucketMetadataTableConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise createBucketMetadataTableConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result createMultipartUpload(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise createMultipartUploadAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result createSession(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise createSessionAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucket(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketAnalyticsConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketAnalyticsConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketCors(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketCorsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketEncryption(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketEncryptionAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketIntelligentTieringConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketIntelligentTieringConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketInventoryConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketInventoryConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketLifecycle(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketLifecycleAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketMetadataTableConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketMetadataTableConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketMetricsConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketMetricsConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketOwnershipControls(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketOwnershipControlsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketPolicy(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketPolicyAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketReplication(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketReplicationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketTagging(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketTaggingAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteBucketWebsite(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteBucketWebsiteAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteObject(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteObjectAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteObjectTagging(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteObjectTaggingAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deleteObjects(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deleteObjectsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result deletePublicAccessBlock(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise deletePublicAccessBlockAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketAccelerateConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketAccelerateConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketAcl(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketAclAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketAnalyticsConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketAnalyticsConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketCors(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketCorsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketEncryption(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketEncryptionAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketIntelligentTieringConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketIntelligentTieringConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketInventoryConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketInventoryConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketLifecycle(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketLifecycleAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketLifecycleConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketLifecycleConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketLocation(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketLocationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketLogging(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketLoggingAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketMetadataTableConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketMetadataTableConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketMetricsConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketMetricsConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketNotification(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketNotificationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketNotificationConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketNotificationConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketOwnershipControls(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketOwnershipControlsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketPolicy(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketPolicyAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketPolicyStatus(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketPolicyStatusAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketReplication(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketReplicationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketRequestPayment(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketRequestPaymentAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketTagging(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketTaggingAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketVersioning(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketVersioningAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getBucketWebsite(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getBucketWebsiteAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getObject(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getObjectAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getObjectAcl(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getObjectAclAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getObjectAttributes(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getObjectAttributesAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getObjectLegalHold(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getObjectLegalHoldAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getObjectLockConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getObjectLockConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getObjectRetention(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getObjectRetentionAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getObjectTagging(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getObjectTaggingAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getObjectTorrent(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getObjectTorrentAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result getPublicAccessBlock(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise getPublicAccessBlockAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result headBucket(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise headBucketAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result headObject(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise headObjectAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listBucketAnalyticsConfigurations(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listBucketAnalyticsConfigurationsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listBucketIntelligentTieringConfigurations(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listBucketIntelligentTieringConfigurationsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listBucketInventoryConfigurations(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listBucketInventoryConfigurationsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listBucketMetricsConfigurations(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listBucketMetricsConfigurationsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listBuckets(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listBucketsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listDirectoryBuckets(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listDirectoryBucketsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listMultipartUploads(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listMultipartUploadsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listObjectVersions(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listObjectVersionsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listObjects(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listObjectsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listObjectsV2(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listObjectsV2Async(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result listParts(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise listPartsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketAccelerateConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketAccelerateConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketAcl(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketAclAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketAnalyticsConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketAnalyticsConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketCors(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketCorsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketEncryption(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketEncryptionAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketIntelligentTieringConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketIntelligentTieringConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketInventoryConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketInventoryConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketLifecycle(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketLifecycleAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketLifecycleConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketLifecycleConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketLogging(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketLoggingAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketMetricsConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketMetricsConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketNotification(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketNotificationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketNotificationConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketNotificationConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketOwnershipControls(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketOwnershipControlsAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketPolicy(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketPolicyAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketReplication(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketReplicationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketRequestPayment(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketRequestPaymentAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketTagging(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketTaggingAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketVersioning(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketVersioningAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putBucketWebsite(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putBucketWebsiteAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putObject(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putObjectAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putObjectAcl(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putObjectAclAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putObjectLegalHold(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putObjectLegalHoldAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putObjectLockConfiguration(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putObjectLockConfigurationAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putObjectRetention(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putObjectRetentionAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putObjectTagging(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putObjectTaggingAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result putPublicAccessBlock(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise putPublicAccessBlockAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result restoreObject(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise restoreObjectAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result selectObjectContent(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise selectObjectContentAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result uploadPart(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise uploadPartAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result uploadPartCopy(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise uploadPartCopyAsync(array $args = [])
 * @method \VendorGambWPMigrator\Aws\Result writeGetObjectResponse(array $args = [])
 * @method \VendorGambWPMigrator\GuzzleHttp\Promise\Promise writeGetObjectResponseAsync(array $args = [])
 */
class S3MultiRegionClient extends BaseClient implements S3ClientInterface
{
    use S3ClientTrait;
    /** @var CacheInterface */
    private $cache;
    public static function getArguments()
    {
        $args = parent::getArguments();
        $regionDef = $args['region'] + ['default' => function (array &$args) {
            $availableRegions = array_keys($args['partition']['regions']);
            return end($availableRegions);
        }];
        unset($args['region']);
        return $args + ['bucket_region_cache' => ['type' => 'config', 'valid' => [CacheInterface::class], 'doc' => 'Cache of regions in which given buckets are located.', 'default' => function () {
            return new LruArrayCache();
        }], 'region' => $regionDef];
    }
    public function __construct(array $args)
    {
        parent::__construct($args);
        $this->cache = $this->getConfig('bucket_region_cache');
        $this->getHandlerList()->prependInit($this->determineRegionMiddleware(), 'determine_region');
    }
    private function determineRegionMiddleware()
    {
        return function (callable $handler) {
            return function (CommandInterface $command) use ($handler) {
                $cacheKey = $this->getCacheKey($command['Bucket']);
                if (empty($command['@region']) && $region = $this->cache->get($cacheKey)) {
                    $command['@region'] = $region;
                }
                return Promise\Coroutine::of(function () use ($handler, $command, $cacheKey) {
                    try {
                        yield $handler($command);
                    } catch (PermanentRedirectException $e) {
                        if (empty($command['Bucket'])) {
                            throw $e;
                        }
                        $result = $e->getResult();
                        $region = null;
                        if (isset($result['@metadata']['headers']['x-amz-bucket-region'])) {
                            $region = $result['@metadata']['headers']['x-amz-bucket-region'];
                            $this->cache->set($cacheKey, $region);
                        } else {
                            $region = yield $this->determineBucketRegionAsync($command['Bucket']);
                        }
                        $command['@region'] = $region;
                        yield $handler($command);
                    } catch (AwsException $e) {
                        if ($e->getAwsErrorCode() === 'AuthorizationHeaderMalformed') {
                            $region = $this->determineBucketRegionFromExceptionBody($e->getResponse());
                            if (!empty($region)) {
                                $this->cache->set($cacheKey, $region);
                                $command['@region'] = $region;
                                yield $handler($command);
                            } else {
                                throw $e;
                            }
                        } else {
                            throw $e;
                        }
                    }
                });
            };
        };
    }
    public function createPresignedRequest(CommandInterface $command, $expires, array $options = [])
    {
        if (empty($command['Bucket'])) {
            throw new \InvalidArgumentException('The S3\MultiRegionClient' . ' cannot create presigned requests for commands without a' . ' specified bucket.');
        }
        /** @var S3ClientInterface $client */
        $client = $this->getClientFromPool($this->determineBucketRegion($command['Bucket']));
        return $client->createPresignedRequest($client->getCommand($command->getName(), $command->toArray()), $expires, $options);
    }
    public function getObjectUrl($bucket, $key)
    {
        /** @var S3Client $regionalClient */
        $regionalClient = $this->getClientFromPool($this->determineBucketRegion($bucket));
        return $regionalClient->getObjectUrl($bucket, $key);
    }
    public function determineBucketRegionAsync($bucketName)
    {
        $cacheKey = $this->getCacheKey($bucketName);
        if ($cached = $this->cache->get($cacheKey)) {
            return Promise\Create::promiseFor($cached);
        }
        /** @var S3ClientInterface $regionalClient */
        $regionalClient = $this->getClientFromPool();
        return $regionalClient->determineBucketRegionAsync($bucketName)->then(function ($region) use ($cacheKey) {
            $this->cache->set($cacheKey, $region);
            return $region;
        });
    }
    private function getCacheKey($bucketName)
    {
        return "aws:s3:{$bucketName}:location";
    }
}
