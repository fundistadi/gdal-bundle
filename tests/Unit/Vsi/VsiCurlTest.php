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

namespace FundiStadi\GDALBundle\Tests\Unit\Vsi;

use FundiStadi\GDALBundle\Vsi\VsiCurl;
use PHPUnit\Framework\TestCase;

/**
 * /vsicurl/ paths let GDAL read remote rasters with HTTP range requests —
 * no download. The helper only wraps http(s) URLs.
 */
final class VsiCurlTest extends TestCase
{
    public function testItWrapsAnHttpsUrl(): void
    {
        self::assertSame(
            '/vsicurl/https://example.org/data/tile.tif',
            VsiCurl::wrap('https://example.org/data/tile.tif'),
        );
    }

    public function testItWrapsAnHttpUrl(): void
    {
        self::assertSame('/vsicurl/http://example.org/t.tif', VsiCurl::wrap('http://example.org/t.tif'));
    }

    public function testANonHttpUrlIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        VsiCurl::wrap('ftp://example.org/t.tif');
    }

    public function testALocalPathIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        VsiCurl::wrap('/tmp/t.tif');
    }
}
