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

namespace FundiStadi\GDALBundle\Process;

use FundiStadi\GDALBundle\Exception\GdalNotFoundException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * Finds the GDAL COMPILED binaries — from a configured directory, else PATH.
 * By design this bundle never touches GDAL's Python scripts (gdal_polygonize.py
 * and friends): they depend on a Python↔libgdal binding pair that breaks easily
 * on user machines, while the C tools are self-contained.
 */
final class GdalBinaryLocator
{
    public function __construct(private readonly ?string $binaryDir = null)
    {
    }

    public function has(string $binary): bool
    {
        return null !== $this->find($binary);
    }

    /**
     * @throws GdalNotFoundException
     */
    public function locate(string $binary): string
    {
        return $this->find($binary) ?? throw GdalNotFoundException::forBinary($binary);
    }

    public function version(): GdalVersion
    {
        $process = new Process([$this->locate('gdalinfo'), '--version']);
        $process->mustRun();

        return GdalVersion::fromString($process->getOutput());
    }

    private function find(string $binary): ?string
    {
        if (str_ends_with($binary, '.py')) {
            throw new \InvalidArgumentException(\sprintf('Refusing to locate "%s": GDAL Python scripts are out of this bundle\'s scope (compiled tools only).', $binary));
        }
        if (null !== $this->binaryDir) {
            $candidate = rtrim($this->binaryDir, '/').'/'.$binary;

            return is_file($candidate) && is_executable($candidate) ? $candidate : null;
        }

        return new ExecutableFinder()->find($binary);
    }
}
