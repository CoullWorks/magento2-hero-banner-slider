<?php
/**
 *   @author     danrcoull <ttechitsolutions@gmail.com>
 *   @copyright  27/01/2020, 19:29 danrcoull
 *   @version   1.0.0
 *
 */

declare(strict_types=1);

namespace CoullWorks\BannerSlider\Controller\Adminhtml;

use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Request\DataPersistorInterface;

/**
 * Class BannerSlider
 * @package CoullWorks\BannerSlider\Controller\Adminhtml
 */
abstract class BannerSlider extends \Magento\Backend\App\Action
{
    /**
     * Authorization level for the index, new and edit pages of this group.
     */
    public const ADMIN_RESOURCE = 'CoullWorks_BannerSlider::top_level';

    /**
     * @var DataPersistorInterface
     */
    protected $_coreRegistry;

    /**
     * @param Context $context
     * @param DataPersistorInterface $coreRegistry
     */
    public function __construct(
        Context $context,
        DataPersistorInterface $coreRegistry
    ) {
        $this->_coreRegistry = $coreRegistry;
        parent::__construct($context);
    }

    /**
     * Init page
     *
     * @param \Magento\Backend\Model\View\Result\Page $resultPage
     * @return \Magento\Backend\Model\View\Result\Page
     */
    public function initPage($resultPage)
    {
        $resultPage->setActiveMenu(self::ADMIN_RESOURCE)
            ->addBreadcrumb((string) __('CoullWorks'), (string) __('CoullWorks'))
            ->addBreadcrumb((string) __('Banner Sliders'), (string) __('Banner Sliders'));
        return $resultPage;
    }
}
