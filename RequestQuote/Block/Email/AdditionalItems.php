<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\Block\Email;

use Magento\Framework\View\Element\Template\Context;

/**
 */
class AdditionalItems extends \Magento\Framework\View\Element\Template
{

    /**
     * @param Context $context
     * @param array $data
     */
    public function __construct(
        Context $context,
        array $data = [],
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns Request Items.
     */
    public function getAdditionalItems()
    {
        $items = $this->getData('additional_items');

        if ($items !== null) {
            return $items;
        }

        return [];
    }
}
