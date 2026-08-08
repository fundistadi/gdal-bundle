# Contributing to FundiStadiGDALBundle

Thanks for your interest! This project holds a high, automated bar so maintainers can
review with confidence. **CI is a gatekeeper: a pull request is only considered for review
once every check below is green.** Please run the gate locally before opening a PR.

## Requirements for every pull request

1. **Test-driven.** No production code without a test. Add/extend:
   - `tests/Unit/` for pure logic (argv builders, JSON hydration, path/version parsing) — no binaries, no kernel.
   - `tests/Integration/` for behaviour against the **real GDAL binaries** — must skip with an actionable message when GDAL is absent.
   - `tests/Functional/` for container wiring.
2. **`declare(strict_types=1);`** in every PHP file.
3. **Coding standard:** `@Symfony` + `@Symfony:risky` (php-cs-fixer). Run `composer cs:fix`.
4. **Static analysis:** PHPStan at **max**, zero errors.
5. **One class per file.** A new tool wrapper is an immutable argv builder (pure,
   unit-tested exactly) executed through `GdalRunner` — never its own process code,
   never a shell string.
6. **Compiled binaries only.** Anything that would shell a GDAL Python script
   (`gdal_polygonize.py`, `gdal_calc.py`, …) is out of scope by design and will be
   declined — the locator refuses `*.py` deliberately.
7. **Green gate:** `composer check` passes locally.

## The gate

```bash
composer install
composer cs:fix     # auto-format first
composer check      # cs:check -> phpstan (max) -> tests   (must be green)
```

The same `composer check` runs in CI (GitHub Actions) with real GDAL binaries installed
on every push and pull request. A PR that does not pass CI will not be reviewed until it does.

## Scope

`FundiStadiGDALBundle` is a **generic** GDAL integration for Symfony. Please keep it free
of application- or domain-specific code. Bug fixes, new tool wrappers with tests, and
documentation improvements are all welcome.
