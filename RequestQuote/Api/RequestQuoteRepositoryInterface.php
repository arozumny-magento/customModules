<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\Api;

use Trellis\RequestQuote\Api\Data\RequestQuoteInterface;
use Trellis\RequestQuote\Api\Data\RequestQuoteSearchResultsInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Api\SearchCriteriaInterface;

interface RequestQuoteRepositoryInterface
{
    /**
     * Retrieve post.
     *
     * @param int $postId
     * @return RequestQuoteInterface
     * @throws LocalizedException
     */
    public function getById(int $postId): RequestQuoteInterface;

    /**
     * Retrieve posts matching the specified criteria.
     *
     * @param SearchCriteriaInterface $searchCriteria
     * @return RequestQuoteSearchResultsInterface
     * @throws LocalizedException
     */
    public function getList(SearchCriteriaInterface $searchCriteria);

    /**
     * Save post.
     *
     * @param RequestQuoteInterface $post
     * @return RequestQuoteInterface
     * @throws LocalizedException
     */
    public function save(RequestQuoteInterface $post): RequestQuoteInterface;

    /**
     * Delete post.
     *
     * @param RequestQuoteInterface $post
     * @return bool true on success
     * @throws LocalizedException
     */
    public function delete(RequestQuoteInterface $post): bool;

    /**
     * Delete post by ID.
     *
     * @param int $postId
     * @return bool true on success
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    public function deleteById(int $postId): bool;
}
