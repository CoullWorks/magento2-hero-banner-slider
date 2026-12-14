<?php
/**
 *   @author     danrcoull <ttechitsolutions@gmail.com>
 *   @copyright  27/01/2020, 19:29 danrcoull
 *   @version   1.0.0
 *
 */

declare(strict_types=1);

namespace CoullWorks\BannerSlider\Controller\Adminhtml\BannerSlider;

use CoullWorks\BannerSlider\Model\BannerSliderFactory;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\View\Result\PageFactory;

/**
 * Class Edit
 * @package CoullWorks\BannerSlider\Controller\Adminhtml\BannerSlider
 */
class Edit extends \CoullWorks\BannerSlider\Controller\Adminhtml\BannerSlider
{

    /**
     * Authorization level for this action.
     */
    public const ADMIN_RESOURCE = 'CoullWorks_BannerSlider::BannerSlider_view';

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var BannerSliderFactory
     */
    private $bannerSliderFactory;

    /**
     * @param Context $context
     * @param DataPersistorInterface $coreRegistry
     * @param PageFactory $resultPageFactory
     * @param BannerSliderFactory $bannerSliderFactory
     */
    public function __construct(
        Context $context,
        DataPersistorInterface $coreRegistry,
        PageFactory $resultPageFactory,
        BannerSliderFactory $bannerSliderFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->bannerSliderFactory = $bannerSliderFactory;
        parent::__construct($context, $coreRegistry);
    }

    /**
     * Edit action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute(): \Magento\Framework\Controller\ResultInterface
    {
        // 1. Get ID and create model
        $id = $this->getRequest()->getParam('bannerslider_id');
        $model = $this->bannerSliderFactory->create();

        // 2. Initial checking
        if ($id) {
            $model->load(\CoullWorks\BannerSlider\Model\RequestId::from($id));
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This banner slider no longer exists.'));
                /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
        }

        // 3. Build edit form
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $this->initPage($resultPage)->addBreadcrumb(
            $id ? (string) __('Edit Bannerslider') : (string) __('New Banner Slider'),
            $id ? (string) __('Edit Bannerslider') : (string) __('New Banner Slider')
        );
        $resultPage->getConfig()->getTitle()->prepend((string) __('Banner Sliders'));
        $resultPage->getConfig()->getTitle()->prepend(
            $model->getId() ? (string) __('Edit Banner Slider %1', $model->getId()) : (string) __('New Banner Slider')
        );
        return $resultPage;
    }
}
