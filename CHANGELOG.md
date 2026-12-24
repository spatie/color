# Changelog

All notable changes to `color` will be documented in this file

## 2.1.10 - 2026-12-24

### Fixed

- Accept negative hues in HSLA strings, matching HSL and allowing negative-hue HSLA output to be parsed again.
- Accept fractional alpha forms such as `.5`, `.555`, `0.555` and `1.000`, matching RGBA and ARGB. Malformed alpha values and values outside 0 to 1 remain rejected.

Color conversion and string output formatting are unchanged.

This release includes #115 and changelog updates only, on top of 2.1.9. The negative XYZ conversion fix from #113 remains included in 2.1.9.

Thanks @bardrop for the fix and regression tests in https://github.com/spatie/color/pull/115.

**Full Changelog**: https://github.com/spatie/color/compare/2.1.9...2.1.10

## 2.1.9 - 2026-12-23

### Fixed

- Clamp negative XYZ components to zero when converting CIELab colors, matching the existing upper-bound clamping. Inputs accepted by `CIELab`, such as `CIELab(50, 0, 100)` and `CIELab(20, -100, 0)`, now convert instead of throwing `InvalidColorValue`.
- Cover negative X and Z, simultaneous negative components, a small positive X, existing upper bounds, and black and white in conversion tests.

`CIELab(50, 0, 100)` now converts to `xyz(17.5064,18.4187,0)` and `#917400`. This uses the package's existing component-clipping approach; it does not add a new gamut-mapping algorithm. Direct `Xyz` construction still rejects out-of-range components.

A grid of 53,429 accepted CIELab inputs produced 10,962 conversion exceptions before the fix and none after it. Every previously successful XYZ and hex result in that grid stayed unchanged.

This release includes #113 and changelog updates only, on top of 2.1.8.

Thanks @Lelevinson for the fix and regression tests in https://github.com/spatie/color/pull/113.

**Full Changelog**: https://github.com/spatie/color/compare/2.1.8...2.1.9

## 2.1.8 - 2026-12-18

### Fixed

- Preserve fractional HSB saturation and brightness when converting from RGB. Both percentages now round to two decimal places after scaling, following the hue correction in #104 and the output-rounding approach in #109.
- Fix RGB round-trips through HSB for near-black and near-white colors, including `rgb(1,0,0)` and `rgb(255,254,254)`.

### HSB output changes

HSB saturation and brightness accessors now retain hundredths of a percentage point instead of whole percentage points. For `rgb(128,102,102)`, saturation changes from `20` to `20.31` and brightness from `50` to `50.2`. Across all 24-bit RGB colors, saturation changes by at most 0.50 percentage points and brightness by at most 0.49 percentage points. Hue output is unchanged.

`Hsb::__toString()` still rounds to whole degrees and whole percentages. Its output can change near rounding boundaries: `rgb(1,1,199)` now produces `hsb(240,100%,78%)` instead of `hsb(240,99%,78%)`. This double-rounding effect changes 78,048 of the 16,777,216 possible RGB-to-HSB strings, about 0.47%. HSB strings remain lossy; keep the HSB object when converting back to RGB if you need to preserve the original channels.

An exhaustive check of all 16,777,216 RGB colors found no RGB-to-HSB-to-RGB round-trip failures with this fix, compared with 13,106,624 before it. The combined test suite passed with 324 tests and 5 existing skips.

This release includes #112 and changelog updates only, on top of 2.1.7. The earlier rounding, alpha-validation and WCAG contrast fixes remain included.

Thanks @manch1915 for the fix and regression tests in https://github.com/spatie/color/pull/112.

**Full Changelog**: https://github.com/spatie/color/compare/2.1.7...2.1.8

## 2.1.7 - 2026-12-18

### Fixed

- Calculate relative luminance using the WCAG 2.x piecewise sRGB transfer function instead of the previous gamma 2.2 approximation.
- Update contrast reference values and cover the transfer-function boundary, channel weights, reversed arguments and both sides of the 3.0, 4.5 and 7.0 thresholds.

