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
use CoullWorks\BannerSlider\Model\WritableFields;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;

/**
 * Class Save
 * @package CoullWorks\BannerSlider\Controller\Adminhtml\BannerSlider
 *
 * @method \Magento\Framework\App\Request\Http getRequest()
 */
class Save extends \Magento\Backend\App\Action implements HttpPostActionInterface
{

    /**
     * Authorization level for this action.
     */
    public const ADMIN_RESOURCE = 'CoullWorks_BannerSlider::BannerSlider_save';

    /**
     * Data persistor key used to restore the submitted form after a failed save.
     */
    public const PERSISTOR_KEY = 'coullworks_banner_slider_bannerslider';

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param DataPersistorInterface $dataPersistor
     * @param BannerSliderFactory $bannerSliderFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        private readonly DataPersistorInterface $dataPersistor,
        private readonly BannerSliderFactory $bannerSliderFactory
    ) {
        parent::__construct($context);
    }

    /**
     * Save action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute(): \Magento\Framework\Controller\ResultInterface
    {
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();

        if ($data) {
            $id = $this->getRequest()->getParam('bannerslider_id');
            $data = WritableFields::filter(is_array($data) ? $data : [], WritableFields::BANNER_SLIDERS);
            $data['slides'] = json_encode($data['slides'] ?? []);
            if ($id) {
                $data['bannerslider_id'] = $id;
            }
            $model = $this->bannerSliderFactory->create();
            if ($id) {
                $model->load(\CoullWorks\BannerSlider\Model\RequestId::from($id));
            }
            if (!$model->getId() && $id) {
                $this->messageManager->addErrorMessage(__('This banner slider no longer exists.'));
                return $resultRedirect->setPath('*/*/');
            }

            $model->setData($data);

            try {
                $model->save();
                $this->messageManager->addSuccessMessage(__('You saved the banner slider.'));
                $this->dataPersistor->clear(self::PERSISTOR_KEY);

                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['bannerslider_id' => $model->getId()]);
                }
                return $resultRedirect->setPath('*/*/');
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage(
                    $e,
                    __('Something went wrong while saving the banner slider.')
                );
            }

            $this->dataPersistor->set(self::PERSISTOR_KEY, $data);

            return $resultRedirect->setPath(
                '*/*/edit',
                ['bannerslider_id' => $this->getRequest()->getParam('bannerslider_id')]
            );
        }
        return $resultRedirect->setPath('*/*/');
    }
}
