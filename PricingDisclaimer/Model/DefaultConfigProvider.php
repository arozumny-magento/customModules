<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\PricingDisclaimer\Model;

use Magento\Checkout\Model\ConfigProviderInterface;
use Trellis\PricingDisclaimer\Helper\Message as MessageHelper;

class DefaultConfigProvider implements ConfigProviderInterface
{
    /**
     * @var MessageHelper
     */
    protected MessageHelper $messageHelper;

    /**
     * @param MessageHelper $messageHelper
     */
    public function __construct(
        MessageHelper       $messageHelper
    ) {
        $this->messageHelper = $messageHelper;
    }

    /**
     * @inheritdoc
     */
    public function getConfig()
    {
        $config = [
            'pricingDisclaimer' => $this->messageHelper->getDisclaimerMessage(),
        ];
        return $config;
    }
}