### Contrast numbers change

Existing luminance and contrast results can change. Recheck accessibility decisions that compare contrast numbers with a threshold. These examples show the two-decimal values returned by `Contrast::ratio()`:

| Colors | Before | 2.1.7 |
| --- | ---: | ---: |
| `#c19acd` / `#644a9a` | 3.01 | 2.94 |
| `#747474` / `#000000` | 4.54 | 4.49 |
| `#949494` / `#000000` | 7.04 | 6.92 |
| `#f0fff0` / `#191970` | 15.05 | 14.33 |

Black/white (21.0) and identical-color (1.0) ratios are unchanged. Changes are not limited to 5%: one pair in a deterministic sample changed from 7.41 to 6.83, about 7.86%.

`Contrast::ratio()` still rounds to two decimal places. WCAG pass/fail checks require unrounded values. For example, `#4c804c` on black is approximately 4.499329 and fails 4.5, although the method returns 4.50. Use `Contrast::calculateLuminance()` for each hex color and calculate `(max($l1, $l2) + 0.05) / (min($l1, $l2) + 0.05)` without rounding for strict checks. Alpha compositing behavior is unchanged.

The CMYK/XYZ rounding and alpha-validation fixes from 2.1.5 and 2.1.6 remain included. This release adds no unrelated runtime changes.

Thanks @codemaster844 for the correction in https://github.com/spatie/color/pull/108.

**Full Changelog**: https://github.com/spatie/color/compare/2.1.6...2.1.7

## 2.1.6 - 2026-12-17

### Fixed

- Reject empty and space-only alpha channels in RGBA and ARGB strings instead of treating them as fully transparent colors. Explicit zero, one, fractions such as `.555`, and previously accepted leading-zero values remain supported.
- Correct the README usage example's conversion results, Hex alpha accessor, and contrast ratio to match 2.1.5 output.

No color conversion or contrast calculation changes are included in this release.

Thanks @manch1915 for the fix in https://github.com/spatie/color/pull/111 and @abdullahjdev for the documentation corrections in https://github.com/spatie/color/pull/110.

**Full Changelog**: https://github.com/spatie/color/compare/2.1.5...2.1.6

## 2.1.5 - 2026-12-17

### Fixed

- Round RGB output values from CMYK and XYZ conversions to the nearest integer instead of truncating them. CIELab conversions through XYZ receive the same correction.
- Fix one-unit channel losses in RGB round trips through CMYK, XYZ and CIELab.

### Output compatibility

Conversion output values are now rounded. RGB, hex and derived color values can therefore differ from earlier releases. For example, `cmyk(17%,8%,0%,20%)` now converts to `#a9bccc` instead of `#a9bbcc`, and `cmyk(0%,0%,0%,50%)` converts to `#808080` instead of `#7f7f7f`.

String formatting, HSB hue rounding, and HSB saturation/brightness precision are unchanged.

Thanks @codemaster844 for the fix and regression tests in https://github.com/spatie/color/pull/109.

**Full Changelog**: https://github.com/spatie/color/compare/2.1.4...2.1.5

## 2.1.4 - 2026-12-16

### Fixed

- Return the full CIE76 colour distance instead of clipping valid values above 100.
- Correct the CIE76 distance value in the README example.

### Compatibility note

CIE76 distance is no longer capped at 100. Code that relies on a 0–100 range, such as `distance <= 100` or percentage maths, may now receive larger values and behave differently. For example, a distance previously returned as 100 may now be 120, so `100 - distance` would return -20 instead of 0.

CIE94 and CIEDE2000 were never capped at 100 and are unchanged.

Thanks @manch1915 (Levon Oganesian) for the fix and regression test in https://github.com/spatie/color/pull/107.

**Full Changelog**: https://github.com/spatie/color/compare/2.1.3...2.1.4

## 2.1.3 - 2026-12-15

### Fixed

