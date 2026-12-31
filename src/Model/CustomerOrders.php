<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model;

use FeWeDev\Base\Variables;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DB\Select;
use Magento\Sales\Model\Order;
use Zend_Db_Expr;

/**
 * Reads the previous orders of customers. The results are kept, because every payment method asks for them.
 */
class CustomerOrders
{
    private const CONNECTION_NAME = 'sales';

    /** The part of an order that is neither paid nor canceled. */
    private const OPEN_AMOUNT = 'SUM(GREATEST(COALESCE(base_grand_total, 0) - COALESCE(base_total_paid, 0)'
        . ' - COALESCE(base_total_canceled, 0), 0))';

    /** @var array<string, float> */
    private array $openAmounts = [];

    /** @var array<int, int> */
    private array $completedCounts = [];

    /**
     * @param ResourceConnection $resourceConnection
     * @param Variables $variables
     */
    public function __construct(
        protected ResourceConnection $resourceConnection,
        protected Variables $variables
    ) {
    }

    /**
     * Returns the unpaid amount of the orders in a base currency, without canceled and closed ones.
     *
     * @param int $customerId
     * @param string $baseCurrencyCode
     *
     * @return float
     */
    public function getOpenAmount(int $customerId, string $baseCurrencyCode): float
    {
        $key = $customerId . '_' . $baseCurrencyCode;

        if (! array_key_exists($key, $this->openAmounts)) {
            $select = $this->createSelect($customerId, self::OPEN_AMOUNT);

            $select->where('base_currency_code = ?', $baseCurrencyCode);
            $select->where('state NOT IN (?)', [Order::STATE_CANCELED, Order::STATE_CLOSED]);

            $openAmount = $this->fetchOne($select);

            $this->openAmounts[$key] = is_numeric($openAmount) ? (float)$openAmount : 0.0;
        }

        return $this->openAmounts[$key];
    }

    /**
     * Returns the number of completed orders.
     *
     * @param int $customerId
     *
     * @return int
     */
    public function getCompletedCount(int $customerId): int
    {
        if (! array_key_exists($customerId, $this->completedCounts)) {
            $select = $this->createSelect($customerId, 'COUNT(*)');

            $select->where('state = ?', Order::STATE_COMPLETE);

            $this->completedCounts[$customerId] = $this->variables->intValue($this->fetchOne($select));
        }

        return $this->completedCounts[$customerId];
    }

    /**
     * Creates a query for the orders of a customer.
     *
     * @param int $customerId
     * @param string $expression
     *
     * @return Select
     */
    private function createSelect(int $customerId, string $expression): Select
    {
        $select = $this->resourceConnection->getConnection(self::CONNECTION_NAME)->select();

        $select->from(
            $this->resourceConnection->getTableName('sales_order', self::CONNECTION_NAME),
            ['value' => new Zend_Db_Expr($expression)]
        );
        $select->where('customer_id = ?', $customerId);

        return $select;
    }

    /**
     * Returns the value of a query.
     *
     * @param Select $select
     *
     * @return mixed
     */
    private function fetchOne(Select $select): mixed
    {
        return $this->resourceConnection->getConnection(self::CONNECTION_NAME)->fetchOne($select);
    }
}
