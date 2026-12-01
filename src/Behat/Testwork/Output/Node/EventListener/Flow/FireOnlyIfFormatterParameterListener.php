<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Testwork\Output\Node\EventListener\Flow;

use Behat\Testwork\Event\Event;
use Behat\Testwork\Output\Formatter;
use Behat\Testwork\Output\Node\EventListener\EventListener;

/**
 * Catches all events, but proxies them only if formatter has specific parameter set to a specific value.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
final class FireOnlyIfFormatterParameterListener implements EventListener
{
    /**
     * Initializes listener.
     */
    public function __construct(
        private readonly string $name,
        private readonly mixed $value,
        private readonly EventListener $descendant,
    ) {
    }

    public function listenEvent(Formatter $formatter, Event $event, string $eventName): void
    {
        if ($this->value !== $formatter->getParameter($this->name)) {
            return;
        }

        $this->descendant->listenEvent($formatter, $event, $eventName);
    }
}
