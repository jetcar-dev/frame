<?php

namespace Jetcar\Jds\Components\Charts;

final class PolarGeometry
{
    public static function number(mixed $value, float $fallback = 0): float
    {
        return is_numeric($value) && is_finite((float) $value) ? (float) $value : $fallback;
    }

    public static function label(mixed $value, string $fallback): string
    {
        return is_string($value) || is_int($value) || is_float($value) ? (string) $value : $fallback;
    }

    public static function color(mixed $value, int $index): string
    {
        return is_string($value) && preg_match('/^(?!.*url\s*\()[a-z\d#,.%_ ()+\/-]+$/iD', $value)
            ? $value
            : 'var(--jds-chart-'.($index % 6 + 1).')';
    }

    public static function dimension(string|int $value): string
    {
        if (is_string($value) && preg_match('/^\d+(?:\.\d+)?%$/D', $value)) {
            return $value;
        }

        return max(1, self::number($value, 300)).'px';
    }

    public static function canvasWidth(string|int $value, int $fallback): float
    {
        return max(1, self::number($value, $fallback));
    }

    public static function radius(mixed $value, float $maximum): float
    {
        if (is_string($value) && str_ends_with($value, '%')) {
            return max(0, min($maximum, $maximum * self::number(substr($value, 0, -1)) / 100));
        }

        return max(0, min($maximum, self::number($value)));
    }

    public static function point(float $cx, float $cy, float $r, float $angle): array
    {
        $angle = deg2rad(fmod($angle, 360));

        return [round($cx + $r * cos($angle), 3), round($cy - $r * sin($angle), 3)];
    }

    public static function angle(float $value, float $offset = 0): float
    {
        return fmod(self::number($value, $offset), 360);
    }

    public static function span(float $start, float $end): float
    {
        return max(-360, min(360, self::number($end, $start) - self::number($start)));
    }

    public static function arc(float $cx, float $cy, float $r, float $start, float $span): string
    {
        return 'M '.implode(' ', self::point($cx, $cy, $r, $start)).' '.self::arcTo($cx, $cy, $r, $start, $span);
    }

    public static function sector(float $cx, float $cy, float $inner, float $outer, float $start, float $span): string
    {
        $path = self::arc($cx, $cy, $outer, $start, $span);

        if ($inner === 0.0) {
            return $path.' L '.$cx.' '.$cy.' Z';
        }

        return $path.' L '.implode(' ', self::point($cx, $cy, $inner, $start + $span))
            .' '.self::arcTo($cx, $cy, $inner, $start + $span, -$span).' Z';
    }

    private static function arcTo(float $cx, float $cy, float $r, float $start, float $span): string
    {
        $parts = abs($span) >= 359.9999 ? 2 : 1;
        $step = $span / $parts;
        $flags = (abs($step) > 180 ? 1 : 0).' '.($step < 0 ? 1 : 0).' ';
        $path = [];

        for ($i = 1; $i <= $parts; $i++) {
            $path[] = 'A '.$r.' '.$r.' 0 '.$flags.implode(' ', self::point($cx, $cy, $r, $start + $step * $i));
        }

        return implode(' ', $path);
    }

    public static function values(array $values): string
    {
        return json_encode($values, JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    }
}
