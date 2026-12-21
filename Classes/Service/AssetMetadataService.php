<?php
declare(strict_types=1);

namespace Flownative\Pixxio\Service;

/*
 * This file is part of the Flownative.Pixxio package.
 *
 * This package is Open Source Software. For the full copyright and license
 * information, please view the LICENSE file which was distributed with this
 * source code.
 */

use Flownative\Pixxio\AssetSource\PixxioAssetProxy;
use Neos\Flow\Annotations as Flow;
use Neos\Media\Domain\Model\AssetInterface;

/**
 * Lets other packages take over metadata of pixx.io files into their own data,
 * e.g. custom metadata fields which Neos has no property for.
 *
 * @Flow\Scope("singleton")
 */
class AssetMetadataService
{
    /**
     * Signals that the metadata of a pixx.io file was loaded for a local asset: after the file was imported
     * and for every asset of the asset source when running ./flow pixxio:updatemetadata
     *
     * @Flow\Signal
     */
    public function emitAssetMetadataLoaded(AssetInterface $asset, PixxioAssetProxy $assetProxy): void
    {
    }
}
