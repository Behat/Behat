<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Testwork\Output\Node\EventListener;

use ArrayIterator;
use Behat\Testwork\Event\Event;
use Behat\Testwork\Output\Formatter;
use Countable;
use IteratorAggregate;
use Traversable;

/**
 * Used to compose formatter event listeners.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * @implements IteratorAggregate<int, EventListener>
 */
final class ChainEventListener implements EventListener, Countable, IteratorAggregate
{
    /**
     * Initializes collection.
     *
     * @param EventListener[] $listeners
     */
    public function __construct(
        private readonly array $listeners,
    ) {
    }

    public function listenEvent(Formatter $formatter, Event $event, string $eventName): void
    {
        foreach ($this->listeners as $listener) {
            $listener->listenEvent($formatter, $event, $eventName);
        }
    }

    public function count(): int
    {
        return count($this->listeners);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->listeners);
    }
}
