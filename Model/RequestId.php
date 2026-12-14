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
 * Turns a raw request parameter into an entity id.
 */
class RequestId
{
    /**
     * Return the numeric value of a request parameter, or 0 when it is not numeric.
     *
     * @param mixed $value
     * @return int
     */
    public static function from(mixed $value): int
    {
        return is_numeric($value) ? (int) $value : 0;
    }
}
