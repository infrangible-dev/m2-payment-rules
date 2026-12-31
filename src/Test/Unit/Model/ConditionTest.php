<?php /** @noinspection PhpDeprecationInspection The constructor of Magento's models needs the registry. */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Test\Unit\Model;

use Infrangible\PaymentRules\Model\Condition;
use Infrangible\PaymentRules\Model\Config\Custom;
use Infrangible\PaymentRules\Model\ResourceModel\Condition as ConditionResource;
use Magento\Framework\Event\ManagerInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\Context;
use Magento\Framework\Registry;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests which attribute a condition uses.
 */
#[AllowMockObjectsWithoutExpectations]
class ConditionTest extends TestCase
{
    /**
     * The list and the checkout use the same attribute, also of old conditions with several ones.
     *
     * @dataProvider getConditions
     *
     * @param array $data
     * @param string|null $expectedField
     * @param string $expectedCode
     *
     * @phpstan-param array<string, string|null> $data
     *
     * @return void
     */
    #[DataProvider('getConditions')]
    public function testAttribute(array $data, ?string $expectedField, string $expectedCode): void
    {
        $condition = $this->createCondition($data);

        $this->assertSame($expectedField, $condition->getAttributeField());
        $this->assertSame($expectedCode, $condition->getCheckedAttributeCode());
    }

    /**
     * Returns conditions with the used field and attribute.
     *
     * @return array<string, array{array<string, string|null>, string|null, string}>
     */
    public static function getConditions(): array
    {
        return [
            'customer' => [['attribute_code' => 'group_id'], 'attribute_code', 'group_id'],
            'address'  => [
                ['attribute_code' => '', 'address_attribute_code' => 'city'],
                'address_attribute_code',
                'city'
            ],
            'both'     => [
                ['attribute_code' => 'group_id', 'address_attribute_code' => 'city'],
                'attribute_code',
                'group_id'
            ],
            'custom'   => [
                ['attribute_code' => 'group_id', 'custom_attribute' => 'loggedin'],
                'custom_attribute',
                'loggedin'
            ],
            'none'     => [['attribute_code' => null], null, '']
        ];
    }

    /**
     * Incomplete and ambiguous conditions cannot be saved.
     *
     * @dataProvider getInvalidConditions
     *
     * @param array $data
     * @phpstan-param array<string, string> $data
     *
     * @return void
     * @throws LocalizedException
     */
    #[DataProvider('getInvalidConditions')]
    public function testValidateBeforeSave(array $data): void
    {
        $this->expectException(LocalizedException::class);

        $this->createCondition($data)->validateBeforeSave();
    }

    /**
     * Returns conditions that are not valid.
     *
     * @return array<string, array{array<string, string>}>
     */
    public static function getInvalidConditions(): array
    {
        return [
            'no attribute'   => [['operator' => '==', 'value' => '1']],
            'two attributes' => [
                ['attribute_code' => 'group_id', 'address_attribute_code' => 'city', 'operator' => '==']
            ],
            'no operator'    => [['attribute_code' => 'group_id', 'operator' => '', 'value' => '1']]
        ];
    }

    /**
     * Only custom attributes with a value keep the operator and the value, and they need an operator.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testCustomAttributeWithValue(): void
    {
        $data = ['custom_attribute' => 'orders', 'operator' => '>=', 'value' => '3'];

        $this->assertSame('3', $this->createCustomCondition($data, true)->beforeSave()->getData('value'));
        $this->assertNull($this->createCustomCondition($data, false)->beforeSave()->getData('value'));

        $this->expectException(LocalizedException::class);

        $this->createCustomCondition(['custom_attribute' => 'orders'], true)->validateBeforeSave();
    }

    /**
     * Creates a condition with a custom attribute.
     *
     * @param array $data
     * @param bool $isUsingValue
     *
     * @phpstan-param array<string, string> $data
     *
     * @return Condition
     * @throws LocalizedException
     */
    private function createCustomCondition(array $data, bool $isUsingValue): Condition
    {
        $customConfig = $this->createStub(Custom::class);
        $customConfig->method('isUsingValue')->willReturn($isUsingValue);

        $context = $this->createStub(Context::class);
        $context->method('getEventDispatcher')->willReturn($this->createStub(ManagerInterface::class));

        return new Condition(
            $context,
            $this->createStub(Registry::class),
            $customConfig,
            $this->createStub(ConditionResource::class),
            null,
            $data
        );
    }

    /**
     * Creates a condition.
     *
     * @param array $data
     * @phpstan-param array<string, string|null> $data
     *
     * @return Condition
     */
    private function createCondition(array $data): Condition
    {
        $condition = $this->getMockBuilder(Condition::class)
            ->disableOriginalConstructor()
            ->onlyMethods([])
            ->getMock();

        $condition->setData($data);

        return $condition;
    }
}
