<?php

declare(strict_types=1);

namespace James2001\Bundle\OdtBundle\Tests\Functional;

use James2001\Bundle\OdtBundle\Factory;
use PHPUnit\Framework\TestCase;

class BundleTest extends TestCase
{
    public function testBundleBootsInASymfonyApplication(): void
    {
        $kernel = new TestKernel('test', true);
        $kernel->boot();

        $container = $kernel->getContainer();

        $this->assertInstanceOf(Factory::class, $container->get('james2001_odt.factory'));
        $this->assertSame($container->get('james2001_odt.factory'), $container->get(FactoryConsumer::class)->factory);

        $kernel->shutdown();
    }
}
