<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\Model;

use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Request\Http as RequestHttp;
use Magento\Framework\Message\ManagerInterface as MessageManagerInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Directory\Model\RegionFactory;
use Trellis\RequestQuote\Api\Data\RequestQuoteInterface;
use Trellis\RequestQuote\Api\RequestQuoteRepositoryInterface;
use Trellis\RequestQuote\Model\Config\Form;
use Psr\Log\LoggerInterface;

class SendMail
{
    const XML_PATH_EMAIL_SENDER_NAME = 'trans_email/ident_general/name';
    const XML_PATH_EMAIL_SENDER_EMAIL = 'trans_email/ident_general/email';
    const XML_PATH_EMAIL_FORM_TEMPLATE = 'request_quote/form/email_template';

    protected StateInterface $inlineTranslation;
    protected TransportBuilder $transportBuilder;
    protected ScopeConfigInterface $scopeConfig;
    protected LoggerInterface $logLoggerInterface;
    protected MessageManagerInterface $messageManager;
    protected StoreManagerInterface $storeManager;
    protected RequestQuoteRepositoryInterface $requestQuoteRepository;
    protected RequestHttp $request;
    protected RegionFactory $regionFactory;
    private SerializerInterface $serializer;
    private Form $configForm;

    /**
     * @param StateInterface $inlineTranslation
     * @param TransportBuilder $transportBuilder
     * @param ScopeConfigInterface $scopeConfig
     * @param LoggerInterface $loggerInterface
     * @param RequestHttp $request
     * @param SerializerInterface $serializer
     * @param StoreManagerInterface $storeManager
     * @param MessageManagerInterface $messageManager
     * @param RegionFactory $regionFactory
     * @param Form $configForm
     */
    public function __construct(
        StateInterface $inlineTranslation,
        TransportBuilder  $transportBuilder,
        ScopeConfigInterface $scopeConfig,
        LoggerInterface $loggerInterface,
        RequestHttp $request,
        SerializerInterface $serializer,
        StoreManagerInterface $storeManager,
        MessageManagerInterface $messageManager,
        RegionFactory $regionFactory,
        Form $configForm
    ) {
        $this->inlineTranslation = $inlineTranslation;
        $this->request = $request;
        $this->serializer = $serializer;
        $this->transportBuilder = $transportBuilder;
        $this->scopeConfig = $scopeConfig;
        $this->logLoggerInterface = $loggerInterface;
        $this->messageManager = $messageManager;
        $this->storeManager = $storeManager;
        $this->configForm = $configForm;
        $this->regionFactory = $regionFactory;
    }

    /**
     * @param RequestQuoteInterface $requestQuote
     * @return false|void
     */
    public function sendEmail(RequestQuoteInterface $requestQuote)
    {
        if (!$requestQuote->getEmail() || !$requestQuote->getFirstname()) {
            return false;
        }

        try {

            // Send Mail
            $this->inlineTranslation->suspend();

            $sender = [
                'name' => $this->scopeConfig->getValue(self::XML_PATH_EMAIL_SENDER_NAME, ScopeInterface::SCOPE_STORE),
                'email' => $this->scopeConfig->getValue(self::XML_PATH_EMAIL_SENDER_EMAIL, ScopeInterface::SCOPE_STORE)
            ];

            $bcc = $this->configForm->getCopyEmailAddressList() ? explode(',', $this->configForm->getCopyEmailAddressList()) : [];

            $transport = $this->transportBuilder
                ->setTemplateIdentifier($this->scopeConfig->getValue(self::XML_PATH_EMAIL_FORM_TEMPLATE, ScopeInterface::SCOPE_STORE))
                ->setTemplateOptions(
                    [
                        'area' => 'frontend',
                        'store' => $this->storeManager->getStore()->getId()
                    ]
                )
                ->setTemplateVars($this->getTemplateVars($requestQuote))
                ->setFromByScope($sender)
                ->addTo($requestQuote->getEmail(), $requestQuote->getFirstname() . ' ' . $requestQuote->getLastname())
                ->addBcc($bcc)
                ->getTransport();

            $transport->sendMessage();

            $this->inlineTranslation->resume();
            $this->messageManager->addSuccessMessage('Email sent successfully');

        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
            $this->logLoggerInterface->debug($e->getMessage());
            exit;
        }
    }

    /**
     * @param $requestQuote
     * @return array
     */
    protected function getTemplateVars(RequestQuoteInterface $requestQuote)
    {
        /**
         * Convert UTC to PST
         */
        $createdAtDate = new \DateTime($requestQuote->getCreatedAt(), new \DateTimeZone('utc'));
        $createdAtDate->setTimezone(new \DateTimeZone('America/Los_Angeles'));
        $requestDate = $createdAtDate->format('m/d/Y');
        $requestTime = $createdAtDate->format('h:ia T');

        $vars = [
            'customer' => $this->getCustomerData($requestQuote),
            'customerId' => $requestQuote->getAccountNumber() ?? null,
            'formattedCustomerInfo' => $this->getFormattedCustomreInfo($requestQuote),
            'formattedShippingAddress' => $this->getFormattedShippingAddress($requestQuote),
            'items' => $requestQuote->getCartItems() ? $this->serializer->unserialize($requestQuote->getCartItems()) : [],
            'additionalItems' => $requestQuote->getAdditionalItems() ? $this->serializer->unserialize($requestQuote->getAdditionalItems()) : [],
            'inquiryComment' => $requestQuote->getInquiryComment() ?? '',
            'request_quote_email' => $this->scopeConfig->getValue('trans_email/ident_custom1/email') ?? '',
            'requestDate' => $requestDate,
            'requestTime' => $requestTime,
        ];


        return $vars;
    }

    protected function getCustomerData(RequestQuoteInterface $requestQuote) {
        return [
            'name' => $requestQuote->getFirstname() . ' ' . $requestQuote->getLastname(),
            'email' => $requestQuote->getEmail(),
            'phone' => $requestQuote->getTelephone(),
            'company' => $requestQuote->getCompany(),
        ];
    }

    protected function getFormattedCustomreInfo(RequestQuoteInterface $requestQuote) {
        return
            '<p>' . __('Name: %1 %2', $requestQuote->getFirstname(), $requestQuote->getLastname()) . '</p>'.
            '<p>' . __('Email: %1 ', $requestQuote->getEmail()) . '</p>'.
            '<p>' . __('Company: %1 ', $requestQuote->getCompany()) . '</p>'.
            '<p>' . __('T: %1 ', $requestQuote->getTelephone()) . '</p>'
            ;
    }

    protected function getFormattedShippingAddress(RequestQuoteInterface $requestQuote) {
        $region = $this->regionFactory->create()->load($requestQuote->getRegionId());
        $regionName = $region->getName() ?? '';
        return
            '<p>' . $requestQuote->getFirstname() . ' ' . $requestQuote->getLastname() . '</p>' .
            '<p>' . $requestQuote->getStreet() . '</p>' .
            '<p><span>' . $requestQuote->getCity() . ', </span>' . '<span>' . $regionName . '</span> </p>' .
            '<p>' . $requestQuote->getPostcode() . '</p>' .
            '<p>' . __('Contract #: %1 ', $requestQuote->getContractNumber()) . '</p>'
            ;
    }
}
