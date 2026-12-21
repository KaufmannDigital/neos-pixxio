<?php
declare(strict_types=1);

namespace Flownative\Pixxio\Aspect;

/*
 * This file is part of the Flownative.Pixxio package.
 *
 * This package is Open Source Software. For the full copyright and license
 * information, please view the LICENSE file which was distributed with this
 * source code.
 */

use Flownative\Pixxio\AssetSource\PixxioAssetProxy;
use Flownative\Pixxio\AssetSource\PixxioAssetSource;
use Flownative\Pixxio\Service\AssetMetadataService;
use Neos\Flow\Annotations as Flow;
use Neos\Flow\Aop\JoinPointInterface;
use Neos\Media\Domain\Model\AssetInterface;
use Neos\Media\Domain\Model\ImportedAsset;
use Neos\Media\Domain\Repository\AssetRepository;
use Neos\Media\Domain\Service\AssetSourceService;
use Psr\Log\LoggerInterface;

/**
 * Emits AssetMetadataService::assetMetadataLoaded after a pixx.io file was imported
 *
 * @Flow\Aspect
 */
class AssetImportAspect
{
    /**
     * @Flow\Inject
     * @var AssetMetadataService
     */
    protected AssetMetadataService $assetMetadataService;

    /**
     * @Flow\Inject
     * @var AssetRepository
     */
    protected AssetRepository $assetRepository;

    /**
     * @Flow\Inject
     * @var LoggerInterface
     */
    protected LoggerInterface $logger;

    /**
     * @Flow\AfterReturning("method(Neos\Media\Domain\Service\AssetSourceService->importAsset())")
     */
    public function emitAssetMetadataLoaded(JoinPointInterface $joinPoint): void
    {
        $importedAsset = $joinPoint->getResult();
        if (!$importedAsset instanceof ImportedAsset) {
            return;
        }

        /** @var AssetSourceService $assetSourceService */
        $assetSourceService = $joinPoint->getProxy();
        $assetSource = $assetSourceService->getAssetSources()[$importedAsset->getAssetSourceIdentifier()] ?? null;
        if (!$assetSource instanceof PixxioAssetSource) {
            return;
        }

        $asset = $this->assetRepository->findByIdentifier($importedAsset->getLocalAssetIdentifier());
        if (!$asset instanceof AssetInterface) {
            return;
        }

        // The import itself succeeded, so a failure here must not let it fail
        try {
            // The asset proxy was loaded for the import already, so it comes from the asset proxy cache
            $assetProxy = $assetSource->getAssetProxyRepository()->getAssetProxy($importedAsset->getRemoteAssetIdentifier());
            if ($assetProxy instanceof PixxioAssetProxy) {
                $this->assetMetadataService->emitAssetMetadataLoaded($asset, $assetProxy);
            }
        } catch (\Exception $exception) {
            $this->logger->error(sprintf('Could not load the metadata of the imported pixx.io file %s: %s', $importedAsset->getRemoteAssetIdentifier(), $exception->getMessage()));
        }
    }
}
