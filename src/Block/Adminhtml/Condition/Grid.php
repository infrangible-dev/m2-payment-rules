<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Block\Adminhtml\Condition;

use Infrangible\PaymentRules\Model\Config\Source\Custom;
use Infrangible\PaymentRules\Model\ResourceModel\Condition\Collection;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\DataObject;

/**
 * Grid of the conditions of a rule.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * Only shows the conditions of the rule.
     *
     * @param AbstractDb $collection
     * @phpstan-param AbstractDb<DataObject> $collection
     *
     * @return void
     */
    protected function prepareCollection(AbstractDb $collection): void
    {
        if ($collection instanceof Collection) {
            $collection->filterByRule($this->variables->intValue($this->getRequest()->getParam('id') ?? 0));
        }
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws \Exception
     */
    protected function prepareFields(): void
    {
        $this->addCustomerAttributeCodeColumn('attribute_code', (string)__('Customer Attribute'));
        $this->addAddressAttributeCodeColumn('address_attribute_code', (string)__('Address Attribute'));
        $this->addOptionsClassColumn('custom_attribute', (string)__('Custom Attribute'), Custom::class);
        $this->addOperatorColumn('operator', (string)__('Operator'));
        $this->addTextColumn('value', (string)__('Value'));
    }

    /**
     * No columns are hidden.
     *
     * @return string[]
     */
    protected function getHiddenFieldNames(): array
    {
        return [];
    }
}
