<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Behat\Definition\Call;

/**
 * Then steps definition.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
final class Then extends RuntimeDefinition
{
    public const KEYWORD = 'Then';

    /**
     * Initializes definition.
     */
    public function __construct(string $pattern, callable $callable, ?string $description = null)
    {
        parent::__construct(self::KEYWORD, $pattern, $callable, $description);
    }
}
