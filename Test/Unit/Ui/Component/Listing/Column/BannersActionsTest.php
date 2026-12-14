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

use CoullWorks\BannerSlider\Ui\Component\Listing\Column\BannersActions;
use Magento\Framework\Escaper;
use Magento\Framework\Phrase;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponent\Processor;
use Magento\Framework\View\Element\UiComponentFactory;
use PHPUnit\Framework\TestCase;

class BannersActionsTest extends TestCase
{
    private BannersActions $column;

    protected function setUp(): void
    {
        $context = $this->createMock(ContextInterface::class);
        $context->method('getProcessor')->willReturn($this->createMock(Processor::class));

        $urlBuilder = $this->createMock(UrlInterface::class);
        $urlBuilder->method('getUrl')->willReturnCallback(
            static fn (string $path, array $params): string => 'https://admin.test/' . $path . '/'
                . key($params) . '/' . current($params) . '/'
        );

        $this->column = new BannersActions(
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
        $actions = $this->actionsFor(['banners_id' => 7, 'banner_name' => 'Summer sale']);

        self::assertTrue($actions['delete']['post'], 'grid delete must POST so the form key is sent');
        self::assertSame(
            'https://admin.test/coullworks_banner_slider/banners/delete/banners_id/7/',
            $actions['delete']['href']
        );
        self::assertSame('Delete', (string) $actions['delete']['label']);
    }

    public function testEditActionLinksToTheBanner(): void
    {
        $actions = $this->actionsFor(['banners_id' => 7, 'banner_name' => 'Summer sale']);

        self::assertSame(
            'https://admin.test/coullworks_banner_slider/banners/edit/banners_id/7/',
            $actions['edit']['href']
        );
        self::assertSame('Edit', (string) $actions['edit']['label']);
        self::assertArrayNotHasKey('post', $actions['edit']);
    }

    public function testConfirmTextEscapesTheBannerName(): void
    {
        $actions = $this->actionsFor(['banners_id' => 7, 'banner_name' => 'Summer <b>"sale"</b> $5']);

        self::assertInstanceOf(Phrase::class, $actions['delete']['confirm']['title']);
        self::assertInstanceOf(Phrase::class, $actions['delete']['confirm']['message']);

        $message = (string) $actions['delete']['confirm']['message'];
        self::assertSame('Are you sure you want to delete "Summer &lt;b&gt;&quot;sale&quot;&lt;/b&gt; &#36;5"?', $message);
        self::assertStringNotContainsString('<b>', $message);
        self::assertStringContainsString('Summer', (string) $actions['delete']['confirm']['title']);
    }

    public function testFallsBackToTheIdWhenTheNameIsMissing(): void
    {
        $actions = $this->actionsFor(['banners_id' => 7]);

        self::assertStringContainsString('#7', (string) $actions['delete']['confirm']['message']);
    }

    public function testRowsWithoutAnIdAreLeftAlone(): void
    {
        $source = ['data' => ['items' => [['banner_name' => 'orphan']]]];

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
