<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\Model\ResourceModel\RequestQuote;

use Trellis\RequestQuote\Model\NetsuiteProductOptionTypeInterface as RequestQuoteModel;
use Trellis\RequestQuote\Model\ResourceModel\NetsuiteProductOptionType as RequestQuoteResourceModel;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{

    /**
     * Define model / resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(RequestQuoteModel::class, RequestQuoteResourceModel::class);
    }
}
