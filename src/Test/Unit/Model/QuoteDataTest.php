<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\PaymentRules\Model\QuoteData;
use Magento\Customer\Model\Data\Customer;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;

/**
 * Tests where the data of the customer comes from.
 */
class QuoteDataTest extends TestCase
{
    /**
     * The account is used for customers, not values of the address with the same name.
     *
     * @return void
     */
    public function testCustomer(): void
    {
        $customer = $this->createStub(Customer::class);
        $customer->method('__toArray')->willReturn(['firstname' => 'Account', 'created_at' => '2020-01-01']);
        $customer->method('getCustomAttributes')->willReturn([]);

        $quote = $this->createQuote(['customer_id' => '7'], 3);
        $quote->method('getCustomer')->willReturn($customer);

        $data = (new QuoteData(new Variables()))->getCustomerData($quote, $this->createAddress());

        $this->assertSame('Account', $data->getData('firstname'));
        $this->assertSame('2020-01-01', $data->getData('created_at'));
        $this->assertSame(3, $data->getData('group_id'));
        $this->assertTrue($data->getData('is_logged_in'));
    }

    /**
     * Guests have the data of their address, and the group of guests.
     *
     * @return void
     */
    public function testGuest(): void
    {
        $data = (new QuoteData(new Variables()))->getCustomerData(
            $this->createQuote(['customer_email' => 'guest@example.com'], 0),
            $this->createAddress()
        );

        $this->assertSame('Address', $data->getData('firstname'));
        $this->assertSame('guest@example.com', $data->getData('email'));
        $this->assertSame(0, $data->getData('group_id'));
        $this->assertNull($data->getData('created_at'));
        $this->assertFalse($data->getData('is_logged_in'));
    }

    /**
     * Creates a cart.
     *
     * @param array $data
     * @param int $customerGroupId
     *
     * @phpstan-param array<string, string> $data
     *
     * @return Quote&Stub
     */
    private function createQuote(array $data, int $customerGroupId): Quote
    {
        $quote = $this->createStub(Quote::class);
        $quote->method('getData')->willReturnCallback(static fn(string $key): ?string => $data[$key] ?? null);
        $quote->method('getCustomerGroupId')->willReturn($customerGroupId);

        return $quote;
    }

    /**
     * Creates an address.
     *
     * @return Address
     */
    private function createAddress(): Address
    {
        $address = $this->createStub(Address::class);
        $address->method('getData')->willReturn(['firstname' => 'Address', 'created_at' => '2026-12-28']);

        return $address;
    }
}
