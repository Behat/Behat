<?php

declare(strict_types=1);

/*
 * This file is part of the Behat.
 * (c) Konstantin Kudryashov <ever.zet@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Behat\Testwork\Ordering\Orderer;

use Behat\Testwork\Specification\SpecificationIterator;

/**
 * Algorithm for prioritising Specification execution.
 *
 * @author Ciaran McNulty <mail@ciaranmcnulty.com>
 *
 * @api
 */
interface Orderer
{
    /**
     * @template T
     *
     * @param SpecificationIterator<T>[] $scenarioIterators
     *
     * @return SpecificationIterator<T>[]
     */
    public function order(array $scenarioIterators);

    /**
     * @return string
     */
    public function getName();
}
