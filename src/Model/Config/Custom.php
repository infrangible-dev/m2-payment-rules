<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model\Config;

use Infrangible\PaymentRules\Model\Config\Custom\Reader;
use Magento\Framework\Config\CacheInterface;
use Magento\Framework\Config\Data;
use Magento\Framework\Serialize\SerializerInterface;

/**
 * Custom conditions of all modules.
 */
class Custom extends Data
{
    /**
     * @param Reader $reader
     * @param CacheInterface $cache
     * @param SerializerInterface|null $serializer
     */
    public function __construct(Reader $reader, CacheInterface $cache, ?SerializerInterface $serializer = null)
    {
        parent::__construct($reader, $cache, 'payment_rules_attribute', $serializer);
    }
}
