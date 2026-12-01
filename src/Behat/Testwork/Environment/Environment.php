<?php

declare(strict_types=1);

/*
 * This file is part of the Behat Testwork.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Testwork\Environment;

use Behat\Testwork\Call\Callee;
use Behat\Testwork\Suite\Suite;

/**
 * Represents Testwork test environment.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * @api
 */
interface Environment
{
    /**
     * Returns environment suite.
     *
     * @return Suite
     */
    public function getSuite();

    /**
     * Creates callable using provided Callee.
     *
     * @return callable
     */
    public function bindCallee(Callee $callee);
}
