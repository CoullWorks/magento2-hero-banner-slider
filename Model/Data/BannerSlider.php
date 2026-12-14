<?php
/**
 *   @author     danrcoull <ttechitsolutions@gmail.com>
 *   @copyright  27/01/2020, 19:29 danrcoull
 *   @version   1.0.0
 *
 */

declare(strict_types=1);

namespace CoullWorks\BannerSlider\Model\Data;

use CoullWorks\BannerSlider\Api\Data\BannerSliderInterface;

/**
 * Class BannerSlider
 * @package CoullWorks\BannerSlider\Model\Data
 */
class BannerSlider extends \Magento\Framework\Api\AbstractExtensibleObject implements BannerSliderInterface
{
    use TypedValues;

    /**
     * Get bannerslider_id
     * @return string|null
     */
    public function getBannersliderId()
    {
        return $this->stringValue(self::BANNERSLIDER_ID);
    }

    /**
     * Set bannerslider_id
     * @param string $bannersliderId
     * @return \CoullWorks\BannerSlider\Api\Data\BannerSliderInterface
     */
    public function setBannersliderId($bannersliderId)
    {
        return $this->setData(self::BANNERSLIDER_ID, $bannersliderId);
    }

    /**
     * Get enabled
     * @return boolean|null
     */
    public function getEnabled()
    {
        return $this->boolValue(self::ENABLED);
    }

    /**
     * Set enabled
     * @param string $bannerSliderEnabled
     * @return \CoullWorks\BannerSlider\Api\Data\BannerSliderInterface
     */
    public function setEnabled($bannerSliderEnabled)
    {
        return $this->setData(self::ENABLED, $bannerSliderEnabled);
    }

    /**
     * Get slider_name
     * @return string|null
     */
    public function getSliderName()
    {
        return $this->stringValue(self::SLIDER_NAME);
    }

    /**
     * Set slider_name
     * @param string $sliderName
     * @return \CoullWorks\BannerSlider\Api\Data\BannerSliderInterface
     */
    public function setSliderName($sliderName)
    {
        return $this->setData(self::SLIDER_NAME, $sliderName);
    }

    /**
     * Retrieve existing extension attributes object or create a new one.
     * @return \CoullWorks\BannerSlider\Api\Data\BannerSliderExtensionInterface|null
     */
    public function getExtensionAttributes()
    {
        $extension = $this->_getExtensionAttributes();

        return $extension instanceof \CoullWorks\BannerSlider\Api\Data\BannerSliderExtensionInterface ? $extension : null;
    }

    /**
     * Set an extension attributes object.
     * @param \CoullWorks\BannerSlider\Api\Data\BannerSliderExtensionInterface $extensionAttributes
     * @return $this
     */
    public function setExtensionAttributes(
        \CoullWorks\BannerSlider\Api\Data\BannerSliderExtensionInterface $extensionAttributes
    ) {
        return $this->_setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get slides
     * @return string|null
     */
    public function getSlides()
    {
        return $this->stringValue(self::SLIDES);
    }

    /**
     * Set slides
     * @param string $slides
     * @return \CoullWorks\BannerSlider\Api\Data\BannerSliderInterface
     */
    public function setSlides($slides)
    {
        return $this->setData(self::SLIDES, $slides);
    }
}
