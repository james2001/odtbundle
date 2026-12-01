<?php

namespace James2001\Bundle\OdtBundle\Tests\Functional;

use James2001\Bundle\OdtBundle\Factory;

/**
 * A service of the application that asks for the factory through autowiring.
 */
class FactoryConsumer
{
    public $factory;

    public function __construct(Factory $factory)
    {
        $this->factory = $factory;
    }
}
