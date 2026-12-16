<?php

use Spatie\Color\CIELab;
use Spatie\Color\Distance;
use Spatie\Color\Hex;
use Spatie\Color\Rgb;

it('can compare distance using CIE76', function () {
    $color1 = Rgb::fromString('rgb(55,155,255)');
    $color2 = Hex::fromString('#2d78c8');
    $distance = Distance::CIE76($color1, $color2);

    expect($distance)->toBe(16.35058714542080);
});

it('can measure a CIE76 distance greater than 100', function () {
    $distance = Distance::CIE76(new CIELab(50, 60, 0), new CIELab(50, -60, 0));

    expect($distance)->toBe(120.0);
});

it('can compare distance using CIE76 and string colors', function () {
    $distance = Distance::CIE76('rgb(55,155,255)', '#2d78c8');

    expect($distance)->toBe(16.35058714542080);
});

it('can compare distance using CIE94', function () {
    $color1 = Rgb::fromString('rgb(55,155,255)');
    $color2 = Hex::fromString('#2d78c8');
    $distance = Distance::CIE94($color1, $color2);

    expect($distance)->toBe(13.49091942790753);
});

it('can compare distance using CIE94 and string colors', function () {
    $distance = Distance::CIE94('rgb(55,155,255)', '#2d78c8');

    expect($distance)->toBe(13.49091942790753);
});

it('can compare distance using CIEDE2000', function () {
    $color1 = Rgb::fromString('rgb(55,155,255)');
    $color2 = Hex::fromString('#2d78c8');
    $distance = Distance::CIEDE2000($color1, $color2);

    expect($distance)->toBe(12.711957696300898);
});

it('can compare distance using CIEDE2000 and string colors', function () {
    $distance = Distance::CIEDE2000('rgb(55,155,255)', '#2d78c8');

    expect($distance)->toBe(12.711957696300898);
});
