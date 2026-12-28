<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Controller\Adminhtml\Condition;

use Infrangible\PaymentRules\Model\ResourceModel\Rule as RuleResource;
use Infrangible\PaymentRules\Model\RuleFactory;
use Infrangible\PaymentRules\Traits\Condition;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;

/**
 * Shows the grid of the conditions of a rule.
 */
class Index extends \Infrangible\BackendWidget\Controller\Backend\Object\Index
{
    use Condition;

    /**
     * @param Context $context
     * @param RuleFactory $ruleFactory
     * @param RuleResource $ruleResource
     */
    public function __construct(
        Context $context,
        protected RuleFactory $ruleFactory,
        protected RuleResource $ruleResource
    ) {
        parent::__construct($context);
    }

    /**
     * Shows the rules instead if the rule does not exist.
     *
     * @param RequestInterface $request
     *
     * @return ResultInterface|ResponseInterface
     */
    public function dispatch(RequestInterface $request): ResultInterface|ResponseInterface
    {
        $ruleId = $request->getParam('id');
        $ruleId = is_scalar($ruleId) ? (int)$ruleId : 0;
        $rule = $this->ruleFactory->create();
        $this->ruleResource->load($rule, $ruleId);

        if ($rule->getId() || ! $this->_isAllowed()) {
            return parent::dispatch($request);
        }

        $this->addErrorMessage(sprintf((string)__('Unable to find the rule with id: %s!'), $ruleId));
        $this->redirect('*/rule/index', []);

        return $this->getResponse();
    }

    /**
     * Returns to the rules.
     *
     * @return string
     */
    protected function getBackUrlRoute(): string
    {
        return '*/rule/index';
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getGridUrlParams(): array
    {
        return ['id' => $this->getRequest()->getParam('id')];
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getAddUrlParams(): array
    {
        return ['rule_id' => $this->getRequest()->getParam('id')];
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getEditUrlParams(): array
    {
        return ['rule_id' => $this->getRequest()->getParam('id')];
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getDeleteUrlParams(): array
    {
        return ['rule_id' => $this->getRequest()->getParam('id')];
    }

    /**
     * Keeps the rule in the address.
     *
     * @return array
     * @phpstan-return array<string, mixed>
     */
    protected function getMassDeleteUrlParams(): array
    {
        return ['rule_id' => $this->getRequest()->getParam('id')];
    }
}
