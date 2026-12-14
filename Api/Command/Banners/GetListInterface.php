<?php
/**
 *   @author     danrcoull <ttechitsolutions@gmail.com>
 *   @copyright  27/01/2020, 19:29 danrcoull
 *   @version   1.0.0
 *
 */

declare(strict_types=1);

namespace   CoullWorks\BannerSlider\Api\Command\Banners;

/**
 * Interface GetListInterface
 * @package CoullWorks\BannerSlider\Api\Command\Banners
 */
interface GetListInterface {

    /**
     * @param \Magento\Framework\Api\SearchCriteriaInterface $criteria
     * @return \CoullWorks\BannerSlider\Api\Data\BannersSearchResultsInterface
     */
    public function execute(\Magento\Framework\Api\SearchCriteriaInterface $criteria);
}
