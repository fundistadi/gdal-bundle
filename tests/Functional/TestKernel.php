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

namespace FundiStadi\GDALBundle\Tests\Functional;

use FundiStadi\GDALBundle\FundiStadiGDALBundle;
use FundiStadi\GDALBundle\Tool\Gdalinfo;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;

final class TestKernel extends Kernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new FundiStadiGDALBundle();
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'test',
            'test' => true,
            'http_method_override' => false,
            'handle_all_throwables' => true,
            'php_errors' => ['log' => true],
        ]);
        $container->extension('fundi_stadi_gdal', [
            'binary_dir' => '/custom/gdal/bin',
            'timeout' => 120,
        ]);

        // Public handles so the test can pull the (private) services out.
        $container->services()->alias('test.gdalinfo', Gdalinfo::class)->public();
        $container->services()->alias('test.runner', 'fundi_stadi_gdal.runner')->public();
    }

    public function getCacheDir(): string
    {
        return sys_get_temp_dir().'/gdal-bundle-kernel/cache';
    }

    public function getLogDir(): string
    {
        return sys_get_temp_dir().'/gdal-bundle-kernel/log';
    }
}
