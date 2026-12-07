<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Behat\Context\Attribute;

use Behat\Testwork\Call\RuntimeCallee;
use ReflectionMethod;

/**
 * Reads Attributes of a provided context method into a Callee.
 *
 * @see AttributeContextReader
 *
 * @author Konstantin Kudryashov <ever.zet@gmail.com>
 */
interface AttributeReader
{
    /**
     * Reads all callees associated with a provided method.
     *
     * @return list<RuntimeCallee>
     */
    public function readCallees(string $contextClass, ReflectionMethod $method): array;
}