- Round RGB-to-HSB hue after converting it to degrees, preserving the exact hue and RGB round-trip for basic colors such as yellow, green, and blue.

Saturation and brightness rounding remain unchanged.

Thanks @mokshupadhyay for the fix and regression tests in https://github.com/spatie/color/pull/104.

**Full Changelog**: https://github.com/spatie/color/compare/2.1.2...2.1.3

## 2.1.2 - 2026-12-15

### Fixed

- Parse XYZ strings with single-digit integer components, including `xyz(0,0,0)`, so black colors round-trip through their string representation.
- Preserve support for leading-zero integer components and mixed integer/fractional values. Trailing decimal points remain invalid.

Thanks @samipuro for the report, fix, and mixed-value regression case in #105, and @amalsaidov for the fix and round-trip regression test in #106.

**Full Changelog**: https://github.com/spatie/color/compare/2.1.1...2.1.2

## 2.1.1 - 2026-11-26

### Fixed

- Treat HSB hue 360 as red, matching hue 0.
- Preserve fractional HSL hue values when converting to RGB.

CMYK rounding and its existing output remain unchanged.

Thanks @bardrop for the fixes and regression tests in https://github.com/spatie/color/pull/103.

**Full Changelog**: https://github.com/spatie/color/compare/2.1.0...2.1.1

## 2.1.0 - 2026-02-08

### What's Changed

* ADD argb support by @enricodelazzari in https://github.com/spatie/color/pull/100

### New Contributors

* @enricodelazzari made their first contribution in https://github.com/spatie/color/pull/100

**Full Changelog**: https://github.com/spatie/color/compare/v2.0.0...2.1.0

## v2.0.0 - 2026-01-31

### What's Changed

#### Breaking Changes

- Require PHP 8.2 or higher (dropped support for PHP 7.x, 8.0, 8.1)
- Removed `Hsla::contrast()` method (was broken)
- Added return type hints to `Color` interface - custom implementations must add:
  - `fromString(): static`
  - `red(): int|string`
  - `green(): int|string`
  - `blue(): int|string`
  

#### Improvements

- Modernized codebase with constructor property promotion
- Upgraded to Pest 4 and PHPUnit 11
- Tests now run on PHP 8.2, 8.3, 8.4, and 8.5
- Cleaned up README badges

**Full Changelog**: https://github.com/spatie/color/compare/1.5.3...v2.0.0

## 1.8.0 - 2025-02-10

### What's Changed

* Enable alpha color conversion between Hex, Hsla, and Rgba formats by @thaqebon in https://github.com/spatie/color/pull/94

### New Contributors

* @thaqebon made their first contribution in https://github.com/spatie/color/pull/94

**Full Changelog**: https://github.com/spatie/color/compare/1.7.0...1.8.0

## 1.7.0 - 2024-12-30

### What's Changed

* Extended HSL/HSLA/HSB Handling with Float Support by @danielebarbaro in https://github.com/spatie/color/pull/93

**Full Changelog**: https://github.com/spatie/color/compare/1.6.3...1.7.0

## 1.6.3 - 2024-12-23

### What's Changed

* Test Enhancements for Contrast Calculations (and mini refactor for contrast class) by @danielebarbaro in https://github.com/spatie/color/pull/92

### New Contributors

* @danielebarbaro made their first contribution in https://github.com/spatie/color/pull/92

**Full Changelog**: https://github.com/spatie/color/compare/1.6.2...1.6.3

## 1.6.2 - 2024-12-09

### What's Changed

* Issue #88 Cast return to float instead of string to match Contrast ratio return type by @NiklasBr in https://github.com/spatie/color/pull/91

### New Contributors

* @NiklasBr made their first contribution in https://github.com/spatie/color/pull/91

**Full Changelog**: https://github.com/spatie/color/compare/1.6.1...1.6.2

## 1.6.1 - 2024-11-18

### What's Changed

* Fix wrong Validation Error message for hsla strings by @Afrowson in https://github.com/spatie/color/pull/90

### New Contributors

