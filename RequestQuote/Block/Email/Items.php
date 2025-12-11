<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\Block\Email;

use Magento\Framework\View\Element\Template\Context;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;

/**
*/
class Items extends \Magento\Framework\View\Element\Template
{
    const PRODUCT_SEPARATOR  = ',';
    private CollectionFactory $collectionFactory;

    /**
     * @param CollectionFactory $collectionFactory
     * @param Context $context
     * @param array $data
     */
    public function __construct(
        Context $context,
        CollectionFactory $collectionFactory,
        array $data = [],
    ) {
        parent::__construct($context, $data);
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Returns Request Items.
     */
    public function getItems()
    {
        $items = $this->getData('items');

        if (!empty($items)) {
            return $this->getProductItems($items);
        }

        return [];
    }

    /**
     * @param $items
     * @return array|mixed
     */
    private function getProductItems($itemsData = []) {
        if (!empty($itemsData)) {
            $productSkus = [];

            foreach ($itemsData as $item) {
                $productSkus[] = $item['sku'];
            }

            if (!empty($productSkus)) {
                $collection = $this->collectionFactory->create();
                $collection->addFieldToSelect('name');
                $collection->addFieldToSelect('sku');
                $collection->addAttributeToFilter('sku', ['in' => $productSkus]);
                $items = $collection->getItems();

                foreach ($items as $item) {
                    foreach ($itemsData as $key => $val) {
                        if ($val['sku'] == $item->getSku()) {
                            $itemsData[$key]['name'] = $item->getName();
                        }
                    }
                }
            }

            return $itemsData;
        }

        return $itemsData;
    }
}
