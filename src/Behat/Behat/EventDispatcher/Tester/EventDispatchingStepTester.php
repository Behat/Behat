<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Behat\EventDispatcher\Tester;

use Behat\Behat\EventDispatcher\Event\AfterStepSetup;
use Behat\Behat\EventDispatcher\Event\AfterStepTested;
use Behat\Behat\EventDispatcher\Event\BeforeStepTeardown;
use Behat\Behat\EventDispatcher\Event\BeforeStepTested;
use Behat\Behat\Tester\Result\StepResult;
use Behat\Behat\Tester\StepTester;
use Behat\Gherkin\Node\FeatureNode;
use Behat\Gherkin\Node\StepNode;
use Behat\Testwork\Environment\Environment;
use Behat\Testwork\Tester\Setup\Setup;
use Behat\Testwork\Tester\Setup\Teardown;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

/**
 * Step tester dispatching BEFORE/AFTER events during tests.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
final class EventDispatchingStepTester implements StepTester
{
    /**
     * Initializes tester.
     */
    public function __construct(
        private readonly StepTester $baseTester,
        private readonly EventDispatcherInterface $eventDispatcher,
    ) {
    }

    public function setUp(Environment $env, FeatureNode $feature, StepNode $step, bool $skip): Setup
    {
        $event = new BeforeStepTested($env, $feature, $step);

        $this->eventDispatcher->dispatch($event, BeforeStepTested::BEFORE);

        $setup = $this->baseTester->setUp($env, $feature, $step, $skip);

        $event = new AfterStepSetup($env, $feature, $step, $setup);

        $this->eventDispatcher->dispatch($event, AfterStepSetup::AFTER_SETUP);

        return $setup;
    }

    public function test(Environment $env, FeatureNode $feature, StepNode $step, bool $skip): StepResult
    {
        return $this->baseTester->test($env, $feature, $step, $skip);
    }

    public function tearDown(Environment $env, FeatureNode $feature, StepNode $step, bool $skip, StepResult $result): Teardown
    {
        $event = new BeforeStepTeardown($env, $feature, $step, $result);

        $this->eventDispatcher->dispatch($event, BeforeStepTeardown::BEFORE_TEARDOWN);

        $teardown = $this->baseTester->tearDown($env, $feature, $step, $skip, $result);

        $event = new AfterStepTested($env, $feature, $step, $result, $teardown);

        $this->eventDispatcher->dispatch($event, AfterStepTested::AFTER);

        return $teardown;
    }
}
