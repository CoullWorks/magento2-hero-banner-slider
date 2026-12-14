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

namespace CoullWorks\BannerSlider\Model;

/**
 * Allow-lists of the columns the admin Save and InlineEdit actions may write,
 * so an extra key in a crafted POST never reaches the model.
 */
final class WritableFields
{
    /** Writable columns of coullworks_banner_slider_banners, without the primary key. */
    public const BANNERS = [
        'enabled',
        'banner_name',
        'show_banner_overlay',
        'banner_overlay_content',
        'banner_image',
        'banner_image_mobile',
        'banner_link',
    ];

    /** Writable columns of coullworks_banner_slider_bannerslider, without the primary key. */
    public const BANNER_SLIDERS = [
        'enabled',
        'slider_name',
        'slides',
    ];

    /**
     * Keep only the allow-listed keys of the submitted data.
     *
     * @param array<array-key, mixed> $data
     * @param list<string> $allowed
     * @return array<string, mixed>
     */
    public static function filter(array $data, array $allowed): array
    {
        return array_intersect_key($data, array_flip($allowed));
    }
}
