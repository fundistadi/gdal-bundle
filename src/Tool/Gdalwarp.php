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

/**
 * Immutable argv builder for gdalwarp — clipping, reprojection and conversion.
 * Building is pure (unit-tested exactly); execution is the runner's job, so the
 * whole contract with the binary is visible in one argv array.
 */
final class Gdalwarp
{
    /**
     * @param list<string> $options
     */
    private function __construct(private readonly array $options = [])
    {
    }

    public static function create(): self
    {
        return new self();
    }

    public function cutline(string $vectorPath): self
    {
        return $this->with('-cutline', $vectorPath);
    }

    public function cropToCutline(): self
    {
        return $this->with('-crop_to_cutline');
    }

    public function dstNodata(int|float $value): self
    {
        return $this->with('-dstnodata', (string) $value);
    }

    public function outputType(string $type): self
    {
        return $this->with('-ot', $type);
    }

    public function targetSrs(string $srs): self
    {
        return $this->with('-t_srs', $srs);
    }

    public function resampling(string $method): self
    {
        return $this->with('-r', $method);
    }

    public function overwrite(): self
    {
        return $this->with('-overwrite');
    }

    /**
     * @return list<string>
     */
    public function argv(string $source, string $destination): array
    {
        return ['gdalwarp', ...$this->options, $source, $destination];
    }

    private function with(string ...$arguments): self
    {
        return new self([...$this->options, ...array_values($arguments)]);
    }
}
