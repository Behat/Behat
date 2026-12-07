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

/**
 * Filters call before its being made and returns a new call.
 *
 * @see CallCenter
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
interface CallFilter
{
    /**
     * Checks if filter supports a call.
     */
    public function supportsCall(Call $call): bool;

    /**
     * Filters a call and returns a new one.
     *
     * @template T of Call
     *
     * @param T $call
     *
     * @return T
     */
    public function filterCall(Call $call): Call;
}
