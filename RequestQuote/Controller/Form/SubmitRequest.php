<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\Controller\Form;

use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\Message\ManagerInterface as MessageManagerInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ResponseInterface;
use Trellis\RequestQuote\Api\Data\RequestQuoteInterfaceFactory;
use Trellis\RequestQuote\Api\RequestQuoteRepositoryInterface;
use Trellis\RequestQuote\Model\SendMail;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Checkout\Model\Session;
use Magento\Quote\Api\CartRepositoryInterface;

class SubmitRequest implements ActionInterface, HttpPostActionInterface
{
    protected MessageManagerInterface $messageManager;
    protected RequestQuoteInterfaceFactory $requestQuoteFactory;
    protected RequestQuoteRepositoryInterface $requestQuoteRepository;
    protected SendMail $sendMail;
    protected RequestInterface $request;
    protected ResponseInterface $response;
    protected SerializerInterface $serializer;
    protected RedirectFactory $resultRedirectFactory;
    protected Session $checkoutSession;

    private CartRepositoryInterface $cartRepository;

    /**
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @param SerializerInterface $serializer
     * @param RequestQuoteInterfaceFactory $requestQuoteFactory
     * @param RequestQuoteRepositoryInterface $requestQuoteRepository
     * @param MessageManagerInterface $messageManager
     * @param RedirectFactory $resultRedirectFactory
     * @param SendMail $sendMail
     * @param CartRepositoryInterface $cartRepository
     * @param Session $checkoutSession
     */
    public function __construct(
        RequestInterface $request,
        ResponseInterface $response,
        SerializerInterface $serializer,
        RequestQuoteInterfaceFactory $requestQuoteFactory,
        RequestQuoteRepositoryInterface $requestQuoteRepository,
        MessageManagerInterface $messageManager,
        RedirectFactory $resultRedirectFactory,
        SendMail $sendMail,
        CartRepositoryInterface $cartRepository,
        Session $checkoutSession
    ) {
        $this->request = $request;
        $this->response = $response;
        $this->serializer = $serializer;
        $this->messageManager = $messageManager;
        $this->requestQuoteFactory = $requestQuoteFactory;
        $this->requestQuoteRepository = $requestQuoteRepository;
        $this->sendMail = $sendMail;
        $this->resultRedirectFactory = $resultRedirectFactory;
        $this->cartRepository = $cartRepository;
        $this->checkoutSession = $checkoutSession;
    }

    /**
     * @return \Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\Result\Redirect|\Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $redirect = $this->resultRedirectFactory->create();

        if (!$this->request->getParam('data'))  {
             $this->messageManager->addErrorMessage('No Data Found');
        }
        try {

            if($requestQuote = $this->saveRequestQuote()) {
                $this->sendMail->sendEmail($requestQuote);
                $this->clearCart();

                 $this->messageManager->addSuccessMessage('Request Quote Successfully Submit');
            }

        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }

        $redirect->setPath('checkout/cart');
        return $redirect;
    }

    /**
     * @return void
     */
    protected function clearCart()
    {
        try {
            $cart = $this->checkoutSession->getQuote();
            $cart->removeAllItems();
            $this->cartRepository->save($cart);
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }
    }

    /**
     * @return false|\Trellis\RequestQuote\Api\Data\RequestQuoteInterface
     */
    protected function saveRequestQuote()
    {
        $requestQuote = $this->requestQuoteFactory->create();
        $formData = $this->request->getParam('data');

        try {
            $formData = $this->serializer->unserialize($formData);
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }

        if (!empty($formData)) {

            if (isset($formData['customer'])) {
                $requestQuote->setFirstName($formData['customer']['firstname'] ?? '');
                $requestQuote->setLastname($formData['customer']['lastname'] ?? '');
                $requestQuote->setEmail($formData['customer']['email'] ?? '');
                $requestQuote->setAccountNumber($formData['company_location']['bill_to_account'] ?? '');
            }

            if (isset($formData['shippingData'])) {
                $requestQuote->setStreet($formData['shippingData']['street'] ?? '');
                $requestQuote->setCity($formData['shippingData']['city'] ?? '');
                $requestQuote->setAptSuite($formData['shippingData']['aptSuite'] ?? '');
                $requestQuote->setPostcode($formData['shippingData']['postcode'] ?? '');
                $requestQuote->setCompany($formData['shippingData']['company'] ?? '');
                $requestQuote->setTelephone($formData['shippingData']['telephone'] ?? '');
                $requestQuote->setRegionId($formData['shippingData']['region_id'] ?? '');
                $requestQuote->setContractNumber($formData['shippingData']['contract_number'] ?? '');
            }

            if (isset($formData['cartItems'])) {
                if (isset($formData['cartItems']['items'])) {
                    $cartItems = [];

                    foreach ($formData['cartItems']['items'] as $item) {
                        $cartItems[$item['item_id']]['sku'] = $item['product_sku'];
                        $cartItems[$item['item_id']]['uom'] = $this->getItemUom($item);
                        $cartItems[$item['item_id']]['qty'] = $item['qty'];
                    }

                    $requestQuote->setCartItems($this->serializer->serialize($cartItems));
                }
            }

            if (isset($formData['customItems'])) {
                $requestQuote->setAdditionalItems($this->serializer->serialize($formData['customItems']));
            }

            if (isset($formData['inquiryComment'])) {
                $requestQuote->setInquiryComment($formData['inquiryComment']);
            }

            try {
               return $this->requestQuoteRepository->save($requestQuote);
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
        }

        return false;
    }

    public function getRequest()
    {
        return $this->request;
    }

    /**
     * Retrieve response object
     *
     * @return \Magento\Framework\App\ResponseInterface
     */
    public function getResponse()
    {
        return $this->response;
    }

    /**
     * @param $item
     * @return mixed|string
     */
    private function getItemUom($item){
        $uom = '';
        if ($item['options']) {
            foreach ($item['options'] as $option) {
                $label = strtolower($option['label']);
                if ($label === 'unit of measure' || $label === 'uom') {
                    $uom = $option['value'];
                }
            }
        }

        return $uom;
    }
}
