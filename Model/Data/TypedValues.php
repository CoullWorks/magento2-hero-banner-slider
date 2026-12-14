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

namespace CoullWorks\BannerSlider\Model\Data;

/**
 * Typed reads of the data array, for the scalar getters of the data models.
 */
trait TypedValues
{
    /**
     * A stored value as a string, or null when it is unset or not a scalar.
     *
     * @param string $key
     * @return string|null
     */
    protected function stringValue(string $key): ?string
    {
        $value = $this->_get($key);

        return is_scalar($value) ? (string) $value : null;
    }

    /**
     * A stored value as a boolean, or null when it is unset.
     *
     * @param string $key
     * @return bool|null
     */
    protected function boolValue(string $key): ?bool
    {
        $value = $this->_get($key);

        return $value === null ? null : (bool) $value;
    }
}
