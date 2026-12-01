<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Behat\Context\Snippet\Generator;

use Behat\Behat\Context\Environment\ContextEnvironment;

/**
 * Decorates actual identifier and caches its answers per suite.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
final class CachedContextIdentifier implements TargetContextIdentifier
{
    /**
     * @var array<string, string|null>
     */
    private array $contextClasses = [];

    /**
     * Initialise the identifier.
     */
    public function __construct(
        private readonly TargetContextIdentifier $decoratedIdentifier,
    ) {
    }

    public function guessTargetContextClass(ContextEnvironment $environment): ?string
    {
        $suiteKey = $environment->getSuite()->getName();

        if (array_key_exists($suiteKey, $this->contextClasses)) {
            return $this->contextClasses[$suiteKey];
        }

        return $this->contextClasses[$suiteKey] = $this->decoratedIdentifier->guessTargetContextClass($environment);
    }
}
