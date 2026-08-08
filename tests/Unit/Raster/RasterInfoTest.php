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

namespace FundiStadi\GDALBundle\Tests\Unit\Raster;

use FundiStadi\GDALBundle\Raster\RasterInfo;
use PHPUnit\Framework\TestCase;

/**
 * RasterInfo hydrates from `gdalinfo -json` output (fixture captured from a real
 * run) — the typed face of raster inspection.
 */
final class RasterInfoTest extends TestCase
{
    private function fixture(): string
    {
        return (string) file_get_contents(__DIR__.'/../../Fixtures/gdalinfo.json');
    }

    public function testItReadsSizeDriverAndBands(): void
    {
        $info = RasterInfo::fromJson($this->fixture());

        self::assertSame(4357, $info->width);
        self::assertSame(4457, $info->height);
        self::assertSame('GTiff', $info->driver);
        self::assertSame(1, $info->bandCount);
    }

    public function testItReadsBandTypeAndNodata(): void
    {
        $info = RasterInfo::fromJson($this->fixture());

        self::assertSame('Byte', $info->bands[0]->type);
        self::assertSame(255.0, $info->bands[0]->noDataValue);
    }

    public function testABandWithoutNodataYieldsNull(): void
    {
        $info = RasterInfo::fromJson((string) json_encode([
            'driverShortName' => 'GTiff',
            'size' => [2, 3],
            'bands' => [['band' => 1, 'type' => 'Float32']],
        ]));

        self::assertNull($info->bands[0]->noDataValue);
    }

    public function testInvalidJsonIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        RasterInfo::fromJson('not json');
    }

    public function testJsonWithoutASizeIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        RasterInfo::fromJson('{"driverShortName":"GTiff"}');
    }
}
