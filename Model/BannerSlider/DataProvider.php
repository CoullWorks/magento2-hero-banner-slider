<?php
/**
 *   @author     danrcoull <ttechitsolutions@gmail.com>
 *   @copyright  27/01/2020, 19:29 danrcoull
 *   @version   1.0.0
 *
 */

declare(strict_types=1);

namespace CoullWorks\BannerSlider\Model\BannerSlider;

use CoullWorks\BannerSlider\Model\ResourceModel\BannerSlider\CollectionFactory;
use Magento\Framework\App\Request\DataPersistorInterface;

/**
 * Class DataProvider
 * @package CoullWorks\BannerSlider\Model\BannerSlider
 */
class DataProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    /**
     * Data persistor key written by Controller\Adminhtml\BannerSlider\Save after a failed save.
     */
    public const PERSISTOR_KEY = 'coullworks_banner_slider_bannerslider';

    /**
     * @var \CoullWorks\BannerSlider\Model\ResourceModel\BannerSlider\Collection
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
     * Constructor
     *
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param DataPersistorInterface $dataPersistor
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        DataPersistorInterface $dataPersistor,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->dataPersistor = $dataPersistor;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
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
            $this->loadedData[$model->getId()]['slides'] = $this->decodeSlides($model->getSlides());
        }

        // Restore the form the admin submitted when the last save failed.
        $data = $this->dataPersistor->get(self::PERSISTOR_KEY);
        if (!empty($data) && is_array($data)) {
            $model = $this->collection->getNewEmptyItem();
            $model->setData($data);
            $this->loadedData[$model->getId()] = $model->getData();
            $this->loadedData[$model->getId()]['slides'] = $this->decodeSlides($model->getSlides());

            $this->dataPersistor->clear(self::PERSISTOR_KEY);
        }

        return $this->loadedData ?? [];
    }

    /**
     * Null-safe decode of the stored slides JSON.
     *
     * @param mixed $slides
     * @return array
     */
    private function decodeSlides($slides): array
    {
        if (!is_string($slides) || $slides === '') {
            return [];
        }
        return json_decode($slides, true) ?? [];
    }
}
