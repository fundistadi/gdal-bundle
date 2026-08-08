<?php

declare(strict_types=1);

/*
 * This file is part of the FundiStadi GDAL Bundle.
 *
 * (c) Ezekiel Mjema <https://github.com/eemjema>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace FundiStadi\GDALBundle;

use FundiStadi\GDALBundle\Process\GdalBinaryLocator;
use FundiStadi\GDALBundle\Process\GdalRunner;
use FundiStadi\GDALBundle\Tool\Gdalinfo;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

use function Symfony\Component\DependencyInjection\Loader\Configurator\param;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

/**
 * Typed Symfony services around the GDAL compiled command-line tools. Zero
 * configuration: binaries are found on PATH; set `binary_dir` to pin an install.
 *
 *     fundi_stadi_gdal:
 *         binary_dir: /opt/homebrew/bin   # optional
 *         timeout: 3600                    # per-process seconds
 */
final class FundiStadiGDALBundle extends AbstractBundle
{
    protected string $extensionAlias = 'fundi_stadi_gdal';

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->scalarNode('binary_dir')
                    ->info('Directory holding the GDAL binaries; null = search PATH.')
                    ->defaultNull()
                ->end()
                ->integerNode('timeout')
                    ->info('Per-process timeout in seconds.')
                    ->defaultValue(3600)
                ->end()
            ->end();
    }

    /**
     * @param array{binary_dir: string|null, timeout: int} $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->parameters()
            ->set('fundi_stadi_gdal.binary_dir', $config['binary_dir'])
            ->set('fundi_stadi_gdal.timeout', $config['timeout']);

        $services = $container->services();

        $services->set('fundi_stadi_gdal.locator', GdalBinaryLocator::class)
            ->args([param('fundi_stadi_gdal.binary_dir')]);

        $services->set('fundi_stadi_gdal.runner', GdalRunner::class)
            ->args([service('fundi_stadi_gdal.locator'), param('fundi_stadi_gdal.timeout')]);

        $services->set('fundi_stadi_gdal.gdalinfo', Gdalinfo::class)
            ->args([service('fundi_stadi_gdal.runner')]);

        // Autowiring by type for consuming apps.
        $services->alias(GdalBinaryLocator::class, 'fundi_stadi_gdal.locator');
        $services->alias(GdalRunner::class, 'fundi_stadi_gdal.runner');
        $services->alias(Gdalinfo::class, 'fundi_stadi_gdal.gdalinfo');
    }
}
