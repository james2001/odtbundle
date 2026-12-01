<?php

declare(strict_types=1);

namespace James2001\Bundle\OdtBundle\Tests;

use James2001\Bundle\OdtBundle\Factory;
use James2001\Bundle\OdtBundle\James2001OdtBundle;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class BundleExtensionTest extends TestCase
{
    public function testExtensionAlias(): void
    {
        $this->assertSame('james2001_odt', (new James2001OdtBundle())->getContainerExtension()?->getAlias());
    }

    public function testFactoryServiceIsRegistered(): void
    {
        $container = $this->createContainer();
        $container->compile();

        $this->assertInstanceOf(Factory::class, $container->get('james2001_odt.factory'));
    }

    public function testFactoryCanBeAutowired(): void
    {
        $container = $this->createContainer();

        $this->assertTrue($container->hasAlias(Factory::class));
        $this->assertSame('james2001_odt.factory', (string) $container->getAlias(Factory::class));
    }

    private function createContainer(): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.environment', 'test');
        $container->setParameter('kernel.build_dir', sys_get_temp_dir());
        $extension = (new James2001OdtBundle())->getContainerExtension();
        $this->assertNotNull($extension);
        $extension->load([[]], $container);

        return $container;
    }
}
