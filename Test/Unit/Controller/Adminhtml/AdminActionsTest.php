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

use Magento\Framework\App\Action\HttpPostActionInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Guards the two admin-side security properties every controller must keep:
 * an ADMIN_RESOURCE that exists in etc/acl.xml and is scoped to the action,
 * and the POST-only interface on every action that changes state (Magento
 * validates the form key only on POST actions that declare it).
 */
class AdminActionsTest extends TestCase
{
    private const NAMESPACE_PREFIX = 'CoullWorks\\BannerSlider\\Controller\\Adminhtml\\';

    private const ACL_PREFIX = 'CoullWorks_BannerSlider::';

    /**
     * Every controller under Controller/Adminhtml with the resource it must
     * declare and whether it must be POST-only.
     *
     * @return array<string, array{string, string, bool}>
     */
    public static function controllerProvider(): array
    {
        return [
            'abstract BannerSlider' => ['BannerSlider', 'top_level', false],
            'abstract Banners' => ['Banners', 'top_level', false],
            'BannerSlider Index' => ['BannerSlider\\Index', 'BannerSlider_view', false],
            'BannerSlider Edit' => ['BannerSlider\\Edit', 'BannerSlider_view', false],
            'BannerSlider NewAction' => ['BannerSlider\\NewAction', 'BannerSlider_save', false],
            'BannerSlider Save' => ['BannerSlider\\Save', 'BannerSlider_save', true],
            'BannerSlider Delete' => ['BannerSlider\\Delete', 'BannerSlider_delete', true],
            'BannerSlider InlineEdit' => ['BannerSlider\\InlineEdit', 'BannerSlider_update', true],
            'Banners Index' => ['Banners\\Index', 'Banners_view', false],
            'Banners Edit' => ['Banners\\Edit', 'Banners_view', false],
            'Banners NewAction' => ['Banners\\NewAction', 'Banners_save', false],
            'Banners Save' => ['Banners\\Save', 'Banners_save', true],
            'Banners Delete' => ['Banners\\Delete', 'Banners_delete', true],
            'Banners InlineEdit' => ['Banners\\InlineEdit', 'Banners_update', true],
            'Upload Image' => ['Upload\\Image', 'Banners_save', true],
        ];
    }

    #[DataProvider('controllerProvider')]
    public function testControllerDeclaresTheExpectedAdminResource(
        string $relativeClass,
        string $resource,
        bool $postOnly
    ): void {
        $class = self::NAMESPACE_PREFIX . $relativeClass;
        self::assertTrue(class_exists($class), $class . ' does not exist');

        $reflection = new \ReflectionClass($class);
        self::assertTrue($reflection->hasConstant('ADMIN_RESOURCE'), $class . ' declares no ADMIN_RESOURCE');

        $constant = $reflection->getReflectionConstant('ADMIN_RESOURCE');
        self::assertNotFalse($constant);
        self::assertSame(
            $class,
            $constant->getDeclaringClass()->getName(),
            $class . ' inherits ADMIN_RESOURCE instead of declaring its own'
        );
        self::assertSame(self::ACL_PREFIX . $resource, $constant->getValue());
        self::assertContains($constant->getValue(), $this->aclResourceIds(), 'resource missing from etc/acl.xml');

        if ($postOnly) {
            self::assertTrue(
                is_subclass_of($class, HttpPostActionInterface::class),
                $class . ' changes state and must implement HttpPostActionInterface'
            );
        } else {
            self::assertFalse(
                is_subclass_of($class, HttpPostActionInterface::class),
                $class . ' only renders and must stay reachable by GET'
            );
        }
    }

    public function testEveryControllerFileIsCoveredByTheExpectations(): void
    {
        $expected = array_map(
            static fn (array $row): string => self::NAMESPACE_PREFIX . $row[0],
            self::controllerProvider()
        );
        sort($expected);

        $found = $this->controllerClassesOnDisk();
        sort($found);

        self::assertSame($expected, $found, 'A controller was added or removed without updating this test');
    }

    public function testEveryControllerResourceIsScopedToTheModule(): void
    {
        foreach ($this->controllerClassesOnDisk() as $class) {
            $resource = (new \ReflectionClass($class))->getConstant('ADMIN_RESOURCE');
            self::assertIsString($resource, $class);
            self::assertStringStartsWith(self::ACL_PREFIX, $resource, $class . ' borrows a resource from another module');
        }
    }

    public function testAclDeclaresTheFourVerbsForBothEntities(): void
    {
        $ids = $this->aclResourceIds();
        foreach (['BannerSlider', 'Banners'] as $entity) {
            self::assertContains(self::ACL_PREFIX . $entity, $ids);
            foreach (['save', 'delete', 'update', 'view'] as $verb) {
                self::assertContains(self::ACL_PREFIX . $entity . '_' . $verb, $ids);
            }
        }
        self::assertContains(self::ACL_PREFIX . 'top_level', $ids);
        self::assertContains(self::ACL_PREFIX . 'config_coullworks_banner_slider', $ids);
    }

    /**
     * @return string[]
     */
    private function aclResourceIds(): array
    {
        $xml = simplexml_load_file(self::moduleRoot() . '/etc/acl.xml');
        self::assertNotFalse($xml, 'etc/acl.xml is not well formed');

        $ids = [];
        foreach ($xml->xpath('//resource') ?: [] as $resource) {
            $ids[] = (string) $resource['id'];
        }

        return $ids;
    }

    /**
     * @return string[]
     */
    private function controllerClassesOnDisk(): array
    {
        $root = self::moduleRoot() . '/Controller/Adminhtml';
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        $classes = [];
        foreach ($iterator as $file) {
            if (!$file instanceof \SplFileInfo || $file->getExtension() !== 'php') {
                continue;
            }
            $relative = substr($file->getPathname(), strlen($root) + 1, -4);
            $classes[] = self::NAMESPACE_PREFIX . str_replace('/', '\\', $relative);
        }

        return $classes;
    }

    private static function moduleRoot(): string
    {
        return dirname(__DIR__, 4);
    }
}
