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

/**
 * Class InlineEdit
 * @package CoullWorks\BannerSlider\Controller\Adminhtml\BannerSlider
 */
class InlineEdit extends \Magento\Backend\App\Action implements HttpPostActionInterface
{

    /**
     * Authorization level for this action.
     */
    public const ADMIN_RESOURCE = 'CoullWorks_BannerSlider::BannerSlider_update';

    /**
     * @var \Magento\Framework\Controller\Result\JsonFactory
     */
    protected $jsonFactory;

    /**
     * @var BannerSliderFactory
     */
    private $bannerSliderFactory;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\Controller\Result\JsonFactory $jsonFactory
     * @param BannerSliderFactory $bannerSliderFactory
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Controller\Result\JsonFactory $jsonFactory,
        BannerSliderFactory $bannerSliderFactory
    ) {
        parent::__construct($context);
        $this->jsonFactory = $jsonFactory;
        $this->bannerSliderFactory = $bannerSliderFactory;
    }

    /**
     * Inline edit action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute(): \Magento\Framework\Controller\ResultInterface
    {
        /** @var \Magento\Framework\Controller\Result\Json $resultJson */
        $resultJson = $this->jsonFactory->create();
        $error = false;
        $messages = [];

        if ($this->getRequest()->getParam('isAjax')) {
            $postItems = $this->getRequest()->getParam('items', []);
            if (!is_array($postItems) || !count($postItems)) {
                $messages[] = __('Please correct the data sent.');
                $error = true;
            } else {
                foreach (array_keys($postItems) as $modelid) {
                    /** @var \CoullWorks\BannerSlider\Model\BannerSlider $model */
                    $model = $this->bannerSliderFactory->create()->load(\CoullWorks\BannerSlider\Model\RequestId::from($modelid));
                    if (!$model->getId()) {
                        $messages[] = __('[Banner slider ID: %1] This banner slider no longer exists.', $modelid);
                        $error = true;
                        continue;
                    }
                    try {
                        $changes = WritableFields::filter((array)$postItems[$modelid], WritableFields::BANNER_SLIDERS);
                        $model->setData(array_merge((array) $model->getData(), $changes));
                        $model->save();
                    } catch (\Exception $e) {
                        $messages[] = __('[Banner slider ID: %1] %2', $modelid, $e->getMessage());
                        $error = true;
                    }
                }
            }
        }

        return $resultJson->setData([
            'messages' => $messages,
            'error' => $error
        ]);
    }
}
