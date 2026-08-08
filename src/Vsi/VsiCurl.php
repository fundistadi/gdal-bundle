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

namespace FundiStadi\GDALBundle\Vsi;

/**
 * GDAL virtual-filesystem path for remote rasters: /vsicurl/ makes every GDAL
 * tool read over HTTP with range requests — a window of a huge GeoTIFF costs a
 * few MB instead of the whole file.
 */
final class VsiCurl
{
    public static function wrap(string $url): string
    {
        if (!str_starts_with($url, 'https://') && !str_starts_with($url, 'http://')) {
            throw new \InvalidArgumentException(\sprintf('/vsicurl/ needs an http(s) URL, got "%s".', $url));
        }

        return '/vsicurl/'.$url;
    }
}
