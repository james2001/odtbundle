<?php

declare(strict_types=1);

namespace James2001\Bundle\OdtBundle\Tests\Functional;

use James2001\Bundle\OdtBundle\Factory;

/**
 * A service of the application that asks for the factory through autowiring.
 */
class FactoryConsumer
{
    public function __construct(public readonly Factory $factory)
    {
    }
}
