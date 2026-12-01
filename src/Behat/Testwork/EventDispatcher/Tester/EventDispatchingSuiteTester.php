<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Testwork\EventDispatcher\Tester;

use Behat\Testwork\Environment\Environment;
use Behat\Testwork\EventDispatcher\Event\AfterSuiteSetup;
use Behat\Testwork\EventDispatcher\Event\AfterSuiteTested;
use Behat\Testwork\EventDispatcher\Event\BeforeSuiteTeardown;
use Behat\Testwork\EventDispatcher\Event\BeforeSuiteTested;
use Behat\Testwork\Specification\SpecificationIterator;
use Behat\Testwork\Tester\Result\TestResult;
use Behat\Testwork\Tester\Setup\Setup;
use Behat\Testwork\Tester\Setup\Teardown;
use Behat\Testwork\Tester\SuiteTester;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

/**
 * Suite tester dispatching BEFORE/AFTER events during testing.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * @template TSpec
 *
 * @implements SuiteTester<TSpec>
 */
final class EventDispatchingSuiteTester implements SuiteTester
{
    /**
     * Initializes tester.
     *
     * @param SuiteTester<TSpec>       $baseTester
     */
    public function __construct(
        private readonly SuiteTester $baseTester,
        private readonly EventDispatcherInterface $eventDispatcher,
    ) {
    }

    public function setUp(Environment $env, SpecificationIterator $iterator, bool $skip): Setup
    {
        $event = new BeforeSuiteTested($env, $iterator);

        $this->eventDispatcher->dispatch($event, BeforeSuiteTested::BEFORE);

        $setup = $this->baseTester->setUp($env, $iterator, $skip);

        $event = new AfterSuiteSetup($env, $iterator, $setup);

        $this->eventDispatcher->dispatch($event, AfterSuiteSetup::AFTER_SETUP);

        return $setup;
    }

    public function test(Environment $env, SpecificationIterator $iterator, bool $skip = false): TestResult
    {
        return $this->baseTester->test($env, $iterator, $skip);
    }

    public function tearDown(Environment $env, SpecificationIterator $iterator, bool $skip, TestResult $result): Teardown
    {
        $event = new BeforeSuiteTeardown($env, $iterator, $result);
        $this->eventDispatcher->dispatch($event, BeforeSuiteTeardown::BEFORE_TEARDOWN);

        $teardown = $this->baseTester->tearDown($env, $iterator, $skip, $result);

        $event = new AfterSuiteTested($env, $iterator, $result, $teardown);

        $this->eventDispatcher->dispatch($event, AfterSuiteTested::AFTER);

        return $teardown;
    }
}
