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

namespace FundiStadi\GDALBundle\Tool;

use FundiStadi\GDALBundle\Process\GdalRunner;
use FundiStadi\GDALBundle\Raster\RasterInfo;

/**
 * Typed raster inspection: runs `gdalinfo -json` and hydrates {@see RasterInfo}.
 */
final class Gdalinfo
{
    public function __construct(private readonly GdalRunner $runner)
    {
    }

    public function info(string $path): RasterInfo
    {
        return RasterInfo::fromJson($this->runner->run(['gdalinfo', '-json', $path]));
    }
}
