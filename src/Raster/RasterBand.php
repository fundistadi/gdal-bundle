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

namespace FundiStadi\GDALBundle\Raster;

/**
 * One raster band as reported by `gdalinfo -json`.
 */
final class RasterBand
{
    private function __construct(
        public readonly int $number,
        public readonly string $type,
        public readonly ?float $noDataValue,
    ) {
    }

    /**
     * @param array<array-key, mixed> $band
     */
    public static function fromArray(array $band): self
    {
        $number = $band['band'] ?? 0;
        $type = $band['type'] ?? 'unknown';
        $noData = $band['noDataValue'] ?? null;

        return new self(
            \is_int($number) ? $number : 0,
            \is_string($type) ? $type : 'unknown',
            is_numeric($noData) ? (float) $noData : null,
        );
    }
}
