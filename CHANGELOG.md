# [1.4.0](https://github.com/danie1net0/filament-captcha/compare/v1.3.0...v1.4.0) (2027-01-02)


### Bug Fixes

* **captcha:** renew spent and expired tokens and harden the verification ([d6803c0](https://github.com/danie1net0/filament-captcha/commit/d6803c007d1691b21c6ccb87752fd434cd167487))


### Features

* **captcha:** add a fake for tests and the widget appearance options ([92fceae](https://github.com/danie1net0/filament-captcha/commit/92fceae9a5790e055e83583fe79436593ba55ded))

# [1.3.0](https://github.com/danie1net0/filament-captcha/compare/v1.2.2...v1.3.0) (2026-12-31)


### Bug Fixes

* reject low scores when the reCAPTCHA v3 minimum is not a number ([289f1b2](https://github.com/danie1net0/filament-captcha/commit/289f1b2dea247762c11e30561a19ce1ab8788c70))
* reject the captcha when the provider is unreachable ([23136f4](https://github.com/danie1net0/filament-captcha/commit/23136f4dcb022303189688667479d8d13b9887ad))


### Features

* register custom captcha drivers ([078c6a3](https://github.com/danie1net0/filament-captcha/commit/078c6a3feb4da398c86e0ce449f21f819d7c5f5f))

## [1.2.2](https://github.com/danie1net0/filament-captcha/compare/v1.2.1...v1.2.2) (2026-12-29)


### Bug Fixes

* correct the author contact and restore the copyright line ([c58c174](https://github.com/danie1net0/filament-captcha/commit/c58c17487bcfb424efb91e6e1da467fcc352b573))

## [1.2.1](https://github.com/danie1net0/filament-captcha/compare/v1.2.0...v1.2.1) (2026-12-28)


### Bug Fixes

* **captcha:** validate with the driver chosen in the field ([d8d57b5](https://github.com/danie1net0/filament-captcha/commit/d8d57b5eeed2999d702a2e993a556b3d8be36b17))

# [1.2.0](https://github.com/danie1net0/filament-captcha/compare/v1.1.2...v1.2.0) (2026-12-28)


### Bug Fixes

* **tooling:** repair Rector and merge detection in pre-commit ([926a124](https://github.com/danie1net0/filament-captcha/commit/926a1246d6cc379ebd277855401b5bbd506d9f9e))


### Features

* **deps:** require PHP 8.3 ([ce72cf8](https://github.com/danie1net0/filament-captcha/commit/ce72cf8713a9e41ada9ebc602fdf52477cfce14d))
* **deps:** support PHP 8.5 and 8.6 and drop Laravel 11 ([bb471f3](https://github.com/danie1net0/filament-captcha/commit/bb471f32393ab7b1be51af2157258d521e9bbba8))

## [1.1.2](https://github.com/danie1net0/filament-captcha/compare/v1.1.1...v1.1.2) (2026-03-30)


### Bug Fixes

* **captcha:** center widget in form and fix reCAPTCHA v2 rendering ([edc9dfb](https://github.com/danie1net0/filament-captcha/commit/edc9dfb8806e275c796359caadac01dafdd7f25a))

## [1.1.1](https://github.com/danie1net0/filament-captcha/compare/v1.1.0...v1.1.1) (2026-03-29)

### Bug Fixes

- **captcha:** skip field rendering and validation when site key is not configured ([057f05a](https://github.com/danie1net0/filament-captcha/commit/057f05ac04731f3e4fd60885afd19e646ec36071))

# [1.1.0](https://github.com/danie1net0/filament-captcha/compare/v1.0.1...v1.1.0) (2026-03-29)

### Features

- add support for Laravel 13, Livewire 4 and Filament 5 ([9533e9f](https://github.com/danie1net0/filament-captcha/commit/9533e9fa8338ea0d1ff19ae4d5041a05b22ce7ee))

## [1.0.1](https://github.com/danie1net0/filament-captcha/compare/v1.0.0...v1.0.1) (2025-12-23)

### Bug Fixes

- correct package name and badges to danie1net0 ([b974492](https://github.com/danie1net0/filament-captcha/commit/b9744927f2b6546d03dcf7577f10520c41384f2a))

# 1.0.0 (2025-12-23)

### Bug Fixes

- correct test matrix and add PHP 8.1 support ([f2903d5](https://github.com/danie1net0/filament-captcha/commit/f2903d50c641e204016b705c73c13773b245e857))
- remove composer.lock for multi-version compatibility ([10f7268](https://github.com/danie1net0/filament-captcha/commit/10f726816fc22a8f75fe3f077b3b73543d942b46))
- remove Laravel 10 support (incompatible with dev dependencies) ([fadd949](https://github.com/danie1net0/filament-captcha/commit/fadd949dbcd3b41c8d05fb0d884c9f3ee1f30696))
- revert to PHP 8.2 minimum and fix test matrix ([f83b9e8](https://github.com/danie1net0/filament-captcha/commit/f83b9e894a3040015e4f9d44dd50ffb5dd75e2ea))

### Features

- initial implementation of filament-captcha plugin ([7326e98](https://github.com/danie1net0/filament-captcha/commit/7326e98a1cff0daf304c68b4d5f7c700ea7a1f24))
