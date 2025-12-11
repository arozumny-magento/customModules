<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

namespace Trellis\RequestQuote\CustomerData;

use Magento\Company\Api\CompanyManagementInterface;
use Magento\Company\Api\CompanyRepositoryInterface;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Phrase;
use Trellis\CompanyLocations\Helper\Data as LocationHelper;

/**
 * Class Request a Quote customer data
 */
class RequestQuote implements \Magento\Customer\CustomerData\SectionSourceInterface
{
    private CustomerSession $customerSession;
    private CompanyRepositoryInterface $companyRepository;
    private CompanyManagementInterface $companyManagement;
    private LocationHelper $locationHelper;

    /**
     * @param CustomerSession $customerSession
     * @param CompanyRepositoryInterface $companyRepository
     * @param CompanyManagementInterface $companyManagement
     * @param LocationHelper $locationHelper
     */
    public function __construct(
        CustomerSession $customerSession,
        CompanyRepositoryInterface       $companyRepository,
        CompanyManagementInterface       $companyManagement,
        LocationHelper $locationHelper,
    ) {
        $this->customerSession = $customerSession;
        $this->companyRepository = $companyRepository;
        $this->companyManagement = $companyManagement;
        $this->locationHelper = $locationHelper;
    }

    /**
     * {@inheritdoc}
     */
    public function getSectionData()
    {
        /** @var CustomerSession $customer */
        $customer = [];
        $shippingData = [];
        $companyLocation = null;

        if ($this->customerSession->isLoggedIn()) {
            $customer = $this->customerSession->getCustomer()->getData();
            $company = $this->getCompany($this->customerSession->getCustomer()->getId());
            $customer['company_name'] = $company ? $company->getCompanyName() : '';
            $companyLocation = $this->locationHelper->getCustomerSelectedCompanyLocation($customer);

            if ($shippingAddress = $this->customerSession->getCustomer()->getDefaultShippingAddress()) {
                $shippingData = $shippingAddress->getData();
            }
        }

        return [
            'customer' => $customer,
            'shippingData' => $shippingData,
            'company_location' => $companyLocation ? $companyLocation->getData() : null,
            'customItems' => [],
            'inquiryComment' => ''
        ];
    }

    /**
     * @param $customerId
     * @return \Magento\Company\Api\Data\CompanyInterface
     * @throws NoSuchEntityException
     */
    public function getCompany($customerId)
    {
        try {
            $customerCompany = $this->companyManagement->getByCustomerId($customerId);
            return $customerCompany ? $this->companyRepository->get($customerCompany->getId()) : null;
        } catch (NoSuchEntityException $noSuchEntityException) {
            throw new NoSuchEntityException(new Phrase('Customer is associated with any company'));
        }
    }
}
