<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\Controller\Adminhtml\Index;

use Magento\AdobeCommerceEventsClient\Block\Events\EventPayload;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\PageFactory;
use Trellis\RequestQuote\Api\RequestQuoteRepositoryInterface;

/**
 * Edit CMS block action.
 */
class Edit extends Action implements HttpGetActionInterface
{
    protected PageFactory $resultPageFactory;
    protected RequestQuoteRepositoryInterface $requestQuoteRepository;

    /**
     * @param PageFactory $resultPageFactory
     * @param RequestQuoteRepositoryInterface $requestQuoteRepository
     * @param Context $context
     */
    public function __construct(
        PageFactory                     $resultPageFactory,
        RequestQuoteRepositoryInterface $requestQuoteRepository,
        Context                         $context
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->requestQuoteRepository = $requestQuoteRepository;
        parent::__construct($context);
    }

    /**
     * @return \Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\Result\Redirect|\Magento\Framework\Controller\ResultInterface|\Magento\Framework\View\Result\Page
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function execute()
    {
        if ($id = $this->getRequest()->getParam('request_id')) {
            try {
                $requestQuote = $this->requestQuoteRepository->getById($id);
                $resultPage = $this->resultPageFactory->create();
                $resultPage->getConfig()->getTitle()->prepend(__('Request Quote Form'));
                $resultPage->getLayout()->getBlock('request_quote_view')
                    ->setRequestQuote($requestQuote);
                return $resultPage;
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
        }

        $resultRedirect = $this->resultRedirectFactory->create();
        return $resultRedirect->setPath('*/*/');
    }
}
