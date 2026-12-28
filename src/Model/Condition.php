<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;

/**
 * Condition of a rule. It checks a customer attribute, an address attribute or a custom attribute.
 */
class Condition extends AbstractModel
{
    /** @var string */
    public const FIELD_CUSTOMER_ATTRIBUTE = 'attribute_code';

    /** @var string */
    public const FIELD_ADDRESS_ATTRIBUTE = 'address_attribute_code';

    /** @var string */
    public const FIELD_CUSTOM_ATTRIBUTE = 'custom_attribute';

    /** @var string[] in the order in which they are used if several of them are set */
    public const ATTRIBUTE_FIELDS = [
        self::FIELD_CUSTOM_ATTRIBUTE,
        self::FIELD_CUSTOMER_ATTRIBUTE,
        self::FIELD_ADDRESS_ATTRIBUTE
    ];

    /**
     * Sets the resource model.
     *
     * @return void
     * @throws LocalizedException
     */
    protected function _construct(): void
    {
        $this->_init(ResourceModel\Condition::class);
    }

    /**
     * Returns the field of the attribute that is checked, or null if there is none.
     *
     * @return string|null
     */
    public function getAttributeField(): ?string
    {
        foreach (self::ATTRIBUTE_FIELDS as $fieldName) {
            if ($this->getStringValue($fieldName) !== '') {
                return $fieldName;
            }
        }

        return null;
    }

    /**
     * Returns the code of the attribute that is checked.
     *
     * @return string
     */
    public function getCheckedAttributeCode(): string
    {
        $fieldName = $this->getAttributeField();

        return $fieldName === null ? '' : $this->getStringValue($fieldName);
    }

    /**
     * Checks that the condition has one attribute, and an operator unless it is a custom one.
     *
     * @return self
     * @throws LocalizedException
     */
    public function validateBeforeSave(): self
    {
        $fieldNames = array_filter(
            self::ATTRIBUTE_FIELDS,
            fn(string $fieldName): bool => $this->getStringValue($fieldName) !== ''
        );

        if (count($fieldNames) !== 1) {
            throw new LocalizedException(
                __('Please select either a customer attribute, an address attribute or a custom attribute.')
            );
        }

        if ($this->getAttributeField() !== self::FIELD_CUSTOM_ATTRIBUTE && $this->getStringValue('operator') === '') {
            throw new LocalizedException(__('Please select an operator.'));
        }

        return parent::validateBeforeSave();
    }

    /**
     * Removes the operator and the value of custom attributes, which do not use them.
     *
     * @return self
     */
    public function beforeSave(): self
    {
        foreach (self::ATTRIBUTE_FIELDS as $fieldName) {
            if ($fieldName !== $this->getAttributeField()) {
                $this->setData($fieldName);
            }
        }

        if ($this->getAttributeField() === self::FIELD_CUSTOM_ATTRIBUTE) {
            $this->setData('operator');
            $this->setData('value');
        }

        return parent::beforeSave();
    }

    /**
     * Returns the value of a field as string.
     *
     * @param string $fieldName
     *
     * @return string
     */
    private function getStringValue(string $fieldName): string
    {
        $value = $this->getData($fieldName);

        return is_scalar($value) ? (string)$value : '';
    }
}
