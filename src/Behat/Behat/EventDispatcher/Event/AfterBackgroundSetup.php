<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Behat\EventDispatcher\Event;

use Behat\Gherkin\Node\BackgroundNode;
use Behat\Gherkin\Node\FeatureNode;
use Behat\Testwork\Deprecation\DeprecationCollector;
use Behat\Testwork\Environment\Environment;
use Behat\Testwork\EventDispatcher\Event\AfterSetup;
use Behat\Testwork\Tester\Setup\Setup;

/**
 * Represents an event right after background was setup for testing.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * @api
 */
final class AfterBackgroundSetup extends BackgroundTested implements AfterSetup
{
    /**
     * Initializes event.
     */
    public function __construct(
        Environment $env,
        private readonly FeatureNode $feature,
        private readonly BackgroundNode $background,
        private readonly Setup $setup,
    ) {
        parent::__construct($env);
    }

    /**
     * Returns feature.
     */
    public function getFeature(): FeatureNode
    {
        return $this->feature;
    }

    /**
     * Returns scenario node.
     *
     * @deprecated Use getBackground() instead
     */
    public function getScenario(): BackgroundNode
    {
        DeprecationCollector::trigger(__METHOD__.' is deprecated - use getBackground() instead. This method and the ScenarioLikeInterface will be removed in 4.0');

        return $this->background;
    }

    /**
     * Returns background node.
     */
    public function getBackground(): BackgroundNode
    {
        return $this->background;
    }

    /**
     * Returns current test setup.
     */
    public function getSetup(): Setup
    {
        return $this->setup;
    }
}
