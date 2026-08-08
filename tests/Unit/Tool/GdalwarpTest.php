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

namespace FundiStadi\GDALBundle\Tests\Unit\Tool;

use FundiStadi\GDALBundle\Tool\Gdalwarp;
use PHPUnit\Framework\TestCase;

/**
 * The builder produces exact gdalwarp argv arrays — the whole contract with the
 * binary, verified without running it.
 */
final class GdalwarpTest extends TestCase
{
    public function testABareWarpIsJustSourceAndDestination(): void
    {
        $argv = Gdalwarp::create()->argv('in.tif', 'out.tif');

        self::assertSame(['gdalwarp', 'in.tif', 'out.tif'], $argv);
    }

    public function testACutlineClipWithNodataAndType(): void
    {
        $argv = Gdalwarp::create()
            ->cutline('boundary.geojson')
            ->cropToCutline()
            ->dstNodata(255)
            ->outputType('Byte')
            ->argv('/vsicurl/https://example.org/tile.tif', 'clip.tif');

        self::assertSame([
            'gdalwarp',
            '-cutline', 'boundary.geojson',
            '-crop_to_cutline',
            '-dstnodata', '255',
            '-ot', 'Byte',
            '/vsicurl/https://example.org/tile.tif',
            'clip.tif',
        ], $argv);
    }

    public function testTargetSrsAndResamplingAndOverwrite(): void
    {
        $argv = Gdalwarp::create()
            ->targetSrs('EPSG:4326')
            ->resampling('near')
            ->overwrite()
            ->argv('in.tif', 'out.tif');

        self::assertSame([
            'gdalwarp',
            '-t_srs', 'EPSG:4326',
            '-r', 'near',
            '-overwrite',
            'in.tif',
            'out.tif',
        ], $argv);
    }

    public function testTheBuilderIsImmutable(): void
    {
        $base = Gdalwarp::create();
        $withCutline = $base->cutline('a.geojson');

        self::assertNotSame($base, $withCutline);
        self::assertSame(['gdalwarp', 'in.tif', 'out.tif'], $base->argv('in.tif', 'out.tif'));
    }
}
