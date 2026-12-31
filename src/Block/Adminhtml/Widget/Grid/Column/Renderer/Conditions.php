<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Block\Adminhtml\Widget\Grid\Column\Renderer;

use Exception;
use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Attribute;
use Infrangible\PaymentRules\Helper\Data;
use Infrangible\PaymentRules\Model\Condition;
use Infrangible\PaymentRules\Model\Rule;
use Magento\Backend\Block\Context;
use Magento\Backend\Block\Widget\Grid\Column\Renderer\AbstractRenderer;
use Magento\Framework\DataObject;

/**
 * Lists the conditions of a rule with links to their forms.
 */
class Conditions extends AbstractRenderer
{
    /**
     * @param Context $context
     * @param Attribute $attributeHelper
     * @param Data $paymentRulesHelper
     * @param Variables $variables
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        protected Attribute $attributeHelper,
        protected Data $paymentRulesHelper,
        protected Variables $variables,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the conditions and a link to add one.
     *
     * @param DataObject $row
     *
     * @return string
     */
    public function render(DataObject $row): string
    {
        if (! $row instanceof Rule) {
            return '';
        }

        $links = array_map(
            fn(Condition $condition): string => sprintf(
                '<a href="%s">%s</a>',
                $this->_escaper->escapeUrl(
                    $this->getUrl('*/condition/edit', ['rule_id' => $row->getId(), 'id' => $condition->getId()])
                ),
                $this->_escaper->escapeHtml($this->getConditionText($condition))
            ),
            $row->getConditions()->getItems()
        );

        return sprintf(
            '<div style="float: right;">&raquo; <a href="%s">%s</a></div><div>%s</div>',
            $this->_escaper->escapeUrl($this->getUrl('*/condition/add', ['rule_id' => $row->getId()])),
            $this->_escaper->escapeHtml((string)__('Add')),
            implode('<br />', $links)
        );
    }

    /**
     * Returns the text of a condition.
     *
     * @param Condition $condition
     *
     * @return string
     */
    private function getConditionText(Condition $condition): string
    {
        $attributeCode = $condition->getCheckedAttributeCode();

        if ($condition->getAttributeField() === Condition::FIELD_CUSTOM_ATTRIBUTE) {
            $label = $this->paymentRulesHelper->getCustomFieldData()[$attributeCode]['label'] ?? $attributeCode;

            // phpcs:ignore Magento2.Translation.ConstantUsage -- the labels are defined in payment_rules_attribute.xml
            $attributeText = (string)__($label);
        } else {
            $isAddress = $condition->getAttributeField() === Condition::FIELD_ADDRESS_ATTRIBUTE;

            $attributeText = $this->getAttributeText($isAddress ? 'customer_address' : 'customer', $attributeCode);
        }

        return trim(
            sprintf(
                '%s %s %s',
                $attributeText,
                $this->variables->stringValueOrDefault($condition->getData('operator')),
                $this->variables->stringValueOrDefault($condition->getData('value'))
            )
        );
    }

    /**
     * Returns the label and the code of an attribute, or only the code if the attribute was deleted.
     *
     * @param string $entityTypeCode
     * @param string $attributeCode
     *
     * @return string
     */
    private function getAttributeText(string $entityTypeCode, string $attributeCode): string
    {
        try {
            $attribute = $this->attributeHelper->getAttribute($entityTypeCode, $attributeCode);
            $label = $this->variables->stringValueOrDefault($attribute->getData('frontend_label'));
        } catch (Exception) {
            $label = '';
        }

        return $label === '' ? $attributeCode : sprintf('%s (%s)', $label, $attributeCode);
    }
}
