<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Behat\Context\Argument;

use Behat\Testwork\Environment\Environment;

/**
 * Composite factory. Delegates to other (registered) factories to do the job.
 *
 * @see ContextEnvironmentHandler
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
final class CompositeArgumentResolverFactory implements ArgumentResolverFactory
{
    /**
     * @var list<ArgumentResolverFactory>
     */
    private array $factories = [];

    /**
     * Registers factory.
     */
    public function registerFactory(ArgumentResolverFactory $factory): void
    {
        $this->factories[] = $factory;
    }

    public function createArgumentResolvers(Environment $environment): array
    {
        return array_reduce(
            $this->factories,
            fn (array $resolvers, ArgumentResolverFactory $factory): array => array_merge($resolvers, $factory->createArgumentResolvers($environment)),
            []
        );
    }
}
