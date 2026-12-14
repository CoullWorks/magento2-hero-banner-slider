<?php
/**
 *   @author     danrcoull <ttechitsolutions@gmail.com>
 *   @copyright  27/01/2020, 19:29 danrcoull
 *   @version   1.0.0
 *
 */

declare(strict_types=1);

namespace CoullWorks\BannerSlider\Model\Data;

use CoullWorks\BannerSlider\Api\Data\BannersInterface;
use Magento\Framework\Api\AttributeValueFactory;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Class Banners
 * @package CoullWorks\BannerSlider\Model\Data
 */
class Banners extends \Magento\Framework\Api\AbstractExtensibleObject implements BannersInterface
{
    use TypedValues;

    /**
     * @var StoreManagerInterface
     */
    private $_storeManager;

    /**
     * @param StoreManagerInterface $storeManager
     * @param \Magento\Framework\Api\ExtensionAttributesFactory $extensionFactory
     * @param \Magento\Framework\Api\AttributeValueFactory $attributeValueFactory
     * @param array<string, mixed> $data
     */
    public function __construct(
        StoreManagerInterface $storeManager,
        \Magento\Framework\Api\ExtensionAttributesFactory $extensionFactory,
        \Magento\Framework\Api\AttributeValueFactory $attributeValueFactory,
        array $data = []
    ) {
        parent::__construct($extensionFactory, $attributeValueFactory, $data);

        $this->_storeManager = $storeManager;
    }

    /**
     * Get banners_id
     * @return string|null
     */
    public function getBannersId()
    {
        return $this->stringValue(self::BANNERS_ID);
    }

    /**
     * Set banners_id
     * @param string $bannersId
     * @return \CoullWorks\BannerSlider\Api\Data\BannersInterface
     */
    public function setBannersId($bannersId)
    {
        return $this->setData(self::BANNERS_ID, $bannersId);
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
     * @param string $bannerEnabled
     * @return \CoullWorks\BannerSlider\Api\Data\BannersInterface
     */
    public function setEnabled($bannerEnabled)
    {
        return $this->setData(self::ENABLED, $bannerEnabled);
    }

    /**
     * Get banner_name
     * @return string|null
     */
    public function getBannerName()
    {
        return $this->stringValue(self::BANNER_NAME);
    }

    /**
     * Set banner_name
     * @param string $bannerName
     * @return \CoullWorks\BannerSlider\Api\Data\BannersInterface
     */
    public function setBannerName($bannerName)
    {
        return $this->setData(self::BANNER_NAME, $bannerName);
    }

    /**
     * Retrieve existing extension attributes object or create a new one.
     * @return \CoullWorks\BannerSlider\Api\Data\BannersExtensionInterface|null
     */
    public function getExtensionAttributes()
    {
        $extension = $this->_getExtensionAttributes();

        return $extension instanceof \CoullWorks\BannerSlider\Api\Data\BannersExtensionInterface ? $extension : null;
    }

    /**
     * Set an extension attributes object.
     * @param \CoullWorks\BannerSlider\Api\Data\BannersExtensionInterface $extensionAttributes
     * @return $this
     */
    public function setExtensionAttributes(
        \CoullWorks\BannerSlider\Api\Data\BannersExtensionInterface $extensionAttributes
    ) {
        return $this->_setExtensionAttributes($extensionAttributes);
    }

    /**
     * Get show_banner_overlay
     * @return string|null
     */
    public function getShowBannerOverlay()
    {
        return $this->stringValue(self::SHOW_BANNER_OVERLAY);
    }

    /**
     * Set show_banner_overlay
     * @param string $showBannerOverlay
     * @return \CoullWorks\BannerSlider\Api\Data\BannersInterface
     */
    public function setShowBannerOverlay($showBannerOverlay)
    {
        return $this->setData(self::SHOW_BANNER_OVERLAY, $showBannerOverlay);
    }

    /**
     * Get banner_overlay_content
     * @return string|null
     */
    public function getBannerOverlayContent()
    {
        return $this->stringValue(self::BANNER_OVERLAY_CONTENT);
    }

    /**
     * Set banner_overlay_content
     * @param string $bannerOverlayContent
     * @return \CoullWorks\BannerSlider\Api\Data\BannersInterface
     */
    public function setBannerOverlayContent($bannerOverlayContent)
    {
        return $this->setData(self::BANNER_OVERLAY_CONTENT, $bannerOverlayContent);
    }

    /**
     * Get banner_image
     * @return string|null
     */
    public function getBannerImage()
    {
        return $this->stringValue(self::BANNER_IMAGE);
    }

    /**
     * Set banner_image
     * @param string $bannerImage
     * @return \CoullWorks\BannerSlider\Api\Data\BannersInterface
     */
    public function setBannerImage($bannerImage)
    {
        return $this->setData(self::BANNER_IMAGE, $bannerImage);
    }

    /**
     * Get banner_image_mobile
     * @return string|null
     */
    public function getBannerImageMobile()
    {
        return $this->stringValue(self::BANNER_IMAGE_MOBILE);
    }

    /**
     * Set banner_image_mobile
     * @param string $bannerImageMobile
     * @return \CoullWorks\BannerSlider\Api\Data\BannersInterface
     */
    public function setBannerImageMobile($bannerImageMobile)
    {
        return $this->setData(self::BANNER_IMAGE_MOBILE, $bannerImageMobile);
    }

    /**
     * @param string $attributeCode
     * @return bool|string
     * @throws NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getImageUrl($attributeCode = 'banner_image')
    {
        $url = false;
        $image = $this->_get($attributeCode);
        if ($image) {
            if (is_string($image)) {
                $store = $this->_storeManager->getStore();
                $isRelativeUrl = substr($image, 0, 1) === '/';

                $mediaBaseUrl = $store->getBaseUrl(
                    \Magento\Framework\UrlInterface::URL_TYPE_MEDIA
                );

                if ($isRelativeUrl) {
                    $url = $image;
                } else {
                    $url = $mediaBaseUrl
                        . $image;
                }
            } else {
                throw new \Magento\Framework\Exception\LocalizedException(
                    __('Something went wrong while getting the image url.')
                );
            }
        }
        return $url;
    }

    /**
     * Get banner_link
     * @return string|null
     */
    public function getBannerLink()
    {
        return $this->stringValue(self::BANNER_LINK);
    }

    /**
     * Set banner_link
     * @param $bannerLink
     * @return \CoullWorks\BannerSlider\Api\Data\BannersInterface
     */
    public function setBannerLink($bannerLink)
    {
        return $this->setData(self::BANNER_LINK, $bannerLink);
    }
}
