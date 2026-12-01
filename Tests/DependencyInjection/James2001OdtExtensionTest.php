<?php

namespace James2001\Bundle\OdtBundle\Tests\DependencyInjection;

use James2001\Bundle\OdtBundle\DependencyInjection\James2001OdtExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class James2001OdtExtensionTest extends TestCase
{
    public function testFactoryServiceIsRegistered()
    {
        $container = new ContainerBuilder();
        $extension = new James2001OdtExtension();
        $extension->load(array(array()), $container);
        $container->compile();

        $this->assertInstanceOf('James2001\Bundle\OdtBundle\Factory', $container->get('james2001_odt.factory'));
        $this->assertSame($container->get('james2001_odt.factory'), $container->get('James2001\Bundle\OdtBundle\Factory'));
    }
}
