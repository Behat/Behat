<?php

declare(strict_types=1);

/*
 * This file is part of the Behat Testwork.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Testwork\Call;

use Exception;

/**
 * Represents result of the call.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * @template-covariant T of Call
 */
final class CallResult
{
    /**
     * Initializes call result.
     *
     * @param T $call
     */
    public function __construct(
        private readonly Call $call,
        private readonly mixed $return,
        private readonly ?Exception $exception = null,
        private readonly ?string $stdOut = null,
    ) {
    }

    /**
     * Returns call.
     *
     * @return T
     */
    public function getCall(): Call
    {
        return $this->call;
    }

    /**
     * Returns call return value.
     */
    public function getReturn(): mixed
    {
        return $this->return;
    }

    /**
     * Check if call thrown exception.
     *
     * @phpstan-assert-if-true Exception $this->exception
     * @phpstan-assert-if-true Exception $this->getException()
     */
    public function hasException(): bool
    {
        return $this->exception instanceof Exception;
    }

    /**
     * Returns exception thrown by call (if any).
     */
    public function getException(): ?Exception
    {
        return $this->exception;
    }

    /**
     * Checks if call produced stdOut.
     */
    public function hasStdOut(): bool
    {
        return null !== $this->stdOut;
    }

    /**
     * Returns stdOut produced by call (if any).
     */
    public function getStdOut(): ?string
    {
        return $this->stdOut;
    }
}
