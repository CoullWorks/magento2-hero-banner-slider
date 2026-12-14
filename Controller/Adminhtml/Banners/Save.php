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
use CoullWorks\BannerSlider\Model\WritableFields;
use Magento\Backend\App\Action\Context;
use Magento\Catalog\Model\ImageUploader;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Class Save
 *
 * @method \Magento\Framework\App\Request\Http getRequest()
 * @package CoullWorks\BannerSlider\Controller\Adminhtml\Banners
 */
class Save extends \Magento\Backend\App\Action implements HttpPostActionInterface
{

    /**
     * Authorization level for this action.
     */
    public const ADMIN_RESOURCE = 'CoullWorks_BannerSlider::Banners_save';

    /**
     * Data persistor key used to restore the submitted form after a failed save.
     */
    public const PERSISTOR_KEY = 'coullworks_banner_slider_banners';

    /**
     * Relative media directory every stored banner image path must live under.
     * Must match the basePath of the CoullWorks\BannerSlider\Model\ImageUpload virtual type in etc/di.xml.
     */
    public const IMAGE_BASE_PATH = 'banner/image/';

    /**
     * @param Context $context
     * @param DataPersistorInterface $dataPersistor
     * @param StoreManagerInterface $storeManager
     * @param BannersFactory $bannersFactory
     * @param ImageUploader $imageUpload
     */
    public function __construct(
        Context $context,
        private readonly DataPersistorInterface $dataPersistor,
        private readonly StoreManagerInterface $storeManager,
        private readonly BannersFactory $bannersFactory,
        private readonly ImageUploader $imageUpload
    ) {
        parent::__construct($context);
    }

    /**
     * Save action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function execute(): \Magento\Framework\Controller\ResultInterface
    {
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();

        if ($data) {
            $id = $this->getRequest()->getParam('banners_id');
            $data = WritableFields::filter(is_array($data) ? $data : [], WritableFields::BANNERS);
            if ($id) {
                $data['banners_id'] = $id;
            }

            $model = $this->bannersFactory->create();
            if ($id) {
                $model->load(\CoullWorks\BannerSlider\Model\RequestId::from($id));
            }
            if (!$model->getBannersId() && $id) {
                $this->messageManager->addErrorMessage(__('This banner no longer exists.'));
                return $resultRedirect->setPath('*/*/');
            }

            $mediaUrl = $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);

            $data['banner_image'] = $this->resolveImagePath(
                $data['banner_image'] ?? null,
                (string)$model->getBannerImage(),
                $mediaUrl
            );

            $data['banner_image_mobile'] = $this->resolveImagePath(
                $data['banner_image_mobile'] ?? null,
                (string)$model->getBannerImageMobile(),
                $mediaUrl
            );

            $model->setData($data);
            try {
                $model->save();
                $this->messageManager->addSuccessMessage(__('You saved the banner.'));
                $this->dataPersistor->clear(self::PERSISTOR_KEY);

                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['banners_id' => $model->getId()]);
                }
                return $resultRedirect->setPath('*/*/');
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the banner.'));
            }

            $this->dataPersistor->set(self::PERSISTOR_KEY, $data);

            return $resultRedirect->setPath('*/*/edit', ['banners_id' => $this->getRequest()->getParam('banners_id')]);
        }
        return $resultRedirect->setPath('*/*/');
    }

    /**
     * Resolve the UI-component image uploader payload to a stored relative media path.
     *
     * Handles all three cases consistently for both desktop and mobile images:
     *  (a) a newly uploaded temp file  -> move it out of tmp and store banner/image/<name>
     *  (b) an existing image kept      -> strip the media URL prefix to a clean relative path
     *  (c) no image                    -> fall back to the currently persisted value
     *
     * The relative path is always returned with no leading slash so that
     * \CoullWorks\BannerSlider\Model\Data\Banners::getImageUrl() prepends the media base URL.
     *
     * @param mixed $field The raw uploader field value from the POST payload.
     * @param string $existingImage The value currently stored on the model.
     * @param string $mediaUrl The store media base URL.
     * @return string
     */
    private function resolveImagePath(mixed $field, string $existingImage, string $mediaUrl): string
    {
        // (a) newly uploaded temp file. Passing $returnRelativePath = true returns the
        // full "banner/image/<name>" path, which also lets Magento's media-gallery
        // synchronization plugin (on the shared Catalog ImageUploader) find the moved
        // file at the correct location instead of the media root (2.4.6+).
        $upload = is_array($field) && isset($field[0]) && is_array($field[0]) ? $field[0] : [];
        $name = $upload['name'] ?? null;
        if (is_string($name) && isset($upload['tmp_name'])) {
            return ltrim($this->imageUpload->moveFileFromTmp($name, true), '/');
        }

        // (b) existing image kept unchanged. The uploader echoes the URL it was given back to us,
        // so only accept it when it still resolves to a file under our own media directory;
        // anything else (another host, a traversal, an absolute path) keeps the stored value.
        if ($name !== null && !isset($upload['tmp_name'])) {
            $rawUrl = $upload['url'] ?? '';
            $url = is_string($rawUrl) ? $rawUrl : '';
            $path = ltrim(str_replace([$mediaUrl, '/media/'], '', $url), '/');
            if ($this->isStoredImagePath($path)) {
                return $path;
            }
        }

        // (c) no image in the payload
        return ltrim($existingImage, '/');
    }

    /**
     * Whether a relative path points at a file under the module's image directory.
     *
     * @param string $path
     * @return bool
     */
    private function isStoredImagePath(string $path): bool
    {
        if ($path === '' || !str_starts_with($path, self::IMAGE_BASE_PATH)) {
            return false;
        }
        if (str_contains($path, '..') || str_contains($path, '\\') || str_contains($path, "\0")) {
            return false;
        }
        return basename($path) !== '' && !str_ends_with($path, '/');
    }
}
