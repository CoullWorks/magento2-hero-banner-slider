<?php
/**
 *   @author     danrcoull <ttechitsolutions@gmail.com>
 *   @copyright  27/01/2020, 19:29 danrcoull
 *   @version   1.0.0
 *
 */

declare(strict_types=1);

namespace CoullWorks\BannerSlider\Controller\Adminhtml\Banners;

use CoullWorks\BannerSlider\Model\BannersFactory;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\View\Result\PageFactory;

/**
 * Class Edit
 * @package CoullWorks\BannerSlider\Controller\Adminhtml\Banners
 */
class Edit extends \CoullWorks\BannerSlider\Controller\Adminhtml\Banners
{

    /**
     * Authorization level for this action.
     */
    public const ADMIN_RESOURCE = 'CoullWorks_BannerSlider::Banners_view';

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var BannersFactory
     */
    private $bannersFactory;

    /**
     * @param Context $context
     * @param DataPersistorInterface $coreRegistry
     * @param PageFactory $resultPageFactory
     * @param BannersFactory $bannersFactory
     */
    public function __construct(
        Context $context,
        DataPersistorInterface $coreRegistry,
        PageFactory $resultPageFactory,
        BannersFactory $bannersFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->bannersFactory = $bannersFactory;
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
        $id = $this->getRequest()->getParam('banners_id');
        $model = $this->bannersFactory->create();

        // 2. Initial checking
        if ($id) {
            $model->load(\CoullWorks\BannerSlider\Model\RequestId::from($id));
            if (!$model->getId()) {
                $this->messageManager->addErrorMessage(__('This banner no longer exists.'));
                /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
        }

        // 3. Build edit form
        /** @var \Magento\Backend\Model\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $this->initPage($resultPage)->addBreadcrumb(
            $id ? (string) __('Edit Banners') : (string) __('New Banner'),
            $id ? (string) __('Edit Banners') : (string) __('New Banner')
        );
        $resultPage->getConfig()->getTitle()->prepend((string) __('Banners'));
        $resultPage->getConfig()->getTitle()->prepend(
            $model->getId() ? (string) __('Edit Banner %1', $model->getId()) : (string) __('New Banner')
        );
        return $resultPage;
    }
}
