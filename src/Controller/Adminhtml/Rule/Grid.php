<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PaymentRules\Controller\Adminhtml\Rule;

use Infrangible\PaymentRules\Traits\Rule;

/**
 * Reloads the grid of the rules.
 */
class Grid extends \Infrangible\BackendWidget\Controller\Backend\Object\Grid
{
    use Rule;
}
