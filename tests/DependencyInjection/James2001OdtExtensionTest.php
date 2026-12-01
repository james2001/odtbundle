<?php

namespace James2001\Bundle\OdtBundle\Tests\DependencyInjection;

use James2001\Bundle\OdtBundle\DependencyInjection\James2001OdtExtension;
use James2001\Bundle\OdtBundle\Factory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class James2001OdtExtensionTest extends TestCase
{
    public function testFactoryServiceIsRegistered(): void
    {
        $container = new ContainerBuilder();
        (new James2001OdtExtension())->load([[]], $container);
        $container->compile();

        $this->assertInstanceOf(Factory::class, $container->get('james2001_odt.factory'));
    }

    public function testFactoryCanBeAutowired(): void
    {
        $container = new ContainerBuilder();
        (new James2001OdtExtension())->load([[]], $container);

        $this->assertTrue($container->hasAlias(Factory::class));
        $this->assertSame('james2001_odt.factory', (string) $container->getAlias(Factory::class));
    }
}
