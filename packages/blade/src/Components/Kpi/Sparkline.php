<?php

namespace Jetcar\Jds\Components\Kpi;

final class Sparkline
{
    public const WIDTH = 320;

    public static function geometry(array $data, string $key, string $labelKey, int $height, bool $connectNulls, ?array $domain = null): array
    {
        $rows = array_values($data);
        $values = array_map(static function ($row) use ($key) {
            $value = is_array($row) ? ($row[$key] ?? null) : $row;

            return is_numeric($value) && is_finite((float) $value) ? (float) $value : null;
        }, $rows);
        $valid = array_filter($values, static fn ($value) => $value !== null);
        if ($valid === []) {
            return ['lines' => '', 'areas' => '', 'points' => []];
        }

        $min = min($valid);
        $max = max($valid);
        // A shared display range keeps sparklines comparable without clipping data.
        [$floor, $ceiling] = array_pad(array_values($domain ?? []), 2, null);
        if (is_numeric($floor) && is_numeric($ceiling) && is_finite((float) $floor)
            && is_finite((float) $ceiling) && (float) $floor < (float) $ceiling) {
            $min = min($min, (float) $floor);
            $max = max($max, (float) $ceiling);
        }
        // Scale each value before taking the difference to keep finite extremes in range.
        $scale = max(abs($min), abs($max), 1);
        $range = ($max / $scale) - ($min / $scale);
        $points = $segments = $segment = [];
        foreach ($values as $index => $value) {
            if ($value === null) {
                if (! $connectNulls && $segment !== []) {
                    $segments[] = $segment;
                    $segment = [];
                }
                continue;
            }

            $x = count($values) === 1 ? self::WIDTH / 2 : $index * (self::WIDTH / (count($values) - 1));
            $ratio = $range === 0.0 ? 0.5 : (($value / $scale) - ($min / $scale)) / $range;
            $y = (1 - $ratio) * ($height - 8) + 4;
            $label = is_array($rows[$index]) ? ($rows[$index][$labelKey] ?? null) : null;
            $point = [
                'x' => round($x, 3), 'y' => round($y, 3), 'value' => $value,
                'label' => is_scalar($label) ? (string) $label : (string) ($index + 1),
            ];
            $points[] = $point;
            $segment[] = $point;
        }
        if ($segment !== []) {
            $segments[] = $segment;
        }

        $lines = $areas = [];
        foreach ($segments as $segment) {
            $first = $segment[0];
            $previous = $first;
            $line = "M {$first['x']} {$first['y']}";
            foreach (array_slice($segment, 1) as $point) {
                $mid = round(($previous['x'] + $point['x']) / 2, 3);
                $line .= " C {$mid} {$previous['y']} {$mid} {$point['y']} {$point['x']} {$point['y']}";
                $previous = $point;
            }
            if (count($segment) === 1) {
                $lines[] = $line.' h 0.01';
            } else {
                $lines[] = $line;
                $areas[] = $line." V {$height} H {$first['x']} Z";
            }
        }

        return ['lines' => implode(' ', $lines), 'areas' => implode(' ', $areas), 'points' => $points];
    }
}
