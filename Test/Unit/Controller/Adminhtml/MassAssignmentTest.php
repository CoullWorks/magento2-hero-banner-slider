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

namespace CoullWorks\BannerSlider\Test\Unit\Controller\Adminhtml;

use CoullWorks\BannerSlider\Controller\Adminhtml\BannerSlider\InlineEdit as SliderInlineEdit;
use CoullWorks\BannerSlider\Controller\Adminhtml\BannerSlider\Save as SliderSave;
use CoullWorks\BannerSlider\Controller\Adminhtml\Banners\InlineEdit as BannerInlineEdit;
use CoullWorks\BannerSlider\Controller\Adminhtml\Banners\Save as BannerSave;
use CoullWorks\BannerSlider\Model\BannerSlider;
use CoullWorks\BannerSlider\Model\BannerSliderFactory;
use CoullWorks\BannerSlider\Model\Banners;
use CoullWorks\BannerSlider\Model\BannersFactory;
use CoullWorks\BannerSlider\Model\WritableFields;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Backend\Model\View\Result\RedirectFactory;
use Magento\Catalog\Model\ImageUploader;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Message\ManagerInterface;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Admin Save and InlineEdit write only the entity's own columns: a crafted POST
 * carrying an extra key must not reach the model (mass assignment).
 */
class MassAssignmentTest extends TestCase
{
    public function testSliderSaveDropsKeysThatAreNotColumns(): void
    {
        $captured = [];
        $factory = $this->factoryReturning(BannerSliderFactory::class, $this->capturingModel(BannerSlider::class, $captured));
        $controller = new SliderSave(
            $this->context(['slider_name' => 'Home', 'enabled' => '1', 'slides' => ['3', '4'],
                'is_admin_flag' => '1', 'created_at' => 'x'], []),
            $this->createMock(DataPersistorInterface::class),
            $factory
        );

        $controller->execute();

        self::assertSame('Home', $captured['slider_name']);
        self::assertSame('["3","4"]', $captured['slides']);
        self::assertArrayNotHasKey('is_admin_flag', $captured);
        self::assertArrayNotHasKey('created_at', $captured);
    }

    public function testBannerSaveDropsKeysThatAreNotColumns(): void
    {
        $captured = [];
        $factory = $this->factoryReturning(BannersFactory::class, $this->capturingModel(Banners::class, $captured));
        $store = $this->createMock(StoreInterface::class);
        $store->method('getBaseUrl')->willReturn('https://shop.test/media/');
        $storeManager = $this->createMock(StoreManagerInterface::class);
        $storeManager->method('getStore')->willReturn($store);

        $controller = new BannerSave(
            $this->context(['banner_name' => 'Hero', 'banner_link' => '/sale', 'entity_type_id' => '9'], []),
            $this->createMock(DataPersistorInterface::class),
            $storeManager,
            $factory,
            $this->createMock(ImageUploader::class)
        );

        $controller->execute();

        self::assertSame('Hero', $captured['banner_name']);
        self::assertSame('/sale', $captured['banner_link']);
        self::assertArrayNotHasKey('entity_type_id', $captured);
    }

    public function testSliderInlineEditDropsKeysThatAreNotColumns(): void
    {
        $captured = [];
        $model = $this->capturingModel(BannerSlider::class, $captured, ['bannerslider_id' => 7, 'slider_name' => 'Old']);
        $controller = new SliderInlineEdit(
            $this->context([], ['isAjax' => true, 'items' => [7 => ['slider_name' => 'New', 'rogue' => 'x']]]),
            $this->jsonFactory(),
            $this->factoryReturning(BannerSliderFactory::class, $model)
        );

        $controller->execute();

        self::assertSame('New', $captured['slider_name']);
        self::assertSame(7, $captured['bannerslider_id']);
        self::assertArrayNotHasKey('rogue', $captured);
    }

