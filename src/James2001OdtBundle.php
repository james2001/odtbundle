<?php

declare(strict_types=1);

namespace James2001\Bundle\OdtBundle;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class James2001OdtBundle extends AbstractBundle
{
    /**
     * @param array<string, mixed> $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $builder->register('james2001_odt.factory', Factory::class)
            ->setPublic(true);
        $builder->setAlias(Factory::class, 'james2001_odt.factory')
            ->setPublic(false);
    }
}
