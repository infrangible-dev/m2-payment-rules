<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model\Config\Custom;

use DOMDocument;
use Magento\Framework\Config\ConverterInterface;

/**
 * Converts the files payment_rules_attribute.xml into an array.
 */
class Converter implements ConverterInterface
{
    /**
     * Returns the label and the model for each custom condition.
     *
     * @param DOMDocument $source
     *
     * @return array
     * @phpstan-return array<string, array{label: string, model: string}>
     */
    public function convert($source): array
    {
        $result = [];

        foreach ($source->getElementsByTagName('custom_field') as $element) {
            $name = $element->getAttribute('name');
            $label = trim($element->getElementsByTagName('label')->item(0)->nodeValue ?? '');
            $model = trim($element->getElementsByTagName('model')->item(0)->nodeValue ?? '');

            if ($name !== '' && $label !== '' && $model !== '') {
                $result[$name] = ['label' => $label, 'model' => $model];
            }
        }

        return $result;
    }
}
