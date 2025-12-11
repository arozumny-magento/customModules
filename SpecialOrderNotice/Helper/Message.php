<?php

namespace Trellis\SpecialOrderNotice\Helper;

use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\Http\Context as HttpContext;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;

class Message extends AbstractHelper
{
    const CONTEXT_CUSTOMER_ID = 'customer_id';

    /**
     * @var CustomerRepositoryInterface
     */
    protected CustomerRepositoryInterface $customerRepository;

    /**
     * @var HttpContext
     */
    protected HttpContext $httpContext;

    /**
     * @var StoreManagerInterface
     */
    protected StoreManagerInterface $storeManager;

    /**
     * @var ScopeConfigInterface
     */
    protected ScopeConfigInterface $storeConfig;

    /**
     * @param Context $context
     * @param CustomerRepositoryInterface $customerRepository
     * @param HttpContext $httpContext
     * @param StoreManagerInterface $storeManager
     * @param ScopeConfigInterface $storeConfig
     */
    public function __construct(
        Context $context,
        CustomerRepositoryInterface $customerRepository,
        HttpContext $httpContext,
        StoreManagerInterface $storeManager,
        ScopeConfigInterface $storeConfig,
    ){
        parent::__construct($context);

        $this->customerRepository = $customerRepository;
        $this->httpContext = $httpContext;
        $this->storeManager = $storeManager;
        $this->storeConfig = $storeConfig;
    }

    /**
     * @return mixed|string
     */
    public function getStoreLongMessage()
    {
        if ($this->isCustomerLoggedIn()) {
            return $this->getStoreLongMessageFromConfig();
        }

        return '';
    }

    /**
     * @return mixed
     */
    public function getStoreLongMessageFromConfig()
    {
        return $this->storeConfig->getValue('wen_customer_messaging/special_order_notice/long', 'store', $this->getStoreViewCode());
    }

    /**
     * @return mixed|string
     */
    public function getStoreShortMessage()
    {
        if ($this->isCustomerLoggedIn()) {
            return $this->getStoreShortMessageFromConfig();
        }

        return '';
    }

    /**
     * @return mixed
     */
    protected function getStoreShortMessageFromConfig()
    {
        return $this->storeConfig->getValue('wen_customer_messaging/special_order_notice/short', 'store', $this->getStoreViewCode());
    }

    /**
     * @return bool
     */
    protected function isCustomerLoggedIn()
    {
        return (!empty($this->getLoggedInCustomerId()));
    }

    /**
     * @return mixed|null
     */
    protected function getLoggedInCustomerId()
    {
        return $this->httpContext->getValue(self::CONTEXT_CUSTOMER_ID);
    }

    /**
     * @return string
     */
    protected function getStoreViewCode()
    {
        // if the customer is logged in, get the logged-in customer's store code
        if ($this->isCustomerLoggedIn()) {
            try {
                $loggedInCustomer = $this->customerRepository->getById($this->getLoggedInCustomerId());
                return $this->storeManager->getStore($loggedInCustomer->getStoreId())->getCode();
            } catch (NoSuchEntityException | LocalizedException $e) {
                // silently fail, just default to the default store if no customer found
            }
        }

        return $this->storeManager->getDefaultStoreView()->getCode();
    }
}
