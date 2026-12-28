<?php /** @noinspection PhpDeprecationInspection Magento's model, the parent class, needs the registry. */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model;

use FeWeDev\Base\Variables;
use Infrangible\PaymentRules\Model\ResourceModel\Condition\Collection;
use Infrangible\PaymentRules\Model\ResourceModel\Condition\CollectionFactory;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;

/**
 * Rule that shows or hides a payment method.
 */
class Rule extends AbstractModel
{
    /**
     * @param Context $context
     * @param Registry $registry
     * @param CollectionFactory $conditionCollectionFactory
     * @param Variables $variables
     * @param AbstractResource|null $resource
     * @param AbstractDb|null $resourceCollection
     * @param array $data
     *
     * @phpstan-param AbstractDb<DataObject>|null $resourceCollection
     * @phpstan-param array<string, mixed> $data
     *
     * @throws LocalizedException
     */
    public function __construct(
        Context $context,
        Registry $registry,
        protected CollectionFactory $conditionCollectionFactory,
        protected Variables $variables,
        ?AbstractResource $resource = null,
        ?AbstractDb $resourceCollection = null,
        array $data = []
    ) {
        parent::__construct($context, $registry, $resource, $resourceCollection, $data);
    }

    /**
     * Sets the resource model.
     *
     * @return void
     * @throws LocalizedException
     */
    protected function _construct(): void
    {
        $this->_init(ResourceModel\Rule::class);
    }

    /**
     * Returns the conditions of the rule.
     *
     * @return Collection
     */
    public function getConditions(): Collection
    {
        $collection = $this->conditionCollectionFactory->create();

        $collection->filterByRule($this->variables->intValue($this->getId() ?? 0));

        return $collection;
    }
}
