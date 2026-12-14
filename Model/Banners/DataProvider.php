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
     * @var array<int|string, array<mixed>>|null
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
     * @param array<string, mixed> $meta
     * @param array<string, mixed> $data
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
     * @return array<int|string, array<mixed>>
     */
    public function getData(): array
    {
        if ($this->loadedData !== null) {
            return $this->loadedData;
        }
        $loaded = [];
        foreach ($this->collection->getItems() as $model) {
            $loaded[$model->getId()] = $this->convertValues($model, (array) $model->getData());
        }
        // Restore the form the admin submitted when the last save failed.
        $data = $this->dataPersistor->get(self::PERSISTOR_KEY);
        if (!empty($data) && is_array($data)) {
            $model = $this->collection->getNewEmptyItem();
            $model->setData($data);
            $loaded[$model->getId()] = $this->convertValues($model, (array) $model->getData());

            $this->dataPersistor->clear(self::PERSISTOR_KEY);
        }

        $this->loadedData = $loaded;

        return $this->loadedData;
    }

    /**
     * @param \Magento\Framework\DataObject $model
     * @param array<mixed> $data
     * @return array<mixed>
     */
    private function convertValues(\Magento\Framework\DataObject $model, array $data): array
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
            if (!is_string($fileName)) {
                continue;
            }
            $path = $this->_mediaDirectory->getAbsolutePath($fileName);

            if ($this->_mediaDirectory->isExist($fileName)) {
                $stat = $this->_mediaDirectory->stat($fileName);
                $mime = $this->_mime->getMimeType($path);

                $dataModel = $model instanceof \CoullWorks\BannerSlider\Model\Banners
                    ? $model->getDataModel()
                    : null;

                $data[$attribute] = [[
                    // phpcs:ignore Magento2.Functions.DiscouragedFunction
                    'name' => basename($fileName),
                    'url' => $dataModel instanceof \CoullWorks\BannerSlider\Model\Data\Banners
                        ? $dataModel->getImageUrl($attribute)
                        : false,
                    'size' => $stat['size'],
                    'type' => $mime,
                ]];
            }
        }

        return $data;
    }
}
