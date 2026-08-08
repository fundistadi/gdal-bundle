# FundiStadiGDALBundle

Typed Symfony services around the **GDAL command-line tools**: raster/vector
inspection, warping, clipping and conversion — with structured output, real
exceptions and no shell strings.

- **Compiled binaries only, by design.** The bundle never shells GDAL's Python
  scripts (`gdal_polygonize.py`, `gdal_calc.py`, …), whose Python↔libgdal binding
  pair breaks easily across machines. The promise is simple: GDAL installed →
  bundle works.
- **Pure argv builders** (`Gdalwarp`) — the entire contract with a binary is a
  unit-testable array. One runner executes it as a supervised child process
  (no shell, crash-isolated, timeout, stderr carried in exceptions).
- **Typed results** — `gdalinfo -json` hydrates `RasterInfo`/`RasterBand` value
  objects.
- **Remote rasters for free** — `VsiCurl::wrap($url)` gives `/vsicurl/` paths, so
  tools read huge cloud GeoTIFFs with HTTP range requests instead of downloads.

## Install

```sh
brew install gdal          # macOS   (Debian/Ubuntu: apt install gdal-bin)
composer require fundistadi/gdal-bundle
```

## Use

```php
use FundiStadi\GDALBundle\Tool\{Gdalinfo, Gdalwarp};
use FundiStadi\GDALBundle\Process\GdalRunner;
use FundiStadi\GDALBundle\Vsi\VsiCurl;

public function __construct(private GdalRunner $gdal, private Gdalinfo $gdalinfo) {}

// Clip a remote GeoTIFF to a boundary — windowed HTTP read, no download:
$this->gdal->run(
    Gdalwarp::create()
        ->cutline('boundary.geojson')->cropToCutline()
        ->dstNodata(255)->outputType('Byte')
        ->argv(VsiCurl::wrap('https://example.org/huge-raster.tif'), 'clip.tif'),
);

$info = $this->gdalinfo->info('clip.tif');   // ->width, ->height, ->bands[0]->noDataValue …
```

## Configure (optional)

```yaml
fundi_stadi_gdal:
    binary_dir: /opt/homebrew/bin   # default: search PATH
    timeout: 3600                   # per-process seconds
```

Missing binaries fail fast with an actionable message.

See [docs/index.md](docs/index.md). MIT licensed.
