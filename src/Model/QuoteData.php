<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model;

use FeWeDev\Base\Variables;
use Magento\Customer\Model\Data\Customer;
use Magento\Framework\DataObject;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address;

/**
 * Collects the data of a cart that the conditions check.
 */
class QuoteData
{
    /** @var string[] fields of the address in the cart that are no data of the customer */
    private const ADDRESS_ONLY_FIELDS = ['address_id', 'quote_id', 'created_at', 'updated_at'];

    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Returns the data for customer attributes: of the account, or of the guest.
     *
     * @param Quote $quote
     * @param Address $address
     *
     * @return DataObject
     */
    public function getCustomerData(Quote $quote, Address $address): DataObject
    {
        $isLoggedIn = $this->variables->intValue($quote->getData('customer_id') ?? 0) > 0;

        $data = $isLoggedIn ? $this->getAccountData($quote) : $this->getGuestData($quote, $address);

        $data['group_id'] = $quote->getCustomerGroupId();
        $data['is_logged_in'] = $isLoggedIn;
        $data['customer_id'] = $isLoggedIn ? $this->variables->intValue($quote->getData('customer_id')) : null;
        $data['base_grand_total'] = $quote->getData('base_grand_total');
        $data['base_currency_code'] = $quote->getData('base_currency_code');

        return new DataObject($data);
    }

    /**
     * Returns the data for address attributes.
     *
     * @param Address $address
     *
     * @return DataObject
     */
    public function getAddressData(Address $address): DataObject
    {
        return new DataObject((array)$address->getData());
    }

    /**
     * Returns the data for custom conditions: of the address and the customer.
     *
     * @param DataObject $customerData
     * @param DataObject $addressData
     *
     * @return DataObject
     */
    public function getCombinedData(DataObject $customerData, DataObject $addressData): DataObject
    {
        return new DataObject((array)$customerData->getData() + (array)$addressData->getData());
    }

    /**
     * Returns the attributes of the account.
     *
     * @param Quote $quote
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    private function getAccountData(Quote $quote): array
    {
        $customer = $quote->getCustomer();

        if (! $customer instanceof Customer) {
            return [];
        }

        $data = $customer->__toArray();

        foreach ($customer->getCustomAttributes() ?? [] as $attribute) {
            $data[$attribute->getAttributeCode()] = $attribute->getValue();
        }

        return $data;
    }

    /**
     * Returns what the guest entered in the checkout.
     *
     * @param Quote $quote
     * @param Address $address
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    private function getGuestData(Quote $quote, Address $address): array
    {
        $data = array_diff_key((array)$address->getData(), array_flip(self::ADDRESS_ONLY_FIELDS));

        $data['email'] = ($data['email'] ?? null) ?: $quote->getData('customer_email');

        return $data;
    }
}