* @Afrowson made their first contribution in https://github.com/spatie/color/pull/90

**Full Changelog**: https://github.com/spatie/color/compare/1.6.0...1.6.1

## 1.6.0 - 2024-09-20

### What's Changed

* Ignore more file when packaging releases by @andypost in https://github.com/spatie/color/pull/83
* Fix typo in README for Hsl::fromString() in Cast the color to a string. by @agnonym in https://github.com/spatie/color/pull/84
* Added named colors by @vanodevium in https://github.com/spatie/color/pull/87

### New Contributors

* @andypost made their first contribution in https://github.com/spatie/color/pull/83
* @agnonym made their first contribution in https://github.com/spatie/color/pull/84
* @vanodevium made their first contribution in https://github.com/spatie/color/pull/87

**Full Changelog**: https://github.com/spatie/color/compare/1.5.3...1.6.0

## 1.5.3 - 2022-12-18

### What's Changed

- Refactor tests to pest by @AyoobMH in https://github.com/spatie/color/pull/80
- Add PHP 8.2 Support by @patinthehat in https://github.com/spatie/color/pull/81
- Fix rgb to cmyk division by zero bug by @stefanriehl in https://github.com/spatie/color/pull/82

### New Contributors

- @AyoobMH made their first contribution in https://github.com/spatie/color/pull/80
- @patinthehat made their first contribution in https://github.com/spatie/color/pull/81
- @stefanriehl made their first contribution in https://github.com/spatie/color/pull/82

**Full Changelog**: https://github.com/spatie/color/compare/1.5.2...1.5.3

## 1.5.2 - 2022-06-24

### What's Changed

- Add RegEx fix to Validate.php too... by @jcogs-design in https://github.com/spatie/color/pull/73
- Fix typo in Distance::CIE76. by @Angel5a in https://github.com/spatie/color/pull/76

### New Contributors

- @jcogs-design made their first contribution in https://github.com/spatie/color/pull/73
- @Angel5a made their first contribution in https://github.com/spatie/color/pull/76

**Full Changelog**: https://github.com/spatie/color/compare/1.5.1...1.5.2

## 1.5.1 - 2022-04-12

## What's Changed

- Fix rgba opacity by @AstroCorp in https://github.com/spatie/color/pull/67

## New Contributors

- @AstroCorp made their first contribution in https://github.com/spatie/color/pull/67

**Full Changelog**: https://github.com/spatie/color/compare/1.5.0...1.5.1

## 1.4.0 - 2022-01-05

- Added support for PHP 8
- Added support for CMYK & HSB
- Added support for HEX alpha channel
- Added support for 3-digit HEX values

## 1.3.1 - 2021-09-09

- Fix HEX/HSL conversion bug

## 1.3.0 - 2021-09-06

- Added CIELab and XYZ color formats and `Distance` API
- Added `Contrast` API

## 1.2.4 - 2021-02-18

- Fixed division by zero error on pure white/black convertions ([#42](https://github.com/spatie/color/pull/42))

## 1.2.3 - 2020-12-10

- Added support for PHP 8

## 1.2.2 - 2020-11-18

- Fix transform RGB value to HSL : division by zero (#38)

## 1.2.1 - 2020-07-17

- HSL to RGB fixes

## 1.2.0 - 2020-06-22

- Added HSL & HSLA support

## 1.1.1 - 2017-02-03

- Fixed validation when a color contained redundant characters at the beginning or end of the string

## 1.1.0 - 2017-01-13

- All color formats now implement a `Color` interface
- Added a `Factory` class with a `fromString` static method to guess a format
- `rgb` and `rgba` values can now contain spaces (e.g. `rgb(255, 255, 255)`)

## 1.0.2 - 2016-10-17

- `rgbChannelToHexChannel` now also accepts single single-digit hex values

## 1.0.1 - 2016-09-22

- Bugfix (breaking!): Alpha channel values are now a float between 0 and 1

## 1.0.0 - 2016-09-21

- First release
