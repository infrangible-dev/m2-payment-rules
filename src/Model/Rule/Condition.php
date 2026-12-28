<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model\Rule;

use Magento\Framework\DataObject;
use Magento\Rule\Model\Condition\AbstractCondition;

/**
 * Compares an attribute with a value.
 */
class Condition extends AbstractCondition
{
    /**
     * Checks the attribute of the customer or the address.
     *
     * @param DataObject $customer
     *
     * @return bool
     */
    public function validateCustomer(DataObject $customer): bool
    {
        $attributeCode = $this->getData('attribute');
        $value = is_string($attributeCode) ? $customer->getData($attributeCode) : null;

        return (bool)$this->validateAttribute(is_scalar($value) || is_array($value) ? $value : null);
    }
}
