<?php

namespace Jetcar\Jds\Support;

use InvalidArgumentException;

final class VisualOptions
{
    public const SIZES = ['sm', 'md', 'lg'];

    public static function validate(?string $radius, ?string $size = null): void
    {
        if ($radius !== null && ! in_array($radius, ['none', 'sm', 'md', 'lg'], true)) {
            throw new InvalidArgumentException("Invalid Frame radius: {$radius}.");
        }

        if ($size !== null && ! in_array($size, self::SIZES, true)) {
            throw new InvalidArgumentException("Invalid Frame size: {$size}.");
        }
    }

    public static function radiusClass(?string $radius): ?string
    {
        return $radius === null ? null : "jds-radius-{$radius}";
    }
}
