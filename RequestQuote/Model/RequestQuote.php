<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\Model;

use Trellis\RequestQuote\Api\Data\RequestQuoteInterface;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractExtensibleModel;

class RequestQuote extends AbstractExtensibleModel implements RequestQuoteInterface, IdentityInterface
{
    const CACHE_TAG = 'trellis_request_quote';

    /**
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(ResourceModel\RequestQuote::class);
        $this->setIdFieldName('request_id');
    }

    /**
     * @return string[]
     */
    public function getIdentities(): array
    {
        return [self::CACHE_TAG . '_' . $this->getRequestId()];
    }

    /**
     * @return int
     */
    public function getRequestId(): int
    {
        return $this->getData(self::REQUEST_ID);
    }

    /**
     * @return string
     */
    public function getFirstname(): string
    {
        return $this->getData(self::FIRSTNAME);
    }

    /**
     * @return string
     */
    public function getAccountNumber()
    {
        return $this->getData(self::ACCOUNT_NUMBER);
    }

    /**
     * @return string
     */
    public function getLastname(): string
    {
        return $this->getData(self::LASTNAME);
    }

    /**
     * @return string
     */
    public function getEmail(): string
    {
        return $this->getData(self::EMAIL);
    }

    /**
     * @return string
     */
    public function getCompany(): string
    {
        return $this->getData(self::COMPANY);
    }

    /**
     * @return string
     */
    public function getTelephone(): string
    {
        return $this->getData(self::TELEPHONE);
    }

    /**
     * @return string
     */
    public function getStreet(): string
    {
        return $this->getData(self::STREET);
    }

    /**
     * @return mixed
     */
    public function getAptSuite(): mixed
    {
        return $this->getData(self::APT_SUITE);
    }

    /**
     * @return string
     */
    public function getCity(): string
    {
        return $this->getData(self::CITY);
    }

    /**
     * @return string
     */
    public function getRegionId(): string
    {
        return $this->getData(self::REGION_ID);
    }

    /**
     * @return string
     */
    public function getPostcode(): string
    {
        return $this->getData(self::POSTCODE);
    }

    /**
     * @return mixed
     */
    public function getContractNumber(): mixed
    {
        return $this->getData(self::CONTRACT_NUMBER);
    }

    /**
     * @return string
     */
    public function getCartItems(): string
    {
        return $this->getData(self::CART_ITEMS);
    }

    /**
     * @return string
     */
    public function getAdditionalItems(): string
    {
        return $this->getData(self::ADDITIONAL_ITEMS);
    }

    /**
     * @return
     */
    public function getInquiryComment()
    {
        return $this->getData(self::INQUIRY_COMMENT);
    }

    /**
     * @return mixed|null
     */
    public function getCreatedAt()
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * @return string
     */
    public function getUpdatedAt(): string
    {
        return $this->getData(self::UPDATED_AT);
    }

    /**
     * @return string
     */
    public function getStoreId(): string
    {
        return $this->getData(self::STORE_ID);
    }

    /**
     * @param int $requestId
     * @return RequestQuoteInterface
     */
    public function setRequestId(int $requestId): RequestQuoteInterface
    {
        return $this->setData(self::REQUEST_ID, $requestId);
    }

    /**
     * @param string $accountNumber
     * @return RequestQuoteInterface
     */
    public function setAccountNumber(string $accountNumber): RequestQuoteInterface
    {
        return $this->setData(self::ACCOUNT_NUMBER, $accountNumber);
    }

    /**
     * @param string $firstname
     * @return RequestQuoteInterface
     */
    public function setFirstName(string $firstname): RequestQuoteInterface
    {
        return $this->setData(self::FIRSTNAME, $firstname);
    }

    /**
     * @param string $lastname
     * @return RequestQuoteInterface
     */
    public function setLastname(string $lastname): RequestQuoteInterface
    {
        return $this->setData(self::LASTNAME, $lastname);
    }

