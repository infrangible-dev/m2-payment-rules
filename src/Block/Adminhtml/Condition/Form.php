<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Block\Adminhtml\Condition;

use Infrangible\PaymentRules\Model\Config\Source\Custom;

/**
 * Form of a condition.
 */
class Form extends \Infrangible\BackendWidget\Block\Form
{
    /**
     * Adds the fields.
     *
     * @param \Magento\Framework\Data\Form $form
     *
     * @return void
     */
    protected function prepareFields(\Magento\Framework\Data\Form $form): void
    {
        $fieldSet = $form->addFieldset('general', ['legend' => __('General')]);

        $this->addCustomerAttributeCodeField($fieldSet, 'attribute_code', (string)__('Customer Attribute'));
        $this->addAddressAttributeCodeField($fieldSet, 'address_attribute_code', (string)__('Address Attribute'));
        $this->addOptionsClassField(
            $fieldSet,
            'custom_attribute',
            (string)__('Custom Attribute'),
            Custom::class,
            null
        );
        $this->addOperatorField($fieldSet, 'operator', (string)__('Operator'));
        $this->addTextField($fieldSet, 'value', (string)__('Value'));

        $form->getElement('custom_attribute')?->setData(
            'note',
            __('Select only one of the three attributes. Custom attributes do not use an operator and a value.')
        );
        $form->getElement('value')?->setData('note', __('Separate several values with commas.'));
    }
}
