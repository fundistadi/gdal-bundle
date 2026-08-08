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

/**
 * Parsed `gdalinfo --version` output, e.g. "GDAL 3.11.3, released 2025/07/01".
 */
final class GdalVersion implements \Stringable
{
    private function __construct(
        public readonly int $major,
        public readonly int $minor,
        public readonly int $patch,
    ) {
    }

    public static function fromString(string $versionLine): self
    {
        if (1 !== preg_match('/GDAL\s+(\d+)\.(\d+)\.(\d+)/', $versionLine, $matches)) {
            throw new \InvalidArgumentException(\sprintf('Unrecognisable GDAL version string: "%s".', $versionLine));
        }

        return new self((int) $matches[1], (int) $matches[2], (int) $matches[3]);
    }

    public function __toString(): string
    {
        return \sprintf('%d.%d.%d', $this->major, $this->minor, $this->patch);
    }
}
