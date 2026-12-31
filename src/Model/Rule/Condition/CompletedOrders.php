<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model\Rule\Condition;

use FeWeDev\Base\Variables;
use Infrangible\PaymentRules\Model\CustomerOrders;
use Magento\Framework\DataObject;

/**
 * The number of completed orders of the customer. Guests have none.
 */
class CompletedOrders extends Value
{
    /**
     * @param CustomerOrders $customerOrders
     * @param Variables $variables
     */
    public function __construct(protected CustomerOrders $customerOrders, protected Variables $variables)
    {
    }

    /**
     * Returns the number of orders.
     *
     * @param DataObject $customer
     *
     * @return int
     */
    public function getValue(DataObject $customer): int
    {
        $customerId = $this->variables->intValue($customer->getData('customer_id') ?? 0);

        return $customerId > 0 ? $this->customerOrders->getCompletedCount($customerId) : 0;
    }
}
