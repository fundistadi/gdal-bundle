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

namespace FundiStadi\GDALBundle\Exception;

/**
 * A required GDAL binary is not installed (or not where the bundle was told to
 * look). The message always carries the install hint.
 */
final class GdalNotFoundException extends \RuntimeException
{
    public static function forBinary(string $binary): self
    {
        return new self(\sprintf(
            '"%s" not found — install GDAL (macOS: brew install gdal, Debian/Ubuntu: apt install gdal-bin) or configure the binary directory.',
            $binary,
        ));
    }
}
