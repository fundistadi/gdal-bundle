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

namespace FundiStadi\GDALBundle\Tests\Unit\Process;

use FundiStadi\GDALBundle\Process\GdalVersion;
use PHPUnit\Framework\TestCase;

final class GdalVersionTest extends TestCase
{
    public function testItParsesTheGdalinfoVersionLine(): void
    {
        $version = GdalVersion::fromString('GDAL 3.11.3, released 2025/07/01');

        self::assertSame(3, $version->major);
        self::assertSame(11, $version->minor);
        self::assertSame(3, $version->patch);
        self::assertSame('3.11.3', (string) $version);
    }

    public function testAnUnrecognisableStringIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        GdalVersion::fromString('no version here');
    }
}
