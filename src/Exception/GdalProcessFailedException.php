<?php

declare(strict_types=1);

namespace FundiStadi\GDALBundle\Exception;

/**
 * A GDAL tool exited non-zero; carries the tool's stderr so failures are
 * diagnosable without re-running by hand.
 */
final class GdalProcessFailedException extends \RuntimeException
{
    /**
     * @param list<string> $argv
     */
    public static function forProcess(array $argv, int $exitCode, string $stderr): self
    {
        return new self(\sprintf(
            "GDAL command failed (exit %d): %s\n%s",
            $exitCode,
            implode(' ', $argv),
            trim($stderr),
        ));
    }
}
