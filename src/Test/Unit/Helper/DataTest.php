<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Test\Unit\Helper;

use FeWeDev\Base\Variables;
use Infrangible\PaymentRules\Helper\Data;
use Infrangible\PaymentRules\Model\Condition;
use Infrangible\PaymentRules\Model\Config\Custom;
use Infrangible\PaymentRules\Model\QuoteData;
use Infrangible\PaymentRules\Model\ResourceModel\Condition\Collection as ConditionCollection;
use Infrangible\PaymentRules\Model\ResourceModel\Rule\Collection;
use Infrangible\PaymentRules\Model\ResourceModel\Rule\CollectionFactory;
use Infrangible\PaymentRules\Model\Rule;
use Infrangible\PaymentRules\Model\Rule\Condition as RuleCondition;
use Infrangible\PaymentRules\Model\Rule\ConditionFactory;
use Infrangible\PaymentRules\Model\Rule\Condition\CompletedOrders;
use Infrangible\PaymentRules\Model\Rule\Condition\Custom as CustomCondition;
use Infrangible\PaymentRules\Model\Rule\Condition\LoggedIn;
use Infrangible\PaymentRules\Model\Rule\Condition\Value;
use Magento\Framework\DataObject;
use Magento\Framework\ObjectManagerInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address;
use Magento\Store\Model\Store;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/**
 * Tests which payment methods the rules allow.
 */
#[AllowMockObjectsWithoutExpectations]
class DataTest extends TestCase
{
    /**
     * Restrictions hide a payment method, permissions show it.
     *
     * @dataProvider getRules
     *
     * @param array $rules
     * @param bool $expectedResult
     *
     * @phpstan-param array<int, array{int, array<int, array<string, string>>}> $rules
     *
     * @return void
     */
    #[DataProvider('getRules')]
    public function testIsPaymentMethodAllowed(array $rules, bool $expectedResult): void
    {
        $store = $this->createStub(Store::class);
        $store->method('getWebsiteId')->willReturn('1');

        $quote = $this->createStub(Quote::class);
        $quote->method('getStore')->willReturn($store);
        $quote->method('getBillingAddress')->willReturn($this->createStub(Address::class));

        $this->assertSame($expectedResult, $this->createHelper($rules)->isPaymentMethodAllowed($quote, 'checkmo'));
    }

    /**
     * Returns rules for a logged in customer with the name "Eva" and the city "Bonn" and the expected result.
     *
     * @return array<string, array{array<int, array{int, array<int, array<string, string>>}>, bool}>
     */
    public static function getRules(): array
    {
        $eva = ['attribute_code' => 'firstname', 'value' => 'Eva'];
        $bonn = ['address_attribute_code' => 'city', 'value' => 'Bonn'];
        $other = ['address_attribute_code' => 'city', 'value' => 'Ulm'];
        $loggedIn = ['custom_attribute' => 'loggedin'];
        $twoOrders = ['custom_attribute' => 'orders', 'value' => '2'];
        $threeOrders = ['custom_attribute' => 'orders', 'value' => '3'];

        return [
            'no rules'                      => [[], true],
            'restriction'                   => [[[1, [$eva]]], false],
            'restriction that is not met'   => [[[1, [$other]]], true],
            'one condition is not met'      => [[[1, [$eva, $other]]], true],
            'permission'                    => [[[2, [$bonn]]], true],
            'permission that is not met'    => [[[2, [$other]]], false],
            'one of several permissions'    => [[[2, [$other]], [2, [$eva]]], true],
            'permission after restriction'  => [[[1, [$eva]], [2, [$bonn]]], true],
            'custom condition'              => [[[1, [$loggedIn]]], false],
            'custom value'                  => [[[1, [$twoOrders]]], false],
            'custom value that is not met'  => [[[1, [$threeOrders]]], true],
            'unknown custom condition'      => [[[1, [['custom_attribute' => 'removed']]]], true],
            'restriction without condition' => [[[1, []]], true],
            'permission without condition'  => [[[2, []]], false]
        ];
    }

    /**
     * Creates the helper with rules.
     *
     * @param array $rules
     * @phpstan-param array<int, array{int, array<int, array<string, string>>}> $rules
     *
     * @return Data
     */
    private function createHelper(array $rules): Data
    {
        $config = $this->createStub(Custom::class);
        $config->method('get')->willReturn(
            [
                'loggedin' => ['label' => 'Logged In', 'model' => LoggedIn::class],
                'orders'   => ['label' => 'Orders', 'model' => CompletedOrders::class]
            ]
        );

        $completedOrders = $this->createStub(CompletedOrders::class);
        $completedOrders->method('getValue')->willReturn(2);

        $collection = $this->createStub(Collection::class);
        $collection->method('getItems')->willReturn(
            array_map(fn(array $rule): Rule => $this->createRule($rule[0], $rule[1]), $rules)
        );

        $collectionFactory = $this->createStub(CollectionFactory::class);
        $collectionFactory->method('create')->willReturn($collection);

        $conditionFactory = $this->createStub(ConditionFactory::class);
        $conditionFactory->method('create')->willReturnCallback(fn(): RuleCondition => $this->createRuleCondition());

        $objectManager = $this->createStub(ObjectManagerInterface::class);
        $objectManager->method('create')->willReturnCallback(
            static fn(string $model): CustomCondition|Value =>
                $model === LoggedIn::class ? new LoggedIn() : $completedOrders
        );

        $quoteData = $this->createStub(QuoteData::class);
        $quoteData->method('getCustomerData')->willReturn(new DataObject(['firstname' => 'Eva']));
        $quoteData->method('getAddressData')->willReturn(new DataObject(['city' => 'Bonn']));
        $quoteData->method('getCombinedData')->willReturn(new DataObject(['is_logged_in' => true]));

        return new Data(
            $config,
            $collectionFactory,
            $conditionFactory,
            $objectManager,
            $quoteData,
            new Variables(),
            $this->createStub(LoggerInterface::class)
        );
    }

    /**
     * Creates a rule.
     *
     * @param int $type
     * @param array $conditions
     *
     * @phpstan-param array<int, array<string, string>> $conditions
     *
     * @return Rule
     */
    private function createRule(int $type, array $conditions): Rule
    {
        $items = [];

        foreach ($conditions as $data) {
            $condition = $this->getMockBuilder(Condition::class)
                ->disableOriginalConstructor()
                ->onlyMethods([])
                ->getMock();
            $condition->setData($data);

            $items[] = $condition;
        }

        $collection = $this->createStub(ConditionCollection::class);
        $collection->method('getItems')->willReturn($items);

        $rule = $this->createStub(Rule::class);
        $rule->method('getData')->willReturn((string)$type);
        $rule->method('getConditions')->willReturn($collection);

        return $rule;
    }

    /**
     * Creates a condition that compares values without the operators of Magento.
     *
     * @return RuleCondition
     */
    private function createRuleCondition(): RuleCondition
    {
        $condition = $this->getMockBuilder(RuleCondition::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['validateAttribute'])
            ->getMock();
        $condition->method('validateAttribute')->willReturnCallback(
            static fn(mixed $value): bool => is_scalar($value) && (string)$value === $condition->getData('value')
        );

        return $condition;
    }
}
