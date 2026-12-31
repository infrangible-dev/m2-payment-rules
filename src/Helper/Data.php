<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Helper;

use FeWeDev\Base\Variables;
use Infrangible\PaymentRules\Model\Condition;
use Infrangible\PaymentRules\Model\Config\Custom;
use Infrangible\PaymentRules\Model\Config\Source\Type;
use Infrangible\PaymentRules\Model\QuoteData;
use Infrangible\PaymentRules\Model\ResourceModel\Rule\CollectionFactory;
use Infrangible\PaymentRules\Model\Rule;
use Infrangible\PaymentRules\Model\Rule\Condition\Custom as CustomCondition;
use Infrangible\PaymentRules\Model\Rule\Condition\Value;
use Infrangible\PaymentRules\Model\Rule\ConditionFactory;
use Magento\Framework\DataObject;
use Magento\Framework\ObjectManagerInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address;
use Psr\Log\LoggerInterface;

/**
 * Checks which payment methods the rules allow.
 */
class Data
{
    /** @var string */
    public const REGISTRY_KEY_RULE = 'current_rule';

    /**
     * @param Custom $config
     * @param CollectionFactory $ruleCollectionFactory
     * @param ConditionFactory $ruleConditionFactory
     * @param ObjectManagerInterface $objectManager
     * @param QuoteData $quoteData
     * @param Variables $variables
     * @param LoggerInterface $logging
     */
    public function __construct(
        protected Custom $config,
        protected CollectionFactory $ruleCollectionFactory,
        protected ConditionFactory $ruleConditionFactory,
        protected ObjectManagerInterface $objectManager,
        protected QuoteData $quoteData,
        protected Variables $variables,
        protected LoggerInterface $logging
    ) {
    }

    /**
     * Returns the label and the model for each custom condition.
     *
     * @return array
     * @phpstan-return array<string, array{label: string, model: string}>
     */
    public function getCustomFieldData(): array
    {
        /** @phpstan-var array<string, array{label: string, model: string}> $data */
        $data = $this->config->get();

        return $data;
    }

    /**
     * Checks if the rules allow a payment method for the cart.
     *
     * Restrictions hide the payment method if they apply. Permissions show it again. A payment method that only has
     * permissions is hidden if none of them applies.
     *
     * @param Quote $quote
     * @param string $paymentMethodCode
     * @param Address|null $address the billing address if empty
     *
     * @return bool
     */
    public function isPaymentMethodAllowed(Quote $quote, string $paymentMethodCode, ?Address $address = null): bool
    {
        $rules = $this->getRules(
            $this->variables->intValue($quote->getStore()->getWebsiteId()),
            $paymentMethodCode
        );

        if (! $rules) {
            return true;
        }

        $address ??= $quote->getBillingAddress();
        $customerData = $this->quoteData->getCustomerData($quote, $address);
        $addressData = $this->quoteData->getAddressData($address);

        $restrictions = $rules[Type::TYPE_RESTRICTION] ?? [];
        $permissions = $rules[Type::TYPE_PERMISSION] ?? [];

        $isAllowed = $restrictions && ! $this->hasMatchingRule($restrictions, $customerData, $addressData);

        return $isAllowed || $this->hasMatchingRule($permissions, $customerData, $addressData);
    }

    /**
     * Returns the active rules of a payment method by their type.
     *
     * @param int $websiteId
     * @param string $paymentMethodCode
     *
     * @return array
     * @phpstan-return array<int, non-empty-array<int, Rule>>
     */
    private function getRules(int $websiteId, string $paymentMethodCode): array
    {
        $collection = $this->ruleCollectionFactory->create();
        $collection->addWebsiteFilter($websiteId);
        $collection->addPaymentMethodCode($paymentMethodCode);
        $collection->addActiveFilter();

        $rules = [];

        foreach ($collection->getItems() as $rule) {
            $rules[$this->variables->intValue($rule->getData('type'))][] = $rule;
        }

        return $rules;
    }

    /**
     * Checks if one of the rules applies.
     *
     * @param array $rules
     * @param DataObject $customerData
     * @param DataObject $addressData
     *
     * @phpstan-param array<int, Rule> $rules
     *
     * @return bool
     */
    private function hasMatchingRule(array $rules, DataObject $customerData, DataObject $addressData): bool
    {
        foreach ($rules as $rule) {
            if ($this->isMatchingRule($rule, $customerData, $addressData)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Checks if all conditions of a rule apply. A rule without conditions never applies.
     *
     * @param Rule $rule
     * @param DataObject $customerData
     * @param DataObject $addressData
     *
     * @return bool
     */
    private function isMatchingRule(Rule $rule, DataObject $customerData, DataObject $addressData): bool
    {
        $conditions = $rule->getConditions()->getItems();

        foreach ($conditions as $condition) {
            if (! $this->isMatchingCondition($condition, $customerData, $addressData)) {
                return false;
            }
        }

        return $conditions !== [];
    }

    /**
     * Checks if a condition applies.
     *
     * @param Condition $condition
     * @param DataObject $customerData
     * @param DataObject $addressData
     *
     * @return bool
     */
    private function isMatchingCondition(
        Condition $condition,
        DataObject $customerData,
        DataObject $addressData
    ): bool {
        $attributeCode = $condition->getCheckedAttributeCode();

        if ($condition->getAttributeField() === Condition::FIELD_CUSTOM_ATTRIBUTE) {
            return $this->isMatchingCustomCondition(
                $condition,
                $this->quoteData->getCombinedData($customerData, $addressData)
            );
        }

        return $attributeCode !== '' && $this->isMatchingValue(
            $condition,
            $attributeCode,
            $condition->getAttributeField() === Condition::FIELD_ADDRESS_ATTRIBUTE ? $addressData : $customerData
        );
    }

    /**
     * Compares a value of the data with the operator and the value of a condition.
     *
     * @param Condition $condition
     * @param string $name
     * @param DataObject $data
     *
     * @return bool
     */
    private function isMatchingValue(Condition $condition, string $name, DataObject $data): bool
    {
        $ruleCondition = $this->ruleConditionFactory->create();
        $ruleCondition->setData('attribute', $name);
        $ruleCondition->setData('operator', $condition->getData('operator'));
        $ruleCondition->setData('value', $condition->getData('value'));

        return $ruleCondition->validateCustomer($data);
    }

    /**
     * Checks if a custom condition applies. Conditions of removed modules never apply.
     *
     * @param Condition $condition
     * @param DataObject $data
     *
     * @return bool
     */
    private function isMatchingCustomCondition(Condition $condition, DataObject $data): bool
    {
        $name = $condition->getCheckedAttributeCode();
        $model = $this->getCustomFieldData()[$name]['model'] ?? null;
        $customCondition = $model === null ? null : $this->objectManager->create($model);

        if ($customCondition instanceof Value) {
            return $this->isMatchingValue(
                $condition,
                'value',
                new DataObject(['value' => $customCondition->getValue($data)])
            );
        }

        if (! $customCondition instanceof CustomCondition) {
            $this->logging->error(sprintf('Unknown custom condition of a payment rule: %s', $name));

            return false;
        }

        return $customCondition->validateCustomer($data);
    }
}
