<?php

declare(strict_types=1);

/*
 * This file is part of the Behat Testwork.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Testwork\Call\Filter;

use Behat\Testwork\Call\Call;
use Behat\Testwork\Call\CallCenter;
use Behat\Testwork\Call\CallResult;

/**
 * Filters call results and produces new ones.
 *
 * @see CallCenter
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
interface ResultFilter
{
    /**
     * Checks if filter supports call result.
     *
     * @param CallResult<Call> $result
     */
    public function supportsResult(CallResult $result): bool;

    /**
     * Filters call result and returns a new result.
     *
     * @template T of Call
     *
     * @param CallResult<T> $result
     *
     * @return CallResult<T>
     */
    public function filterResult(CallResult $result): CallResult;
}
