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

namespace FundiStadi\GDALBundle\Tests\Integration;

use FundiStadi\GDALBundle\Process\GdalBinaryLocator;
use FundiStadi\GDALBundle\Process\GdalRunner;
use FundiStadi\GDALBundle\Tool\Gdalinfo;
use FundiStadi\GDALBundle\Tool\Gdalwarp;
use PHPUnit\Framework\TestCase;

/**
 * The whole toolchain against REAL GDAL binaries: locate → create a tiny raster
 * → inspect it (typed) → clip it with a cutline. Skips with an actionable
 * message when GDAL isn't installed.
 */
final class GdalToolchainTest extends TestCase
{
    private GdalBinaryLocator $locator;
    private GdalRunner $runner;
    private string $workdir;

    protected function setUp(): void
    {
        $this->locator = new GdalBinaryLocator();
        if (!$this->locator->has('gdalinfo')) {
            self::markTestSkipped('GDAL not installed — brew install gdal / apt install gdal-bin');
        }
        $this->runner = new GdalRunner($this->locator);
        $this->workdir = sys_get_temp_dir().'/gdal-bundle-'.bin2hex(random_bytes(4));
        mkdir($this->workdir);
    }

    protected function tearDown(): void
    {
        array_map(unlink(...), glob($this->workdir.'/*') ?: []);
        rmdir($this->workdir);
    }

    public function testTheLocatorReportsAModernVersion(): void
    {
        $version = $this->locator->version();

        self::assertGreaterThanOrEqual(3, $version->major);
    }

    public function testCreateInspectAndClipARaster(): void
    {
        // A 10×10 Byte raster over a 1°×1° square, value 7, georeferenced WGS84.
        $source = $this->workdir.'/source.tif';
        $this->runner->run([
            'gdal_create', '-of', 'GTiff', '-outsize', '10', '10', '-bands', '1',
            '-burn', '7', '-ot', 'Byte', '-a_srs', 'EPSG:4326',
            '-a_ullr', '35', '-3', '36', '-4', $source,
        ]);

        $info = new Gdalinfo($this->runner)->info($source);
        self::assertSame(10, $info->width);
        self::assertSame(10, $info->height);
        self::assertSame('GTiff', $info->driver);
        self::assertSame('Byte', $info->bands[0]->type);

        // Clip to the west half with a cutline polygon.
        $cutline = $this->workdir.'/cut.geojson';
        file_put_contents($cutline, (string) json_encode([
            'type' => 'Feature',
            'properties' => [],
            'geometry' => [
                'type' => 'Polygon',
                'coordinates' => [[[35.0, -4.0], [35.5, -4.0], [35.5, -3.0], [35.0, -3.0], [35.0, -4.0]]],
            ],
        ]));
        $clipped = $this->workdir.'/clip.tif';
        $this->runner->run(
            Gdalwarp::create()->cutline($cutline)->cropToCutline()->dstNodata(255)->argv($source, $clipped),
        );

        $clipInfo = new Gdalinfo($this->runner)->info($clipped);
        self::assertSame(5, $clipInfo->width);
        self::assertSame(10, $clipInfo->height);
        self::assertSame(255.0, $clipInfo->bands[0]->noDataValue);
    }

    public function testAFailingToolThrowsWithItsStderr(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessageMatches('/gdalinfo/');

        $this->runner->run(['gdalinfo', $this->workdir.'/does-not-exist.tif']);
    }
}
