<?php

namespace Spatie\Color;

final class Contrast
{
    public static function ratio(Color $a, Color $b): float
    {
        $a = $a instanceof Hex ? $a : $a->toHex();
        $b = $b instanceof Hex ? $b : $b->toHex();

        $l1 = self::calculateLuminance($a);
        $l2 = self::calculateLuminance($b);

        return round(
            ($l1 > $l2)
                ? ($l1 + 0.05) / ($l2 + 0.05)
                : ($l2 + 0.05) / ($l1 + 0.05),
            2
        );
    }

    /**
     * Relative luminance as defined by WCAG: https://www.w3.org/TR/WCAG22/#dfn-relative-luminance
     */
    public static function calculateLuminance(Hex $color): float
    {
        return
            0.2126 * self::linearize(hexdec($color->red())) +
            0.7152 * self::linearize(hexdec($color->green())) +
            0.0722 * self::linearize(hexdec($color->blue()));
    }

    private static function linearize(int|float $channel): float
    {
        $channel /= 255;

        return $channel <= 0.04045
            ? $channel / 12.92
            : pow(($channel + 0.055) / 1.055, 2.4);
    }
}
