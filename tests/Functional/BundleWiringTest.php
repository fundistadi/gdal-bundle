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

use FundiStadi\GDALBundle\Process\GdalRunner;
use FundiStadi\GDALBundle\Tool\Gdalinfo;
use PHPUnit\Framework\TestCase;

/**
 * The bundle wires itself into a real container: enable it, get typed services.
 */
final class BundleWiringTest extends TestCase
{
    private TestKernel $kernel;

    protected function setUp(): void
    {
        $this->kernel = new TestKernel('test', false);
        $this->kernel->boot();
    }

    protected function tearDown(): void
    {
        $this->kernel->shutdown();
        // The kernel registers an exception handler PHPUnit 13 would flag as risky.
        restore_exception_handler();
    }

    public function testTheToolServicesAreWired(): void
    {
        $container = $this->kernel->getContainer();

        self::assertInstanceOf(Gdalinfo::class, $container->get('test.gdalinfo'));
        self::assertInstanceOf(GdalRunner::class, $container->get('test.runner'));
    }

    public function testTheConfigurationReachesTheLocator(): void
    {
        $container = $this->kernel->getContainer();

        self::assertSame('/custom/gdal/bin', $container->getParameter('fundi_stadi_gdal.binary_dir'));
        self::assertSame(120, $container->getParameter('fundi_stadi_gdal.timeout'));
    }
}
