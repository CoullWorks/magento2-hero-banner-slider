<?php
/**
 *   @author     danrcoull <ttechitsolutions@gmail.com>
 *   @copyright  27/01/2020, 19:29 danrcoull
 *   @version   1.0.0
 *
 */

declare(strict_types=1);

namespace CoullWorks\BannerSlider\Controller\Adminhtml\Upload;

use Magento\Backend\App\Action\Context;
use Magento\Catalog\Model\ImageUploader;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Controller\ResultInterface;

/**
 * Class Image
 * @package CoullWorks\BannerSlider\Controller\Adminhtml\Upload
 */
class Image extends \Magento\Backend\App\Action implements HttpPostActionInterface
{
    /**
     * Authorization level for this action: uploading is part of saving a banner.
     */
    public const ADMIN_RESOURCE = 'CoullWorks_BannerSlider::Banners_save';

    /**
     * Upload field names the form is allowed to post files under.
     */
    private const ALLOWED_FIELDS = ['banner_image', 'banner_image_mobile'];

    /**
     * Image uploader (CoullWorks\BannerSlider\Model\ImageUpload virtual type, see etc/di.xml)
     *
     * @var ImageUploader
     */
    private $imageUploader;

    /**
     * @param Context $context
     * @param ImageUploader $imageUploader
     */
    public function __construct(
        Context $context,
        ImageUploader $imageUploader
    ) {
        parent::__construct($context);
        $this->imageUploader = $imageUploader;
    }

    /**
     * Upload file controller action
     *
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        $requested = $this->getRequest()->getParam('param_name', 'banner_image');
        $imageId = is_string($requested) && in_array($requested, self::ALLOWED_FIELDS, true)
            ? $requested
            : 'banner_image';

        try {
            $result = $this->imageUploader->saveFileToTmpDir($imageId);
        } catch (\Exception $e) {
            $result = ['error' => $e->getMessage(), 'errorcode' => $e->getCode()];
        }
        return $this->resultFactory->create(ResultFactory::TYPE_JSON)->setData($result);
    }
}
