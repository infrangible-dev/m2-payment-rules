<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Test\Unit\Model\Config\Custom;

use DOMDocument;
use Infrangible\PaymentRules\Model\Config\Custom\Converter;
use PHPUnit\Framework\TestCase;

/**
 * Tests the configuration of custom conditions.
 */
class ConverterTest extends TestCase
{
    /**
     * Incomplete conditions are ignored.
     *
     * @return void
     */
    public function testConvert(): void
    {
        $document = new DOMDocument();
        $document->loadXML(
            '<config><custom_field name="a"><label>A</label><model>Vendor\A</model></custom_field>' .
            '<custom_field name="b"><label>B</label></custom_field></config>'
        );

        $this->assertSame(
            ['a' => ['label' => 'A', 'model' => 'Vendor\A']],
            (new Converter())->convert($document)
        );
    }
}
