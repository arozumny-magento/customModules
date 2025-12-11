<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\PricingDisclaimer\Helper;

use Magento\Customer\Model\SessionFactory as CustomerSession;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;

class Message extends AbstractHelper
{
    /**
     * @var CustomerSession
     */
    protected CustomerSession $customerSession;

    /**
     * @var ScopeConfigInterface
     */
    protected ScopeConfigInterface $storeConfig;

    /**
     * @param Context $context
     * @param CustomerSession $customerSession
     * @param ScopeConfigInterface $storeConfig
     */
    public function __construct(
        Context              $context,
        CustomerSession      $customerSession,
        ScopeConfigInterface $storeConfig,
    )
    {
        parent::__construct($context);
        $this->customerSession = $customerSession;
        $this->storeConfig = $storeConfig;
    }

    /**
     * @return mixed
     */
    public function getDisclaimerMessage()
    {
        return $this->storeConfig->getValue('wen_customer_messaging/pricing_disclaimer/message', 'store', $this->getStoreViewCode());
    }

    /**
     * @return string
     */
    protected function getStoreViewCode(): string
    {
        return $this->customerSession->create()->getCustomer()->getStore()->getCode();
    }
}
