<?php
/**
 *   @author     danrcoull <ttechitsolutions@gmail.com>
 *   @copyright  27/01/2020, 19:29 danrcoull
 *   @version   1.0.0
 *
 */

declare(strict_types=1);

namespace CoullWorks\BannerSlider\Model\Banners;

use CoullWorks\BannerSlider\Model\ResourceModel\Banners\CollectionFactory;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\File\Mime;
use Magento\Framework\Filesystem;

/**
 * Class DataProvider
 * @package CoullWorks\BannerSlider\Model\Banners
 */
class DataProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    /**
     * Data persistor key written by Controller\Adminhtml\Banners\Save after a failed save.
     */
    public const PERSISTOR_KEY = 'coullworks_banner_slider_banners';

    /**
     * @var \CoullWorks\BannerSlider\Model\ResourceModel\Banners\Collection
     */
    protected $collection;

    /**
     * @var DataPersistorInterface
     */
    protected $dataPersistor;

    /**
     * @var array|null
     */
    protected $loadedData;

    /**
     * Kept for constructor compatibility; image URLs come from the data model (see convertValues()).
     *
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $_storeManager;
    /**
     * @var Filesystem
     */
    private $_filesystem;
    /**
     * @var Mime
     */
    private $_mime;

    /**
     * @var Filesystem\Directory\WriteInterface
     */
    private $_mediaDirectory;

    /**
     * Constructor
     *
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param DataPersistorInterface $dataPersistor
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     * @param Filesystem $filesystem
     * @param Mime $mime
     * @param array $meta
     * @param array $data
     * @throws \Magento\Framework\Exception\FileSystemException
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        DataPersistorInterface $dataPersistor,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        Filesystem $filesystem,
        Mime $mime,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->dataPersistor = $dataPersistor;
        $this->_storeManager = $storeManager;
        $this->_filesystem = $filesystem;
        $this->_mime = $mime;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);

        $this->_mediaDirectory = $this->_filesystem->getDirectoryWrite(DirectoryList::MEDIA);
    }

    /**
     * Get data
     *
     * @return array
     */
    public function getData(): array
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }
        $items = $this->collection->getItems();
        foreach ($items as $model) {
            $this->loadedData[$model->getId()] = $model->getData();
            $this->loadedData[$model->getId()] = $this->convertValues($model, $this->loadedData[$model->getId()]);

        }
        // Restore the form the admin submitted when the last save failed.
        $data = $this->dataPersistor->get(self::PERSISTOR_KEY);
        if (!empty($data) && is_array($data)) {
            $model = $this->collection->getNewEmptyItem();
            $model->setData($data);
            $this->loadedData[$model->getId()] = $model->getData();
            $this->loadedData[$model->getId()] = $this->convertValues($model, $this->loadedData[$model->getId()]);

            $this->dataPersistor->clear(self::PERSISTOR_KEY);
        }

        return $this->loadedData ?? [];
    }

    /**
     * @param \CoullWorks\BannerSlider\Model\Banners $model
     * @param array $data
     * @return array
     */
    private function convertValues($model, array $data): array
    {
        $imageAttributes = [
            'banner_image_mobile',
            'banner_image'
        ];

        foreach ($imageAttributes as $attribute) {

            if (!isset($data[$attribute])) {
                continue;
            }

            unset($data[$attribute]);

            $fileName = $model->getData($attribute);
            $path = $this->_mediaDirectory->getAbsolutePath($fileName);


            if ($this->_mediaDirectory->isExist($fileName)) {

                $stat = $this->_mediaDirectory->stat($fileName);
                $mime = $this->_mime->getMimeType($path);

                // phpcs:ignore Magento2.Functions.DiscouragedFunction
                $data[$attribute][0]['name'] = basename($fileName);

                $data[$attribute][0]['url'] = $model->getDataModel()->getImageUrl($attribute);

                $data[$attribute][0]['size'] = isset($stat) ? $stat['size'] : 0;
                $data[$attribute][0]['type'] = $mime;
            }
        }

        return $data;
    }
}
