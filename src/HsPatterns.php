<?php

namespace Spatie\Color;

use InvalidArgumentException;

final class HsPatterns
{
    private const HUE = '\d{1,3}';
    private const COMPONENT = '\d{1,3}(?:\.\d+)?%?';
    private const ALPHA = '(?:[01]+(?:\.\d+)?|\.\d+)';

    private const VALIDATION_PATTERNS = [
        'hsb' => '/^ *hs[vb]\( *-?' . self::HUE . ' *, *' . self::COMPONENT . ' *, *' . self::COMPONENT . ' *\) *$/i',
        'hsl' => '/^ *hsl\( *-?' . self::HUE . ' *, *' . self::COMPONENT . ' *, *' . self::COMPONENT . ' *\) *$/i',
        'hsla' => '/^ *hsla\( *-?' . self::HUE . ' *, *' . self::COMPONENT . ' *, *' . self::COMPONENT . ' *, *' . self::ALPHA . ' *\) *$/i',
    ];

    private const EXTRACTION_PATTERNS = [
        'hsb' => '/hs[vb]\( *(-?' . self::HUE . ') *, *(' . self::COMPONENT . ') *, *(' . self::COMPONENT . ') *\)/i',
        'hsl' => '/hsl\( *(-?' . self::HUE . ') *, *(' . self::COMPONENT . ') *, *(' . self::COMPONENT . ') *\)/i',
        'hsla' => '/hsla\( *(-?' . self::HUE . ') *, *(' . self::COMPONENT . ') *, *(' . self::COMPONENT . ') *, *(' . self::ALPHA . ') *\)/i',
    ];

    public static function getValidationPattern(string $type): string
    {
        if (! isset(self::VALIDATION_PATTERNS[$type])) {
            throw new InvalidArgumentException('Invalid color type: ' . $type);
        }

        return self::VALIDATION_PATTERNS[$type];
    }

    public static function getExtractionPattern(string $type): string
    {
        if (! isset(self::EXTRACTION_PATTERNS[$type])) {
            throw new InvalidArgumentException('Invalid color type: ' . $type);
        }

        return self::EXTRACTION_PATTERNS[$type];
    }
}
