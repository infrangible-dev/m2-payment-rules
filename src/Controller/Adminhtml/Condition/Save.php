<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Controller\Adminhtml\Condition;

use Infrangible\BackendWidget\Model\Backend\Session;
use Infrangible\Core\Helper\Instances;
use Infrangible\Core\Helper\Registry;
use Infrangible\PaymentRules\Model\ResourceModel\Rule as RuleResource;
use Infrangible\PaymentRules\Model\RuleFactory;
use Infrangible\PaymentRules\Traits\Condition;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Psr\Log\LoggerInterface;

/**
 * Saves a condition.
 */
class Save extends \Infrangible\BackendWidget\Controller\Backend\Object\Save
{
    use Condition;

    /**
     * @param Registry $registryHelper
     * @param Instances $instanceHelper
     * @param Context $context
     * @param LoggerInterface $logging
     * @param Session $session
     * @param RuleFactory $ruleFactory
     * @param RuleResource $ruleResource
     */
    public function __construct(
        Registry $registryHelper,
        Instances $instanceHelper,
        Context $context,
        LoggerInterface $logging,
        Session $session,
        protected RuleFactory $ruleFactory,
        protected RuleResource $ruleResource
    ) {
        parent::__construct($registryHelper, $instanceHelper, $context, $logging, $session);
    }

    /**
     * Sets the rule of a new condition; an exception is shown as message above the form.
     *
     * @param AbstractModel $object
     *
     * @return void
     * @throws LocalizedException
     */
    protected function beforeSave(AbstractModel $object): void
    {
        if (! $object->isObjectNew()) {
            return;
        }

        $ruleId = $this->getRequest()->getParam('rule_id');
        $rule = $this->ruleFactory->create();
        $this->ruleResource->load($rule, $ruleId);

        if (! $rule->getId()) {
            throw new LocalizedException(
                __(sprintf((string)__('Unable to find the rule with id: %s!'), is_scalar($ruleId) ? (int)$ruleId : 0))
            );
        }

        $object->setData('rule_id', $rule->getId());
    }

    /**
     * Returns the message after adding.
     *
     * @return string
     */
    protected function getObjectCreatedMessage(): string
    {
        return (string)__('The condition has been created.');
    }

    /**
     * Returns the message after editing.
     *
     * @return string
     */
    protected function getObjectUpdatedMessage(): string
    {
        return (string)__('The condition has been updated.');
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getIndexUrlParams(): array
    {
        return ['id' => $this->getRequest()->getParam('rule_id')];
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getAddUrlParams(): array
    {
        return ['rule_id' => $this->getRequest()->getParam('rule_id')];
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getEditUrlParams(): array
    {
        return ['rule_id' => $this->getRequest()->getParam('rule_id')];
    }
}
