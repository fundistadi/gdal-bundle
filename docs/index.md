# FundiStadiGDALBundle documentation

## Architecture

```
Tool\Gdalwarp        pure, immutable argv builder  → ['gdalwarp', '-cutline', …]
Tool\Gdalinfo        typed inspection              → Raster\RasterInfo
Process\GdalRunner   THE single execution point    → symfony/process, no shell
Process\GdalBinaryLocator  binary_dir or PATH; refuses *.py by design
Vsi\VsiCurl          /vsicurl/ remote-raster paths
Exception\*          GdalNotFoundException (install hint), GdalProcessFailedException (argv + stderr)
```

Every OS interaction funnels through `GdalRunner::run(array $argv)`: the locator
resolves `argv[0]` to an absolute path, `symfony/process` fork+execs (arguments
as an array — nothing is ever interpolated into a shell), failures throw with
the exact argv and stderr attached.

## Why no Python tools

GDAL ships two layers: the compiled C/C++ binaries (self-contained; if present,
they work) and Python scripts requiring `osgeo` bindings compiled against the
exact installed libgdal, inside the right interpreter, with a matching numpy.
That triangle breaks constantly on user machines, so this bundle's locator
refuses `*.py` names outright. Polygonize-class needs are covered by loading
rasters into PostGIS (`raster2pgsql`, a C tool that ships with PostGIS) and
`ST_DumpAsPolygons` — or by your own explicitly-managed Python, outside this
bundle's promise.

## Services

| id | class | note |
|---|---|---|
| `fundi_stadi_gdal.locator` | `Process\GdalBinaryLocator` | autowirable by class |
| `fundi_stadi_gdal.runner` | `Process\GdalRunner` | autowirable by class |
| `fundi_stadi_gdal.gdalinfo` | `Tool\Gdalinfo` | autowirable by class |

`Tool\Gdalwarp` is a value object — create it inline, run it via the runner.

## Progress streaming

`GdalRunner::run($argv, onOutput: fn (string $chunk) => …)` receives every
stdout/stderr chunk live — parse gdalwarp's progress dots to drive a UI.

## Testing your integration

The bundle's own suite is the pattern: unit-test your argv expectations (pure),
and integration-test against real binaries with a skip when GDAL is absent.
