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

use FundiStadi\GDALBundle\Exception\GdalProcessFailedException;
use Symfony\Component\Process\Process;

/**
 * Executes a GDAL argv (first element = tool name, resolved via the locator) as
 * a supervised child process and returns its stdout. Crash isolation is the
 * point: a failing tool throws a diagnosable exception, it never takes PHP down.
 */
final class GdalRunner
{
    public function __construct(
        private readonly GdalBinaryLocator $locator,
        private readonly int $timeoutSeconds = 3600,
    ) {
    }

    /**
     * @param list<string> $argv e.g. from Gdalwarp::argv() — argv[0] is the tool name
     *
     * @return string the tool's stdout
     */
    public function run(array $argv, ?callable $onOutput = null): string
    {
        if ([] === $argv) {
            throw new \InvalidArgumentException('Empty GDAL argv.');
        }
        $resolved = [$this->locator->locate($argv[0]), ...\array_slice($argv, 1)];

        $process = new Process($resolved, timeout: (float) $this->timeoutSeconds);
        $process->run(null !== $onOutput ? static function (string $type, string $buffer) use ($onOutput): void {
            $onOutput($buffer);
        } : null);

        if (!$process->isSuccessful()) {
            throw GdalProcessFailedException::forProcess($argv, $process->getExitCode() ?? -1, $process->getErrorOutput());
        }

        return $process->getOutput();
    }
}
