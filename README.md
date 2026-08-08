# GDAL for Symfony!

[![CI](https://github.com/fundistadi/gdal-bundle/actions/workflows/ci.yml/badge.svg)](https://github.com/fundistadi/gdal-bundle/actions/workflows/ci.yml)
[![Latest Version](https://img.shields.io/packagist/v/fundistadi/gdal-bundle)](https://packagist.org/packages/fundistadi/gdal-bundle)
[![Total Downloads](https://img.shields.io/packagist/dt/fundistadi/gdal-bundle)](https://packagist.org/packages/fundistadi/gdal-bundle)
[![License](https://img.shields.io/packagist/l/fundistadi/gdal-bundle)](LICENSE)

This bundle gives Symfony typed services around the **GDAL command-line tools**:
**pure argv builders**, **structured `gdalinfo` results**, **remote rasters over
HTTP range requests** (`/vsicurl/`), and one supervised, shell-free execution
point with real exceptions — **compiled binaries only, by design, no Python**.
Enable the bundle and go.

> Part of [FundiStadi](https://github.com/fundistadi) — open-source tooling for web, ops & data.

## Why

Calling GDAL from PHP usually means hand-glued shell strings, text-scraped
output, and silent breakage when the binaries move — or worse, shelling GDAL's
Python scripts, whose Python↔libgdal binding pair breaks constantly across
machines. This bundle handles all of it: unit-testable argv contracts, typed
results, crash-isolated execution with stderr in the exception, and a locator
that fails fast with an install hint — the promise is simply *GDAL installed →
bundle works*.

## Install

First the system dependency:

```console
brew install gdal          # macOS   (Debian/Ubuntu: apt install gdal-bin)
```

Applications using [Symfony Flex](https://symfony.com/doc/current/setup.html):

```console
composer require fundistadi/gdal-bundle
```

Applications without Symfony Flex — after requiring the package, enable the bundle:

```php
// config/bundles.php
return [
    // ...
    FundiStadi\GDALBundle\FundiStadiGDALBundle::class => ['all' => true],
];
```

That one line registers the binary locator (PATH discovery with actionable
errors), the supervised process runner, and the typed `gdalinfo` service — all
autowirable by class. Nothing else to configure.

```yaml
# config/packages/fundi_stadi_gdal.yaml (optional — create it only to override)
fundi_stadi_gdal:
    binary_dir: /opt/homebrew/bin   # default: search PATH
    timeout: 3600                   # per-process seconds
```

## A taste

```php
use FundiStadi\GDALBundle\Process\GdalRunner;
use FundiStadi\GDALBundle\Tool\{Gdalinfo, Gdalwarp};
use FundiStadi\GDALBundle\Vsi\VsiCurl;

public function __construct(
    private GdalRunner $gdal,
    private Gdalinfo $gdalinfo,
) {}

// Clip a huge cloud GeoTIFF to a boundary — windowed HTTP read, no download:
$this->gdal->run(
    Gdalwarp::create()
        ->cutline('boundary.geojson')->cropToCutline()
        ->dstNodata(255)->outputType('Byte')
        ->argv(VsiCurl::wrap('https://example.org/huge-raster.tif'), 'clip.tif'),
);

$info = $this->gdalinfo->info('clip.tif');
$info->width;                    // int
$info->bands[0]->noDataValue;    // ?float — no text scraping
```

Tools: `Gdalwarp` (clip/reproject/convert, immutable builder), `Gdalinfo` (typed
inspection). Plumbing: `GdalRunner` (no shell, timeout, stderr-carrying
exceptions, live output streaming for progress), `GdalBinaryLocator`
(`binary_dir` or PATH; refuses `*.py` by design), `VsiCurl` (remote-raster paths).

## Documentation

Read the documentation at [docs/index.md](docs/index.md) — including the
architecture, why Python tools are excluded, and progress streaming.

## Requirements

- PHP **8.4+** · Symfony **7.3+ / 8**
- **GDAL compiled tools** on the machine (`brew install gdal` /
  `apt install gdal-bin`)

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). CI enforces the standard (php-cs-fixer,
PHPStan max, PHPUnit including integration tests against real GDAL binaries) on
every pull request.

## Credits

- [Ezekiel Mjema](https://github.com/eemjema)
- [All Contributors](https://github.com/fundistadi/gdal-bundle/graphs/contributors)

## License

MIT License (MIT): see the [LICENSE](LICENSE) file for more details.
