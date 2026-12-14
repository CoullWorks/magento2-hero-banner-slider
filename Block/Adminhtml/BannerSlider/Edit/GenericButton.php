<?php
/**
 *   @author     danrcoull <ttechitsolutions@gmail.com>
 *   @copyright  27/01/2020, 19:29 danrcoull
 *   @version   1.0.0
 *
 */

declare(strict_types=1);

namespace CoullWorks\BannerSlider\Block\Adminhtml\BannerSlider\Edit;

use Magento\Backend\Block\Widget\Context;

/**
 * Class GenericButton
 * @package CoullWorks\BannerSlider\Block\Adminhtml\BannerSlider\Edit
 */
abstract class GenericButton
{

    /**
     * @var Context
     */
    protected $context;

    /**
     * @param \Magento\Backend\Block\Widget\Context $context
     */
    public function __construct(Context $context)
    {
        $this->context = $context;
    }

    /**
     * Return model ID
     *
     * @return int|null
     */
    public function getModelId()
    {
        $id = $this->context->getRequest()->getParam('bannerslider_id');

        return is_numeric($id) ? (int) $id : null;
    }

    /**
     * Generate url by route and parameters
     *
     * @param   string $route
     * @param   array<string, mixed> $params
     * @return  string
     */
    public function getUrl($route = '', $params = [])
    {
        return $this->context->getUrlBuilder()->getUrl($route, $params);
    }
}
