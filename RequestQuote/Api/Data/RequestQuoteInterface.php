<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\Api\Data;
interface RequestQuoteInterface
{
    const REQUEST_ID = 'request_id';
    const ACCOUNT_NUMBER = 'account_number';
    const FIRSTNAME = 'firstname';
    const LASTNAME = 'lastname';
    const EMAIL = 'email';
    const COMPANY = 'company';
    const TELEPHONE = 'telephone';
    const STREET = 'street';
    const APT_SUITE = 'apt_suite';
    const CITY = 'city';
    const REGION_ID = 'region_id';
    const POSTCODE = 'postcode';
    const CONTRACT_NUMBER = 'contract_number';
    const CART_ITEMS = 'cart_items';
    const ADDITIONAL_ITEMS = 'additional_items';
    const INQUIRY_COMMENT = 'inquiry_comment';
    const CREATED_AT = 'creation_time';
    const UPDATED_AT = 'update_time';
    const STORE_ID = 'store_id';

    /**
     * @return int
     */
    public function getRequestId(): int;

    /**
     * @return string
     */
    public function getAccountNumber();

    /**
     * @return string
     */
    public function getFirstname(): string;

    /**
     * @return string
     */
    public function getLastname(): string;

    /**
     * @return string
     */
    public function getEmail(): string;

    /**
     * @return string
     */
    public function getCompany(): string;

    /**
     * @return string
     */
    public function getTelephone(): string;

    /**
     * @return string
     */
    public function getStreet(): string;

    /**
     * @return mixed
     */
    public function getAptSuite(): mixed;

    /**
     * @return string
     */
    public function getCity(): string;

    /**
     * @return string
     */
    public function getRegionId(): string;

    /**
     * @return string
     */
    public function getPostcode(): string;

    /**
     * @return mixed
     */
    public function getContractNumber(): mixed;

    /**
     * @return string
     */
    public function getCartItems(): string;

    /**
     * @return string
     */
    public function getAdditionalItems(): string;

    /**
     * @return
     */
    public function getInquiryComment();

    /**
     * Get created at
     *
     */
    public function getCreatedAt() ;

    /**
     * Get updated at
     *
     */
    public function getUpdatedAt();

    /**
     * Get StoreId
     *
     */
    public function getStoreId();

    /**
     * @param int $requestId
     * @return RequestQuoteInterface
     */
    public function setRequestId(int $requestId): RequestQuoteInterface;

    /**
     * @param string $firstname
     * @return RequestQuoteInterface
     */
    public function setFirstName(string $firstname): RequestQuoteInterface;

    /**
     * @param string $accountNumber
     * @return RequestQuoteInterface
     */
    public function setAccountNumber(string $accountNumber): RequestQuoteInterface;

    /**
     * @param string $lastname
     * @return RequestQuoteInterface
     */
    public function setLastname(string $lastname): RequestQuoteInterface;

    /**
     * @param string $email
     * @return RequestQuoteInterface
     */
    public function setEmail(string $email): RequestQuoteInterface;

    /**
     * @param string $company
     * @return RequestQuoteInterface
     */
    public function setCompany(string $company): RequestQuoteInterface;

    /**
     * @param string $telephone
     * @return RequestQuoteInterface
     */
    public function setTelephone(string $telephone): RequestQuoteInterface;

    /**
     * @param string $street
     * @return RequestQuoteInterface
     */
    public function setStreet(string $street): RequestQuoteInterface;

    /**
     * @param string $aptSuite
     * @return RequestQuoteInterface
     */
    public function setAptSuite(string $aptSuite): RequestQuoteInterface;

    /**
     * @param string $city
     * @return RequestQuoteInterface
     */
    public function setCity(string $city): RequestQuoteInterface;

    /**
     * @param string $regionId
     * @return RequestQuoteInterface
     */
    public function setRegionId(string $regionId): RequestQuoteInterface;

    /**
     * @param string $postcode
     * @return RequestQuoteInterface
     */
    public function setPostcode(string $postcode): RequestQuoteInterface;

    /**
     * @param string $contractNumber
     * @return RequestQuoteInterface
     */
    public function setContractNumber(string $contractNumber): RequestQuoteInterface;

    /**
     * @param string $cartItems
     * @return RequestQuoteInterface
     */
    public function setCartItems(string $cartItems): RequestQuoteInterface;

    /**
     * @param string $additionalItems
     * @return RequestQuoteInterface
     */
    public function setAdditionalItems(string $additionalItems): RequestQuoteInterface;

    /**
     * @param string $inquiryComment
     * @return RequestQuoteInterface
     */
    public function setInquiryComment(string $inquiryComment): RequestQuoteInterface;

    /**
     * Set created at
     *
     * @param $createdAt
     * @return RequestQuoteInterface
     */
    public function setCreatedAt($createdAt): RequestQuoteInterface;

    /**
     * Set updated at
     *
     * @param $updatedAt
     * @return RequestQuoteInterface
     */
    public function setUpdatedAt($updatedAt): RequestQuoteInterface;

    /**
     * Set StoreId
     *
     * @param $storeId
     * @return RequestQuoteInterface
     */
    public function setStoreId($storeId): RequestQuoteInterface;
}
