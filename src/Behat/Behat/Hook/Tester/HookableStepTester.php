<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Behat\Hook\Tester;

use Behat\Behat\Hook\Scope\AfterStepScope;
use Behat\Behat\Hook\Scope\BeforeStepScope;
use Behat\Behat\Tester\Result\StepResult;
use Behat\Behat\Tester\StepTester;
use Behat\Gherkin\Node\FeatureNode;
use Behat\Gherkin\Node\StepNode;
use Behat\Testwork\Environment\Environment;
use Behat\Testwork\Hook\HookDispatcher;
use Behat\Testwork\Hook\Tester\Setup\HookedSetup;
use Behat\Testwork\Hook\Tester\Setup\HookedTeardown;
use Behat\Testwork\Tester\Setup\Setup;
use Behat\Testwork\Tester\Setup\Teardown;

/**
 * Step tester which dispatches hooks during its execution.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
final class HookableStepTester implements StepTester
{
    /**
     * Initializes tester.
     */
    public function __construct(
        private readonly StepTester $baseTester,
        private readonly HookDispatcher $hookDispatcher,
    ) {
    }

    public function setUp(Environment $env, FeatureNode $feature, StepNode $step, bool $skip): Setup
    {
        $setup = $this->baseTester->setUp($env, $feature, $step, $skip);

        if ($skip) {
            return $setup;
        }

        $scope = new BeforeStepScope($env, $feature, $step);
        $hookCallResults = $this->hookDispatcher->dispatchScopeHooks($scope);

        return new HookedSetup($setup, $hookCallResults);
    }

    public function test(Environment $env, FeatureNode $feature, StepNode $step, bool $skip): StepResult
    {
        return $this->baseTester->test($env, $feature, $step, $skip);
    }

    public function tearDown(Environment $env, FeatureNode $feature, StepNode $step, bool $skip, StepResult $result): Teardown
    {
        $teardown = $this->baseTester->tearDown($env, $feature, $step, $skip, $result);

        if ($skip) {
            return $teardown;
        }

        $scope = new AfterStepScope($env, $feature, $step, $result);
        $hookCallResults = $this->hookDispatcher->dispatchScopeHooks($scope);

        return new HookedTeardown($teardown, $hookCallResults);
    }
}
