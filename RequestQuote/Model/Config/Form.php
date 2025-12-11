<?php
/**
 * @author Trellis Team
 * @copyright Copyright © Trellis (https://www.trellis.co)
 */

namespace Trellis\RequestQuote\Model\Config;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;

class Form
{
    public const XPATH_REQUEST_FORM_ENABLED = 'request_quote/form/enabled';
    public const XPATH_REQUEST_FORM_COPY_EMAIL_LIST = 'request_quote/form/copy_email_list';
    public const XPATH_REQUEST_FORM_CAPTCHA_ENABLED = 'request_quote/form/captcha_enabled';

    protected ScopeConfigInterface $scopeConfig;
    protected StoreManagerInterface $storeManager;

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        ScopeConfigInterface  $scopeConfig,
        StoreManagerInterface $storeManager
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->storeManager = $storeManager;
    }

    /**
     * @param $store
     * @return bool
     */
    public function formEnabled($store = null): bool
    {
        return (int)$this->scopeConfig->getValue(
            self::XPATH_REQUEST_FORM_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $store
        );
    }

    /**
     * @param $store
     * @return string
     */
    public function getCopyEmailAddressList($store = null): string
    {
        return (int)$this->scopeConfig->getValue(
            self::XPATH_REQUEST_FORM_COPY_EMAIL_LIST,
            ScopeInterface::SCOPE_STORE,
            $store
        );

    }

    /**
     * @param $store
     * @return bool
     */
    public function captchaEnabled($store = null): bool
    {
        return (int)$this->scopeConfig->getValue(
            self::XPATH_REQUEST_FORM_CAPTCHA_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $store
        );
    }
}
