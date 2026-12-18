<?php

use Spatie\Color\Color;
use Spatie\Color\Contrast;
use Spatie\Color\Hex;

it('can calculate contrast', function (Color $a, Color $b, float $contrast) {
    expect(Contrast::ratio($a, $b))->toBe($contrast)
        ->and(Contrast::ratio($b, $a))->toBe($contrast);
})->with('contrast_colors');

it('can calculate contrast from another format', function (Color $a, Color $b, float $contrast) {
    expect(Contrast::ratio($a->toRgba(), $b->toHsl()))->toBe($contrast);
})->with('contrast_colors');

it('calculates the luminance correctly for a white color', function () {
    $white = Hex::fromString('#FFFFFF');
    $luminance = Contrast::calculateLuminance($white);

    expect($luminance)->toBe(1.0);
});

it('calculates the luminance correctly for a black color', function () {
    $black = Hex::fromString('#000000');
    $luminance = Contrast::calculateLuminance($black);

    expect($luminance)->toBe(0.0);
});

it('calculates WCAG luminance for sRGB channels', function (string $color, float $luminance) {
    expect(Contrast::calculateLuminance(Hex::fromString($color)))
        ->toEqualWithDelta($luminance, 1e-12);
})->with([
    ['#0a0a0a', 0.003035269835488375],
    ['#0b0b0b', 0.0033465357638991604],
    ['#ff0000', 0.2126],
    ['#00ff00', 0.7152],
    ['#0000ff', 0.0722],
]);
