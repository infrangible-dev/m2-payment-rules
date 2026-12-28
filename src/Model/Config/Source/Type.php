<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Lists the types of rules.
 */
class Type implements OptionSourceInterface
{
    /** @var int */
    public const TYPE_RESTRICTION = 1;

    /** @var int */
    public const TYPE_PERMISSION = 2;

    /**
     * Returns the options for a select field.
     *
     * @return array
     * @phpstan-return array<int, array{value: int|string, label: mixed}>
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
     * @phpstan-return array<int, mixed>
     */
    public function toOptions(): array
    {
        return [self::TYPE_RESTRICTION => __('Restriction'), self::TYPE_PERMISSION => __('Permission')];
    }
}
