<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\PaymentRules\Model\CustomerOrders;
use Infrangible\PaymentRules\Model\Rule\Condition\CompletedOrders;
use Infrangible\PaymentRules\Model\Rule\Condition\OpenAmount;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DataObject;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Select;
use PHPUnit\Framework\TestCase;

/**
 * Tests the conditions for the previous orders.
 */
class CustomerOrdersTest extends TestCase
{
    /**
     * The open amount contains the orders and the cart, and the orders are read once for all payment methods.
     *
     * @return void
     */
    public function testOpenAmount(): void
    {
        $condition = new OpenAmount($this->createCustomerOrders('120.5000', 1), new Variables());
        $customer = new DataObject(
            ['customer_id' => 7, 'base_grand_total' => '79.5000', 'base_currency_code' => 'EUR']
        );

        $this->assertSame(200.0, $condition->getValue($customer));
        $this->assertSame(200.0, $condition->getValue($customer));
    }

    /**
     * Customers without unpaid orders only have their cart.
     *
     * @return void
     */
    public function testNoOrders(): void
    {
        $condition = new OpenAmount($this->createCustomerOrders(null, 1), new Variables());

        $this->assertSame(10.0, $condition->getValue(new DataObject(['customer_id' => 7, 'base_grand_total' => 10])));
    }

    /**
     * Guests have no previous orders.
     *
     * @return void
     */
    public function testGuest(): void
    {
        $customerOrders = $this->createCustomerOrders('5', 0);
        $guest = new DataObject(['base_grand_total' => '79.5000']);

        $this->assertSame(79.5, (new OpenAmount($customerOrders, new Variables()))->getValue($guest));
        $this->assertSame(0, (new CompletedOrders($customerOrders, new Variables()))->getValue($guest));
    }

    /**
     * The completed orders are counted once for all payment methods.
     *
     * @return void
     */
    public function testCompletedOrders(): void
    {
        $condition = new CompletedOrders($this->createCustomerOrders('3', 1), new Variables());
        $customer = new DataObject(['customer_id' => 7]);

        $this->assertSame(3, $condition->getValue($customer));
        $this->assertSame(3, $condition->getValue($customer));
    }

    /**
     * Creates the previous orders with the result of the query.
     *
     * @param string|null $result
     * @param int $queries expected number of queries
     *
     * @return CustomerOrders
     */
    private function createCustomerOrders(?string $result, int $queries): CustomerOrders
    {
        $connection = $this->createMock(AdapterInterface::class);
        $connection->method('select')->willReturn($this->createStub(Select::class));
        $connection->expects($this->exactly($queries))->method('fetchOne')->willReturn($result);

        $resourceConnection = $this->createStub(ResourceConnection::class);
        $resourceConnection->method('getConnection')->willReturn($connection);
        $resourceConnection->method('getTableName')->willReturn('sales_order');

        return new CustomerOrders($resourceConnection, new Variables());
    }
}
