<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

declare(strict_types=1);

namespace Trellis\PricingDisclaimer\ViewModel;

use Trellis\PricingDisclaimer\Helper\Message;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class PricingDisclaimer implements ArgumentInterface
{
    private Message $message;

    /**
     * @param Message $message
     */
    public function __construct(
        Message $message
    ) {
        $this->message = $message;
    }

    /**
     * @return mixed
     */
    public function getDisclaimerMessage()
    {
        return $this->message->getDisclaimerMessage();
    }
}
