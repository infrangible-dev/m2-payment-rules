<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Block\Adminhtml\Rule;

use Infrangible\PaymentRules\Model\Config\Source\Type;

/**
 * Form of a rule.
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

        $this->addWebsiteSelectField($fieldSet, 'website_id');
        $this->addPaymentActiveMethodsField($fieldSet, 'payment_method_code', null, true, false, false, true);
        $this->addOptionsClassField(
            $fieldSet,
            'type',
            (string)__('Type'),
            Type::class,
            Type::TYPE_RESTRICTION,
            true
        );
        $this->addYesNoField($fieldSet, 'active', (string)__('Active'));

        $form->getElement('type')?->setData(
            'note',
            __('Restrictions hide the payment method if all conditions apply.') . ' ' .
            __('Permissions show it, and without any restriction only then.')
        );
    }
}
