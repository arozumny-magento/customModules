<?php

namespace Trellis\SpecialOrderNotice\Model;

use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Quote\Api\CartItemRepositoryInterface as QuoteItemRepository;
use Trellis\SpecialOrderNotice\Helper\Message as MessageHelper;

class DefaultConfigProvider implements ConfigProviderInterface
{
    /**
     * @var CheckoutSession
     */
    protected $checkoutSession;

    /**
     * @var QuoteItemRepository
     */
    protected $quoteItemRepository;

    /**
     * @var MessageHelper
     */
    protected MessageHelper $messageHelper;

    /**
     * @param CheckoutSession $checkoutSession
     * @param QuoteItemRepository $quoteItemRepository
     * @param MessageHelper $messageHelper
     */
    public function __construct(
        CheckoutSession $checkoutSession,
        QuoteItemRepository $quoteItemRepository,
        MessageHelper $messageHelper
    ) {
        $this->checkoutSession = $checkoutSession;
        $this->quoteItemRepository = $quoteItemRepository;
        $this->messageHelper = $messageHelper;
    }

    /**
     * @inheritdoc
     */
    public function getConfig()
    {
        $config = [
            'orderNotices' => $this->getOrderNotices($this->getQuoteItemData()),
        ];
        return $config;
    }

    /**
     * Retrieve quote item data
     *
     * @return array
     */
    private function getQuoteItemData()
    {
        $quoteItemData = [];
        $quoteId = $this->checkoutSession->getQuote()->getId();
        if ($quoteId) {
            $quoteItems = $this->quoteItemRepository->getList($quoteId);
            foreach ($quoteItems as $index => $quoteItem) {
                $quoteItemData[$index] = $quoteItem->toArray();
                $quoteItemData[$index]['special_order'] = $quoteItem->getProduct()->getDataByKey('special_order');
            }
        }
        return $quoteItemData;
    }

    private function getOrderNotices(array $quoteItemData): array
    {
        $notices = [];
        if ($quoteItemData) {
            foreach ($quoteItemData as $item) {
                if ($item['special_order']) {
                    $notices[$item['item_id']] = $this->messageHelper->getStoreShortMessage();
                }
            }
        }

        return $notices;
    }
}
