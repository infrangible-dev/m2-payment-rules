<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model\Config\Source;

use Infrangible\PaymentRules\Helper\Data;
use Magento\Framework\Data\OptionSourceInterface;
use Magento\Framework\Phrase;

/**
 * Lists the custom conditions.
 */
class Custom implements OptionSourceInterface
{
    /**
     * @param Data $paymentRulesHelper
     */
    public function __construct(protected Data $paymentRulesHelper)
    {
    }

    /**
     * Returns the options for a select field.
     *
     * @return array
     * @phpstan-return array<int, array{value: string, label: mixed}>
     */
    public function toOptionArray(): array
    {
        $options = [['value' => '', 'label' => __('--Please Select--')]];

        foreach ($this->toOptions() as $value => $label) {
            $options[] = ['value' => $value, 'label' => $label];
        }

        return $options;
    }

    /**
     * Returns the options as value => label.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    public function toOptions(): array
    {
        return array_map(
            // phpcs:ignore Magento2.Translation.ConstantUsage -- the labels are defined in payment_rules_attribute.xml
            static fn(array $data): Phrase => __($data['label']),
            $this->paymentRulesHelper->getCustomFieldData()
        );
    }
}