    /**
     * @param string $email
     * @return RequestQuoteInterface
     */
    public function setEmail(string $email): RequestQuoteInterface
    {
        return $this->setData(self::EMAIL, $email);
    }

    /**
     * @param string $company
     * @return RequestQuoteInterface
     */
    public function setCompany(string $company): RequestQuoteInterface
    {
        return $this->setData(self::COMPANY, $company);
    }

    /**
     * @param string $telephone
     * @return RequestQuoteInterface
     */
    public function setTelephone(string $telephone): RequestQuoteInterface
    {
        return $this->setData(self::TELEPHONE, $telephone);
    }

    /**
     * @param string $street
     * @return RequestQuoteInterface
     */
    public function setStreet(string $street): RequestQuoteInterface
    {
        return $this->setData(self::STREET, $street);
    }

    /**
     * @param string $aptSuite
     * @return RequestQuoteInterface
     */
    public function setAptSuite(string $aptSuite): RequestQuoteInterface
    {
        return $this->setData(self::APT_SUITE, $aptSuite);
    }

    /**
     * @param string $city
     * @return RequestQuoteInterface
     */
    public function setCity(string $city): RequestQuoteInterface
    {
        return $this->setData(self::CITY, $city);
    }

    /**
     * @param string $regionId
     * @return RequestQuoteInterface
     */
    public function setRegionId(string $regionId): RequestQuoteInterface
    {
        return $this->setData(self::REGION_ID, $regionId);
    }

    /**
     * @param string $postcode
     * @return RequestQuoteInterface
     */
    public function setPostcode(string $postcode): RequestQuoteInterface
    {
        return $this->setData(self::POSTCODE, $postcode);
    }

    /**
     * @param string $contractNumber
     * @return RequestQuoteInterface
     */
    public function setContractNumber(string $contractNumber): RequestQuoteInterface
    {
        return $this->setData(self::CONTRACT_NUMBER, $contractNumber);
    }

    /**
     * @param string $cartItems
     * @return RequestQuoteInterface
     */
    public function setCartItems(string $cartItems): RequestQuoteInterface
    {
        return $this->setData(self::CART_ITEMS, $cartItems);
    }

    /**
     * @param string $additionalItems
     * @return RequestQuoteInterface
     */
    public function setAdditionalItems(string $additionalItems): RequestQuoteInterface
    {
        return $this->setData(self::ADDITIONAL_ITEMS, $additionalItems);
    }

    /**
     * @param string $inquiryComment
     * @return RequestQuoteInterface
     */
    public function setInquiryComment(string $inquiryComment): RequestQuoteInterface
    {
        return $this->setData(self::INQUIRY_COMMENT, $inquiryComment);
    }

    /**
     * @param $createdAt
     * @return RequestQuoteInterface
     */
    public function setCreatedAt($createdAt): RequestQuoteInterface
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }

    /**
     * @param $updatedAt
     * @return RequestQuoteInterface
     */
    public function setUpdatedAt($updatedAt): RequestQuoteInterface
    {
        return $this->setData(self::UPDATED_AT, $updatedAt);
    }

    /**
     * @param $storeId
     * @return RequestQuoteInterface
     */
    public function setStoreId($storeId): RequestQuoteInterface
    {
        return $this->setData(self::STORE_ID, $storeId);
    }

    /**
     * Prepare data before saving
     *
     * @return RequestQuoteInterface
     */
    public function beforeSave(): RequestQuoteInterface
    {
        if ($this->hasDataChanges()) {
            $this->setUpdatedAt(date("Y-m-d H:i:s"));
        }
        return parent::beforeSave();
    }

    /**
     * Prepare data before saving
     *
     * @return RequestQuoteInterface
     */
    public function afterSave(): RequestQuoteInterface
    {
        if (!$this->getCreatedAt()) {
            $this->setCreatedAt(date("Y-m-d H:i:s"));
        }
        return parent::afterSave();
    }
}
