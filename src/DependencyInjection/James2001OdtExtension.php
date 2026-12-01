<?php

namespace James2001\Bundle\OdtBundle\DependencyInjection;

use James2001\Bundle\OdtBundle\Factory;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;

class James2001OdtExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $this->processConfiguration(new Configuration(), $configs);

        $container->register('james2001_odt.factory', Factory::class)
            ->setPublic(true);
        $container->setAlias(Factory::class, 'james2001_odt.factory')
            ->setPublic(false);
    }
}
