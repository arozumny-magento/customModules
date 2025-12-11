<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

interface RequestQuoteSearchResultsInterface extends SearchResultsInterface
{
    /**
     * Get post list.
     *
     * @return RequestQuoteInterface[]
     */
    public function getItems(): array;

    /**
     * Set post list.
     *
     * @param RequestQuoteInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
