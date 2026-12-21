<?php
declare(strict_types=1);

namespace Flownative\Pixxio\Tests\Unit\AssetSource;

use Flownative\Pixxio\AssetSource\PixxioAssetProxy;
use Flownative\Pixxio\AssetSource\PixxioAssetSource;
use Neos\Flow\Tests\UnitTestCase;

/**
 * Testcase for the asset proxy
 */
class PixxioAssetProxyTest extends UnitTestCase
{
    private PixxioAssetProxy $assetProxy;

    protected function setUp(): void
    {
        $jsonObject = json_decode(json_encode([
            'id' => 4711,
            'subject' => 'Some title',
            'fileName' => 'image.jpg',
            'fileSize' => 1000,
            'width' => 800,
            'height' => 600,
            'modifiedPreviewFileURLs' => [],
            'importantMetadata' => [
                ['type' => 'iptc', 'name' => 'CopyrightNotice', 'value' => 'Some copyright'],
                ['type' => 'custom', 'name' => 'AI generated', 'value' => ['id' => 1, 'name' => 'yes']],
                ['type' => 'custom', 'name' => 'Channels', 'value' => [['id' => 1, 'name' => 'Web'], ['id' => 2, 'name' => 'Print']]],
                ['type' => 'custom', 'name' => 'Comment', 'value' => null],
                ['type' => 'exif', 'name' => 'Comment', 'value' => 'Exif comment'],
            ],
        ]), false);

        $assetSource = $this->getMockBuilder(PixxioAssetSource::class)->disableOriginalConstructor()->getMock();
        $this->assetProxy = PixxioAssetProxy::fromJsonObject($jsonObject, $assetSource);
    }

    /**
     * @test
     */
    public function getMetadataFieldsReturnsNameTypeAndPlainValueOfAllFields(): void
    {
        self::assertSame([
            ['name' => 'CopyrightNotice', 'type' => 'iptc', 'value' => 'Some copyright'],
            ['name' => 'AI generated', 'type' => 'custom', 'value' => 'yes'],
            ['name' => 'Channels', 'type' => 'custom', 'value' => ['Web', 'Print']],
            ['name' => 'Comment', 'type' => 'custom', 'value' => null],
            ['name' => 'Comment', 'type' => 'exif', 'value' => 'Exif comment'],
        ], $this->assetProxy->getMetadataFields());
    }

    /**
     * @test
     */
    public function getMetadataFieldValueReturnsNameOfSelectedOption(): void
    {
        self::assertSame('yes', $this->assetProxy->getMetadataFieldValue('AI generated'));
    }

    /**
     * @test
     */
    public function getMetadataFieldValueReturnsFirstMatchingFieldOrFieldOfGivenType(): void
    {
        self::assertNull($this->assetProxy->getMetadataFieldValue('Comment'));
        self::assertSame('Exif comment', $this->assetProxy->getMetadataFieldValue('Comment', 'exif'));
    }

    /**
     * @test
     */
    public function getMetadataFieldValueReturnsNullForUnknownField(): void
    {
        self::assertNull($this->assetProxy->getMetadataFieldValue('Unknown'));
    }
}
