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

namespace CoullWorks\BannerSlider\Test\Unit\Ui\Component\Listing\Column;

use CoullWorks\BannerSlider\Ui\Component\Listing\Column\BannerSliderActions;
use Magento\Framework\Escaper;
use Magento\Framework\Phrase;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponent\Processor;
use Magento\Framework\View\Element\UiComponentFactory;
use PHPUnit\Framework\TestCase;

class BannerSliderActionsTest extends TestCase
{
    private BannerSliderActions $column;

    protected function setUp(): void
    {
        $context = $this->createMock(ContextInterface::class);
        $context->method('getProcessor')->willReturn($this->createMock(Processor::class));

        $urlBuilder = $this->createMock(UrlInterface::class);
        $urlBuilder->method('getUrl')->willReturnCallback(
            static fn (string $path, array $params): string => 'https://admin.test/' . $path . '/'
                . key($params) . '/' . current($params) . '/'
        );

        $this->column = new BannerSliderActions(
            $context,
            $this->createMock(UiComponentFactory::class),
            $urlBuilder,
            new Escaper(),
            [],
            ['name' => 'actions']
        );
    }

    public function testDeleteActionPostsWithTheFormKey(): void
    {
        $actions = $this->actionsFor(['bannerslider_id' => 7, 'slider_name' => 'Homepage']);

        self::assertTrue($actions['delete']['post'], 'grid delete must POST so the form key is sent');
        self::assertSame(
            'https://admin.test/coullworks_banner_slider/bannerslider/delete/bannerslider_id/7/',
            $actions['delete']['href']
        );
        self::assertSame('Delete', (string) $actions['delete']['label']);
    }

    public function testEditActionLinksToTheSlider(): void
    {
        $actions = $this->actionsFor(['bannerslider_id' => 7, 'slider_name' => 'Homepage']);

        self::assertSame(
            'https://admin.test/coullworks_banner_slider/bannerslider/edit/bannerslider_id/7/',
            $actions['edit']['href']
        );
        self::assertSame('Edit', (string) $actions['edit']['label']);
        self::assertArrayNotHasKey('post', $actions['edit']);
    }

    public function testConfirmTextEscapesTheSliderName(): void
    {
        $actions = $this->actionsFor(['bannerslider_id' => 7, 'slider_name' => 'Home <i>"hero"</i> $5']);

        self::assertInstanceOf(Phrase::class, $actions['delete']['confirm']['title']);
        self::assertInstanceOf(Phrase::class, $actions['delete']['confirm']['message']);

        $message = (string) $actions['delete']['confirm']['message'];
        self::assertSame('Are you sure you want to delete "Home &lt;i&gt;&quot;hero&quot;&lt;/i&gt; &#36;5"?', $message);
        self::assertStringNotContainsString('<i>', $message);
        self::assertStringContainsString('Home', (string) $actions['delete']['confirm']['title']);
    }

    public function testFallsBackToTheIdWhenTheNameIsMissing(): void
    {
        $actions = $this->actionsFor(['bannerslider_id' => 7]);

        self::assertStringContainsString('#7', (string) $actions['delete']['confirm']['message']);
    }

    public function testRowsWithoutAnIdAreLeftAlone(): void
    {
        $source = ['data' => ['items' => [['slider_name' => 'orphan']]]];

        self::assertSame($source, $this->column->prepareDataSource($source));
    }

    /**
     * @param array<string, mixed> $item
     * @return array<string, mixed>
     */
    private function actionsFor(array $item): array
    {
        $result = $this->column->prepareDataSource(['data' => ['items' => [$item]]]);

        self::assertArrayHasKey('actions', $result['data']['items'][0]);

        return $result['data']['items'][0]['actions'];
    }
}
