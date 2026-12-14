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

namespace CoullWorks\BannerSlider\Test\Unit\Block\Adminhtml\BannerSlider\Edit;

use CoullWorks\BannerSlider\Api\BannerSliderRepositoryInterface;
use CoullWorks\BannerSlider\Api\Data\BannerSliderInterface;
use CoullWorks\BannerSlider\Block\Adminhtml\BannerSlider\Edit\DeleteButton;
use Magento\Backend\Block\Widget\Context;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Escaper;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use PHPUnit\Framework\TestCase;

class DeleteButtonTest extends TestCase
{
    private const DELETE_URL = 'https://admin.test/coullworks_banner_slider/bannerslider/delete/bannerslider_id/7/';

    private const ON_CLICK_PATTERN = '/^deleteConfirm\(\'([^\']*)\', \'([^\']*)\', \{"data": \{\}\}\)$/';

    public function testReturnsNoButtonForANewSlider(): void
    {
        $button = $this->button(null, $this->repositoryWithName('unused'));

        self::assertSame([], $button->getButtonData());
    }

    public function testPostsToTheDeleteUrlWithTheFormKey(): void
    {
        $button = $this->button(7, $this->repositoryWithName('Homepage "hero" <i>slider</i>'));

        $data = $button->getButtonData();

        self::assertSame('delete', $data['class']);
        self::assertSame('Delete Banner Slider', (string) $data['label']);
        self::assertMatchesRegularExpression(self::ON_CLICK_PATTERN, $data['on_click']);

        preg_match(self::ON_CLICK_PATTERN, $data['on_click'], $matches);
        self::assertSame(self::DELETE_URL, $matches[2]);
    }

    public function testSliderNameIsEscapedForBothHtmlAndJavaScript(): void
    {
        $button = $this->button(7, $this->repositoryWithName('Homepage "hero" <i>slider</i>'));

        preg_match(self::ON_CLICK_PATTERN, $button->getButtonData()['on_click'], $matches);
        $message = $matches[1];

        self::assertStringContainsString('Homepage', $message);
        self::assertStringContainsString('slider', $message);
        self::assertStringNotContainsString('"', $message);
        self::assertStringNotContainsString('<', $message);
        self::assertStringNotContainsString('>', $message);
        self::assertStringNotContainsString("'", $message);
    }

    public function testFallsBackToTheIdWhenTheSliderIsGone(): void
    {
        $repository = $this->createMock(BannerSliderRepositoryInterface::class);
        $repository->method('get')->willThrowException(new NoSuchEntityException(__('gone')));

        $button = $this->button(7, $repository);

        preg_match(self::ON_CLICK_PATTERN, $button->getButtonData()['on_click'], $matches);
        self::assertStringContainsString('7', $matches[1]);
        self::assertSame(self::DELETE_URL, $matches[2]);
    }

    private function button(?int $id, BannerSliderRepositoryInterface $repository): DeleteButton
    {
        $request = $this->createMock(RequestInterface::class);
        $request->method('getParam')->with('bannerslider_id')->willReturn($id);

        $urlBuilder = $this->createMock(UrlInterface::class);
        $urlBuilder->method('getUrl')
            ->with('*/*/delete', ['bannerslider_id' => $id])
            ->willReturn(self::DELETE_URL);

        $context = $this->createMock(Context::class);
        $context->method('getRequest')->willReturn($request);
        $context->method('getUrlBuilder')->willReturn($urlBuilder);

        return new DeleteButton($context, $repository, new Escaper());
    }

    private function repositoryWithName(string $name): BannerSliderRepositoryInterface
    {
        $slider = $this->createMock(BannerSliderInterface::class);
        $slider->method('getSliderName')->willReturn($name);

        $repository = $this->createMock(BannerSliderRepositoryInterface::class);
        $repository->method('get')->willReturn($slider);

        return $repository;
    }
}
