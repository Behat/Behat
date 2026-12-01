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

use Behat\Behat\EventDispatcher\Event\AfterOutlineSetup;
use Behat\Behat\EventDispatcher\Event\AfterOutlineTested;
use Behat\Behat\EventDispatcher\Event\BeforeOutlineTeardown;
use Behat\Behat\EventDispatcher\Event\BeforeOutlineTested;
use Behat\Behat\Tester\OutlineTester;
use Behat\Gherkin\Node\FeatureNode;
use Behat\Gherkin\Node\OutlineNode;
use Behat\Testwork\Environment\Environment;
use Behat\Testwork\Tester\Result\TestResult;
use Behat\Testwork\Tester\Setup\Setup;
use Behat\Testwork\Tester\Setup\Teardown;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

/**
 * Outline tester dispatching BEFORE/AFTER events during tests.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
final class EventDispatchingOutlineTester implements OutlineTester
{
    /**
     * Initializes tester.
     */
    public function __construct(
        private readonly OutlineTester $baseTester,
        private readonly EventDispatcherInterface $eventDispatcher,
    ) {
    }

    public function setUp(Environment $env, FeatureNode $feature, OutlineNode $outline, bool $skip): Setup
    {
        $event = new BeforeOutlineTested($env, $feature, $outline);

        $this->eventDispatcher->dispatch($event, BeforeOutlineTested::BEFORE);

        $setup = $this->baseTester->setUp($env, $feature, $outline, $skip);

        $event = new AfterOutlineSetup($env, $feature, $outline, $setup);

        $this->eventDispatcher->dispatch($event, AfterOutlineSetup::AFTER_SETUP);

        return $setup;
    }

    public function test(Environment $env, FeatureNode $feature, OutlineNode $outline, bool $skip): TestResult
    {
        return $this->baseTester->test($env, $feature, $outline, $skip);
    }

    public function tearDown(Environment $env, FeatureNode $feature, OutlineNode $outline, bool $skip, TestResult $result): Teardown
    {
        $event = new BeforeOutlineTeardown($env, $feature, $outline, $result);

        $this->eventDispatcher->dispatch($event, BeforeOutlineTeardown::BEFORE_TEARDOWN);

        $teardown = $this->baseTester->tearDown($env, $feature, $outline, $skip, $result);

        $event = new AfterOutlineTested($env, $feature, $outline, $result, $teardown);

        $this->eventDispatcher->dispatch($event, AfterOutlineTested::AFTER);

        return $teardown;
    }
}
