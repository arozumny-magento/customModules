<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\Model;

use Trellis\RequestQuote\Api\Data\RequestQuoteInterface;
use Trellis\RequestQuote\Api\Data\RequestQuoteInterfaceFactory;
use Trellis\RequestQuote\Api\Data\RequestQuoteSearchResultsInterface;
use Trellis\RequestQuote\Api\Data\RequestQuoteSearchResultsInterfaceFactory;
use Trellis\RequestQuote\Api\RequestQuoteRepositoryInterface;
use Trellis\RequestQuote\Model\ResourceModel\RequestQuote as ResourceRequestQuote;
use Trellis\RequestQuote\Model\ResourceModel\RequestQuote\CollectionFactory as RequestQuoteCollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * RequestQuote repository
 *
 */
class RequestQuoteRepository implements RequestQuoteRepositoryInterface
{
    private CollectionProcessorInterface $collectionProcessor;
    private ResourceRequestQuote $resource;
    private RequestQuoteCollectionFactory $collectionFactory;
    private RequestQuoteFactory $requestQuoteFactory;
    private RequestQuoteInterfaceFactory $requestQuoteInterfaceFactory;
    private RequestQuoteSearchResultsInterfaceFactory $searchResultsFactory;

    /**
     * @param ResourceRequestQuote $resource
     * @param RequestQuoteFactory $requestQuoteFactory
     * @param RequestQuoteInterfaceFactory $requestQuoteInterfaceFactory
     * @param RequestQuoteCollectionFactory $collectionFactory
     * @param RequestQuoteSearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     */
    public function __construct(
        ResourceRequestQuote                      $resource,
        RequestQuoteFactory                       $requestQuoteFactory,
        RequestQuoteInterfaceFactory              $requestQuoteInterfaceFactory,
        RequestQuoteCollectionFactory             $collectionFactory,
        RequestQuoteSearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface      $collectionProcessor
    ) {
        $this->resource = $resource;
        $this->requestQuoteFactory = $requestQuoteFactory;
        $this->collectionFactory = $collectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->requestQuoteInterfaceFactory = $requestQuoteInterfaceFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * @param int $requestId
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function deleteById(int $requestId): bool
    {
        return $this->delete($this->getById($requestId));
    }

    /**
     * @param RequestQuoteInterface $requestQuote
     * @return bool
     */
    public function delete(RequestQuoteInterface $requestQuote): bool
    {
        try {
            $this->resource->delete($requestQuote);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(
                __('Could not delete the Request Quote: %1', $exception->getMessage())
            );
        }
        return true;
    }

    /**
     * @param int $requestId
     * @return RequestQuoteInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $requestId): RequestQuoteInterface
    {
        $requestQuote = $this->requestQuoteFactory->create();
        $this->resource->load($requestQuote, $requestId);
        if (!$requestQuote->getId()) {
            throw new NoSuchEntityException(__('The Request Quote with the "%1" ID doesn\'t exist.', $requestId));
        }
        return $requestQuote;
    }

    /**
     * @param SearchCriteriaInterface $searchCriteria
     * @return RequestQuoteSearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria)
    {
        $collection = $this->collectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());
        return $searchResults;
    }

    /**
     * @param RequestQuoteInterface $requestQuote
     * @return RequestQuoteInterface
     * @throws CouldNotSaveException
     */
    public function save(RequestQuoteInterface $requestQuote): RequestQuoteInterface
    {
        try {
            $this->resource->save($requestQuote);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __('Could not save the Request Quote: %1', $exception->getMessage()),
                $exception
            );
        }
        return $requestQuote;
    }
}
