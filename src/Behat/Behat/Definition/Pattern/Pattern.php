<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Behat\Definition\Pattern;

/**
 * Step definition pattern.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * @api
 */
final class Pattern
{
    /**
     * @api
     */
    public function __construct(
        private readonly string $suggestedMethodName,
        private readonly string $pattern,
        private readonly int $placeholderCount = 0,
    ) {
    }

    public function getSuggestedMethodName(): string
    {
        return $this->suggestedMethodName;
    }

    public function getPattern(): string
    {
        return $this->pattern;
    }

    public function getPlaceholderCount(): int
    {
        return $this->placeholderCount;
    }
}
