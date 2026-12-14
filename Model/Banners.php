<?php
/**
 *   @author     danrcoull <ttechitsolutions@gmail.com>
 *   @copyright  27/01/2020, 19:29 danrcoull
 *   @version   1.0.0
 *
 */

declare(strict_types=1);

namespace CoullWorks\BannerSlider\Model;

use CoullWorks\BannerSlider\Api\Data\BannersInterface;
use Magento\Framework\Api\DataObjectHelper;
use Magento\Framework\DataObject\IdentityInterface;
use CoullWorks\BannerSlider\Api\Data\BannersInterfaceFactory;

/**
 * Class Banners
 * @package CoullWorks\BannerSlider\Model
 */
class Banners extends \Magento\Framework\Model\AbstractModel implements IdentityInterface
{

    /**
     * @var DataObjectHelper
     */
    protected $dataObjectHelper;

    /**
     * @var BannersInterfaceFactory
     */
    protected $bannersDataFactory;

    protected $_eventPrefix = 'coullworks_banner_slider_banners';

    /**
     * @param \Magento\Framework\Model\Context $context
     * @param \Magento\Framework\Registry $registry
     * @param BannersInterfaceFactory $bannersDataFactory
     * @param DataObjectHelper $dataObjectHelper
     * @param \CoullWorks\BannerSlider\Model\ResourceModel\Banners $resource
     * @param \CoullWorks\BannerSlider\Model\ResourceModel\Banners\Collection $resourceCollection
     * @param array<string, mixed> $data
     */
    public function __construct(
        \Magento\Framework\Model\Context $context,
        \Magento\Framework\Registry $registry,
        BannersInterfaceFactory $bannersDataFactory,
        DataObjectHelper $dataObjectHelper,
        \CoullWorks\BannerSlider\Model\ResourceModel\Banners $resource,
        \CoullWorks\BannerSlider\Model\ResourceModel\Banners\Collection $resourceCollection,
        array $data = []
    ) {
        $this->bannersDataFactory = $bannersDataFactory;
        $this->dataObjectHelper = $dataObjectHelper;
        parent::__construct($context, $registry, $resource, $resourceCollection, $data);
    }

    /**
     * Retrieve banners model with banners data
     * @return BannersInterface
     */
    public function getDataModel()
    {
        $bannersData = (array) $this->getData();

        $bannersDataObject = $this->bannersDataFactory->create();
        $this->dataObjectHelper->populateWithArray(
            $bannersDataObject,
            $bannersData,
            BannersInterface::class
        );

        return $bannersDataObject;
    }

    /**
     * Cache tags that page cache entries showing this banner carry, so saving or
     * deleting a banner refreshes every hero and slider that displays it.
     *
     * @return string[]
     */
    public function getIdentities()
    {
        return [
            sprintf('%s_%s', \CoullWorks\BannerSlider\Block\Widget\BannerSlider::BANNER_CACHE_TAG, $this->idString()),
            sprintf('%s_%s', \CoullWorks\BannerSlider\Block\Widget\HeroBanner::CACHE_TAG, $this->idString()),
        ];
    }

    /**
     * The entity id as a string, empty for a model that has not been saved.
     *
     * @return string
     */
    private function idString(): string
    {
        $id = $this->getId();

        return is_scalar($id) ? (string) $id : '';
    }
}
