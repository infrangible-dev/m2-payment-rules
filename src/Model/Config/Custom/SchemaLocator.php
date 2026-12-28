<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Model\Config\Custom;

use Magento\Framework\Config\SchemaLocatorInterface;
use Magento\Framework\Module\Dir;
use Magento\Framework\Module\Dir\Reader;

/**
 * Returns the schema of the files payment_rules_attribute.xml.
 */
class SchemaLocator implements SchemaLocatorInterface
{
    /**
     * @param Reader $moduleReader
     */
    public function __construct(protected Reader $moduleReader)
    {
    }

    /**
     * Returns the schema of the merged configuration.
     *
     * @return string|null
     */
    public function getSchema(): ?string
    {
        return $this->moduleReader->getModuleDir(Dir::MODULE_ETC_DIR, 'Infrangible_PaymentRules') .
            '/payment_rules_attribute.xsd';
    }

    /**
     * Returns the schema of a single file.
     *
     * @return string|null
     */
    public function getPerFileSchema(): ?string
    {
        return $this->getSchema();
    }
}
