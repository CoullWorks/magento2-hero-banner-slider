<?php
/**
 * CoullWorks Banner Slider for Magento 2.
 *
 * @author    danrcoull <ttechitsolutions@gmail.com>
 * @copyright Copyright (c) 2020-2026 CoullWorks
 * @license   Proprietary — see LICENSE.txt
 * @link      https://github.com/CoullWorks/magento2-hero-banner-slider
 */

declare(strict_types=1);

namespace CoullWorks\BannerSlider\Test\Unit\Controller\Adminhtml\Banners;

use CoullWorks\BannerSlider\Controller\Adminhtml\Banners\Save;
use CoullWorks\BannerSlider\Controller\Adminhtml\Upload\Image;
use PHPUnit\Framework\TestCase;

/**
 * The Save controller only accepts an already-stored image path when it sits
 * under Save::IMAGE_BASE_PATH, and the uploader moves files to the basePath
 * configured on the ImageUpload virtual type. The two must agree or every
 * saved banner loses its image on the next save.
 */
class SaveTest extends TestCase
{
    private const UPLOADER_VIRTUAL_TYPE = 'CoullWorks\\BannerSlider\\Model\\ImageUpload';

    /** Raster formats the module knows how to resize and convert. */
    private const SAFE_EXTENSIONS = ['jpg', 'jpeg', 'gif', 'png', 'webp', 'avif'];

    public function testImageBasePathMatchesTheUploaderBasePath(): void
    {
        $arguments = $this->uploaderArguments();

        self::assertSame('banner/image/', Save::IMAGE_BASE_PATH);
        self::assertSame(rtrim(Save::IMAGE_BASE_PATH, '/'), $arguments['basePath']);
    }

    public function testUploaderTmpPathIsNotTheFinalPath(): void
    {
        $arguments = $this->uploaderArguments();

        self::assertNotSame($arguments['basePath'], $arguments['baseTmpPath']);
        self::assertStringStartsNotWith($arguments['basePath'] . '/', $arguments['baseTmpPath'] . '/');
    }

    public function testUploaderOnlyAllowsRasterImageExtensions(): void
    {
        $arguments = $this->uploaderArguments();

        self::assertIsArray($arguments['allowedExtensions']);
        self::assertNotEmpty($arguments['allowedExtensions']);
        foreach ($arguments['allowedExtensions'] as $extension) {
            self::assertContains(strtolower($extension), self::SAFE_EXTENSIONS, $extension . ' is not a raster image');
        }
    }

    /**
     * Magento\Framework\File\Uploader::checkMimeType() passes everything when
     * the list is empty, so the extension check is the only gate unless the
     * virtual type names the MIME types too (as the core category uploader does).
     */
    public function testUploaderChecksTheMimeTypeOfEveryAllowedExtension(): void
    {
        $arguments = $this->uploaderArguments();

        self::assertArrayHasKey('allowedMimeTypes', $arguments, 'allowedMimeTypes missing: only the extension is checked');
        self::assertIsArray($arguments['allowedMimeTypes']);
        self::assertNotEmpty($arguments['allowedMimeTypes']);

        foreach ($arguments['allowedMimeTypes'] as $mimeType) {
            self::assertStringStartsWith('image/', $mimeType, $mimeType . ' is not an image MIME type');
        }

        $expected = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif', 'png' => 'image/png'];
        foreach ($arguments['allowedExtensions'] as $extension) {
            self::assertArrayHasKey(strtolower($extension), $expected, 'add the MIME type for .' . $extension . ' to this test');
            self::assertContains(
                $expected[strtolower($extension)],
                $arguments['allowedMimeTypes'],
                'no MIME type listed for .' . $extension
            );
        }
    }

    public function testSaveAndUploadControllersShareTheUploaderVirtualType(): void
    {
        $xml = $this->diXml();

        foreach ([Save::class, Image::class] as $controller) {
            $injected = [];
            foreach ($xml->xpath('//type[@name="' . $controller . '"]/arguments/argument') ?: [] as $argument) {
                $injected[(string) $argument['name']] = (string) $argument;
            }
            self::assertContains(
                self::UPLOADER_VIRTUAL_TYPE,
                $injected,
                $controller . ' is not wired to the module uploader in etc/di.xml'
            );
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function uploaderArguments(): array
    {
        $xml = $this->diXml();

        $arguments = [];
        foreach ($xml->virtualType as $virtualType) {
            if ((string) $virtualType['name'] !== self::UPLOADER_VIRTUAL_TYPE) {
                continue;
            }
            self::assertSame('Magento\\Catalog\\Model\\ImageUploader', (string) $virtualType['type']);
            foreach ($virtualType->arguments->argument as $argument) {
                $name = (string) $argument['name'];
                if ($name === 'allowedExtensions' || $name === 'allowedMimeTypes') {
                    $arguments[$name] = [];
                    foreach ($argument->item as $item) {
                        $arguments[$name][] = (string) $item;
                    }
                } else {
                    $arguments[$name] = (string) $argument;
                }
            }
        }

        self::assertArrayHasKey('basePath', $arguments, 'ImageUpload virtual type missing from etc/di.xml');
        self::assertArrayHasKey('baseTmpPath', $arguments);
        self::assertArrayHasKey('allowedExtensions', $arguments);

        return $arguments;
    }

    private function diXml(): \SimpleXMLElement
    {
        $xml = simplexml_load_file(dirname(__DIR__, 5) . '/etc/di.xml');
        self::assertNotFalse($xml, 'etc/di.xml is not well formed');

        return $xml;
    }
}
