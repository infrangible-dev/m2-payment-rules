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
 * The amount that the customer would owe with this cart: the unpaid orders and the total of the cart, in the base
 * currency. Guests only have their cart.
 */
class OpenAmount extends Value
{
    /**
     * @param CustomerOrders $customerOrders
     * @param Variables $variables
     */
    public function __construct(protected CustomerOrders $customerOrders, protected Variables $variables)
    {
    }

    /**
     * Returns the open amount.
     *
     * @param DataObject $customer
     *
     * @return float
     */
    public function getValue(DataObject $customer): float
    {
        $total = $customer->getData('base_grand_total');
        $customerId = $this->variables->intValue($customer->getData('customer_id') ?? 0);

        $openAmount = $customerId > 0 ? $this->customerOrders->getOpenAmount(
            $customerId,
            $this->variables->stringValueOrDefault($customer->getData('base_currency_code'))
        ) : 0.0;

        return round($openAmount + (is_numeric($total) ? (float)$total : 0.0), 2);
    }
}
