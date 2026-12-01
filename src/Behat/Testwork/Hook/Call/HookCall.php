<?php

declare(strict_types=1);

/*
 * This file is part of the Behat Testwork.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Testwork\Hook\Call;

use Behat\Testwork\Environment\Call\EnvironmentCall;
use Behat\Testwork\Hook\Hook;
use Behat\Testwork\Hook\Scope\HookScope;

/**
 * Represents a hook call.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
final class HookCall extends EnvironmentCall
{
    private readonly HookScope $scope;

    /**
     * Initializes hook call.
     */
    public function __construct(HookScope $scope, Hook $hook, ?int $errorReportingLevel = null)
    {
        parent::__construct($scope->getEnvironment(), $hook, [$scope], $errorReportingLevel);

        $this->scope = $scope;
    }

    /**
     * Returns hook scope.
     */
    public function getScope(): HookScope
    {
        return $this->scope;
    }
}
