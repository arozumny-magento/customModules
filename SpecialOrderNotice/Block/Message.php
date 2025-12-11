<?php

namespace Trellis\SpecialOrderNotice\Block;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\Data\ProductInterfaceFactory;
use Magento\Catalog\Model\Product;
use Magento\Checkout\Block\Cart\Additional\Info as AdditionalBlockInfo;
use Magento\Framework\Exception\LocalizedException;
use Hyva\Theme\ViewModel\ProductPage;
use Trellis\SpecialOrderNotice\Helper\Message as MessageHelper;

class Message extends Template
{
    /**
     * @var ProductInterface|null
     */
    protected $product = null;

    /**
     * @var ProductInterfaceFactory
     */
    protected $productFactory;

    /**
     * @var MessageHelper
     */
    protected MessageHelper $messageHelper;

    /**
     * @var ProductPage
     */
    protected ProductPage $productPage;

    /**
     * @param Template\Context $context
     * @param ProductInterfaceFactory $productFactory
     * @param MessageHelper $messageHelper
     * @param ProductPage $productPage
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        ProductInterfaceFactory $productFactory,
        MessageHelper $messageHelper,
        ProductPage $productPage,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->productFactory = $productFactory;
        $this->messageHelper = $messageHelper;
        $this->productPage = $productPage;
    }

    /**
     * @return bool
     */
    public function showMessage()
    {
        $currentProduct = $this->getProduct();

        if ($currentProduct->getDataByKey('special_order')) {
            return true;
        }

        return false;
    }

    /**
     * @return mixed
     */
    public function getStoreLongMessage()
    {
        return $this->messageHelper->getStoreLongMessage();
    }

    /**
     * @return ProductInterface|Product|null
     */
    protected function getProduct()
    {
        if($this->getData('product')) {
            $this->product = $this->getData('product');
        } else {
            $this->product = $this->productPage->getProduct();
        }

        if (is_null($this->product)) {
            try {
                $layout = $this->getLayout();
            } catch (LocalizedException $e) {
                $this->product = $this->productFactory->create();
                return $this->product;
            }
            /** @var AdditionalBlockInfo $block */
            $block = $layout->getBlock('additional.product.info');
            if ($block instanceof AdditionalBlockInfo) {
                $item = $block->getItem();
                $this->product = $item->getProduct();
            }
        }
        return $this->product;
    }
}
