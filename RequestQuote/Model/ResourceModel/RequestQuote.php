<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class RequestQuote extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('trellis_request_quote', 'request_id');
    }
}