    public function testBannerInlineEditDropsKeysThatAreNotColumns(): void
    {
        $captured = [];
        $model = $this->capturingModel(Banners::class, $captured, ['banners_id' => 5, 'banner_name' => 'Old']);
        $controller = new BannerInlineEdit(
            $this->context([], ['isAjax' => true, 'items' => [5 => ['banner_name' => 'New', 'rogue' => 'x', 'banners_id' => 99]]]),
            $this->jsonFactory(),
            $this->factoryReturning(BannersFactory::class, $model)
        );

        $controller->execute();

        self::assertSame('New', $captured['banner_name']);
        self::assertSame(5, $captured['banners_id'], 'the primary key cannot be rewritten inline');
        self::assertArrayNotHasKey('rogue', $captured);
    }

    public function testWritableFieldsAreExactlyTheSchemaColumnsWithoutThePrimaryKey(): void
    {
        $xml = simplexml_load_file(dirname(__DIR__, 3) . '/../etc/db_schema.xml');
        $columns = [];
        foreach ($xml->table as $table) {
            foreach ($table->column as $column) {
                $name = (string) $column['name'];
                if (!str_ends_with($name, '_id')) {
                    $columns[(string) $table['name']][] = $name;
                }
            }
        }

        self::assertEqualsCanonicalizing(
            $columns['coullworks_banner_slider_banners'],
            WritableFields::BANNERS
        );
        self::assertEqualsCanonicalizing(
            $columns['coullworks_banner_slider_bannerslider'],
            WritableFields::BANNER_SLIDERS
        );
    }

    public function testSlidesColumnIsTextSoALongIdListIsNotTruncated(): void
    {
        $xml = simplexml_load_file(dirname(__DIR__, 3) . '/../etc/db_schema.xml');
        $type = null;
        foreach ($xml->xpath('//column[@name="slides"]') ?: [] as $column) {
            $type = (string) $column->attributes('xsi', true)['type'];
        }

        self::assertSame('text', $type);
    }

    /**
     * @param array<string, mixed> $post
     * @param array<string, mixed> $params
     */
    private function context(array $post, array $params): Context
    {
        $request = $this->createMock(RequestInterface::class);
        $request = $this->getMockBuilder(\Magento\Framework\App\Request\Http::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getPostValue', 'getParam'])
            ->getMock();
        $request->method('getPostValue')->willReturn($post);
        $request->method('getParam')->willReturnCallback(
            static fn(string $key, $default = null) => $params[$key] ?? $default
        );

        $redirect = $this->createMock(Redirect::class);
        $redirect->method('setPath')->willReturnSelf();
        $redirectFactory = $this->createMock(RedirectFactory::class);
        $redirectFactory->method('create')->willReturn($redirect);

        $context = $this->createMock(Context::class);
        $context->method('getRequest')->willReturn($request);
        $context->method('getResultRedirectFactory')->willReturn($redirectFactory);
        $context->method('getMessageManager')->willReturn($this->createMock(ManagerInterface::class));

        return $context;
    }

    private function jsonFactory(): JsonFactory
    {
        $json = $this->createMock(Json::class);
        $json->method('setData')->willReturnSelf();
        $factory = $this->createMock(JsonFactory::class);
        $factory->method('create')->willReturn($json);

        return $factory;
    }

    /**
     * @param class-string $class
     * @param array<string, mixed> $captured filled with the data the model is saved with
     * @param array<string, mixed> $stored
     * @return MockObject
     */
    private function capturingModel(string $class, array &$captured, array $stored = []): MockObject
    {
        $model = $this->createMock($class);
        $model->method('load')->willReturnSelf();
        $model->method('getId')->willReturn($stored ? 1 : null);
        $model->method('getData')->willReturn($stored);
        $model->method('setData')->willReturnCallback(
            static function ($data) use (&$captured, $model) {
                $captured = $data;
                return $model;
            }
        );

        return $model;
    }

    /**
     * @param class-string $factoryClass
     */
    private function factoryReturning(string $factoryClass, MockObject $model): MockObject
    {
        $factory = $this->getMockBuilder($factoryClass)->disableOriginalConstructor()->onlyMethods(['create'])->getMock();
        $factory->method('create')->willReturn($model);

        return $factory;
    }
}
