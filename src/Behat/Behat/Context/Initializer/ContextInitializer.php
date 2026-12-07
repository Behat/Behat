<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Behat\Context\Initializer;

use Behat\Behat\Context\Context;

/**
 * Initializes contexts using custom logic.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * @api
 */
interface ContextInitializer
{
    /**
     * Initializes provided context.
     */
    public function initializeContext(Context $context): void;
}
