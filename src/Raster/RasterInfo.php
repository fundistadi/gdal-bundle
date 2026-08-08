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
 * Typed view of `gdalinfo -json` output — the structured face of raster
 * inspection, so consumers never parse GDAL text themselves.
 */
final class RasterInfo
{
    /**
     * @param list<RasterBand> $bands
     */
    private function __construct(
        public readonly int $width,
        public readonly int $height,
        public readonly string $driver,
        public readonly array $bands,
    ) {
    }

    public int $bandCount {
        get => \count($this->bands);
    }

    public static function fromJson(string $json): self
    {
        try {
            $data = json_decode($json, true, 512, \JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new \InvalidArgumentException('Not valid gdalinfo JSON: '.$e->getMessage(), previous: $e);
        }
        if (!\is_array($data)) {
            throw new \InvalidArgumentException('gdalinfo JSON must decode to an object.');
        }

        $size = $data['size'] ?? null;
        if (!\is_array($size) || !\is_int($size[0] ?? null) || !\is_int($size[1] ?? null)) {
            throw new \InvalidArgumentException('gdalinfo JSON is missing a [width, height] "size".');
        }

        $driver = $data['driverShortName'] ?? null;

        $bands = [];
        foreach (\is_array($data['bands'] ?? null) ? $data['bands'] : [] as $band) {
            if (\is_array($band)) {
                $bands[] = RasterBand::fromArray($band);
            }
        }

        return new self($size[0], $size[1], \is_string($driver) ? $driver : 'unknown', $bands);
    }
}
