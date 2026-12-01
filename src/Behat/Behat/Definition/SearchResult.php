<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Behat\Definition;

/**
 * Step definition search result.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * @api
 */
final class SearchResult
{
    /**
     * Registers search match.
     *
     * @api
     *
     * @param mixed[]|null $arguments
     */
    public function __construct(
        private readonly ?Definition $definition = null,
        private readonly ?string $matchedText = null,
        private readonly ?array $arguments = null,
    ) {
    }

    /**
     * Checks if result contains a match.
     */
    public function hasMatch(): bool
    {
        return $this->definition instanceof Definition;
    }

    /**
     * Returns matched definition.
     */
    public function getMatchedDefinition(): ?Definition
    {
        return $this->definition;
    }

    /**
     * Returns matched text.
     */
    public function getMatchedText(): ?string
    {
        return $this->matchedText;
    }

    /**
     * Returns matched definition arguments.
     *
     * @return mixed[]|null
     */
    public function getMatchedArguments(): ?array
    {
        return $this->arguments;
    }
}
