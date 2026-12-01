<?php

declare(strict_types=1);

/*
 * This file is part of the Behat Testwork.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Testwork\ServiceContainer\Exception;

use RuntimeException;

/**
 * Extension exception.
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
class ExtensionException extends RuntimeException implements ServiceContainerException
{
    /**
     * Initializes exception.
     */
    public function __construct(
        string $message,
        private readonly string $extensionName,
    ) {
        parent::__construct($message);
    }

    /**
     * Returns name of the extension that caused exception.
     */
    public function getExtensionName(): string
    {
        return $this->extensionName;
    }
}
