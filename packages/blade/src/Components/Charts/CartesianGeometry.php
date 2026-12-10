<?php

namespace Jetcar\Jds\Components\Charts;

final class CartesianGeometry
{
    private const WIDTH = 640;

    private float $left;
    private float $right;
    private float $top;
    private float $bottom;
    private array $scales;

    public function __construct(
        private readonly int $height,
        private readonly bool $horizontal,
        private readonly bool $grid,
        private readonly bool $xAxis,
        private readonly bool $yAxis,
        private readonly bool $sparkline,
        private readonly array $margin,
        private readonly array $leftAxis = [],
        private readonly array $rightAxis = [],
    ) {
        $inset = fn (string $side, int $fallback, int $reference): float => is_numeric($margin[$side] ?? null)
            ? max(0, min($reference / 3, (float) $margin[$side]))
            : $fallback;

        $this->left = $inset('left', $yAxis ? ($horizontal ? 84 : 64) : 8, self::WIDTH);
        $this->right = self::WIDTH - $inset('right', 8, self::WIDTH);
        $this->top = $inset('top', 8, $height);
        $this->bottom = $height - $inset('bottom', $xAxis ? min(26, (int) ($height / 3)) : 8, $height);
    }

    public function build(array $data, array $definitions, string $xKey, string $kind): array
    {
        $rows = array_values(array_filter($data, 'is_array'));
        $series = $this->series($definitions, $kind);
        $barGroups = [];

        foreach ($series as $index => &$row) {
            if ($row['type'] === 'bar') {
                $key = $row['stack'] === null ? 'series:' . $index : 'stack:' . $row['axis'] . ':' . $row['stack'];
                $barGroups[$key] ??= count($barGroups);
                $row['group'] = $barGroups[$key];
            }
        }
        unset($row);

        [$ranges, $labels, $payload, $bounds] = $this->mapValues($rows, $series, $xKey);
        $chart = ['width' => self::WIDTH, 'height' => $this->height, 'grid' => [], 'labels' => [], 'series' => [], 'targets' => []];

        if ($bounds === []) {
            return $chart;
        }

        if (isset($bounds['right']) && $this->yAxis && !isset($this->margin['right'])) {
            $this->right = self::WIDTH - 52;
        }

        $this->scales = [];
        foreach ($bounds as $axis => [$minimum, $maximum, $includeZero]) {
            $settings = $axis === 'right' ? $this->rightAxis : $this->leftAxis;
            $this->scales[$axis] = $this->scale($minimum, $maximum, $includeZero, $settings);
        }

        $primary = isset($this->scales['left']) ? 'left' : 'right';
        $gridTicks = $this->scales[$primary]['ticks'];
        if ($this->grid) {
            $chart['grid'] = array_map(fn (float $value): array => $this->gridline($this->position($value, $primary)), $gridTicks);
        }
        if ($this->horizontal ? $this->xAxis : $this->yAxis) {
            foreach ($this->scales as $axis => $scale) {
                foreach ($scale['ticks'] as $value) {
                    $chart['labels'][] = $this->axisLabel($this->tick($value, $scale['settings']), $this->position($value, $axis), true, 0, $axis);
                }
            }
        }

        $count = count($rows);
        $centered = $barGroups !== [] || $count === 1;
        $start = $this->horizontal ? $this->top : $this->left;
        $end = $this->horizontal ? $this->bottom : $this->right;
        $step = ($end - $start) / max(1, ($centered ? $count : $count - 1));
        $barWidth = $step * .72 / max(1, count($barGroups));
        $barGap = min(3, $barWidth * .2);
        $positions = [];

        foreach ($labels as $index => $label) {
            $category = $start + ($index + ($centered ? .5 : 0)) * $step;
            $positions[] = $category;
            if ($this->horizontal ? $this->yAxis : $this->xAxis) {
                $chart['labels'][] = $this->axisLabel($label, $category, false, $step);
            }
            if ($payload[$index] === []) {
                continue;
            }

            $targetStart = max($start, $category - $step / 2);
            $targetEnd = min($end, $category + $step / 2);
            $points = [];
            $anchor = null;
            foreach ($series as $seriesIndex => $definition) {
                $range = $ranges[$seriesIndex][$index];
                if ($range === null) {
                    continue;
                }
                $position = self::number($this->position($range[1], $definition['axis']));
                $at = self::number($category);
                $anchor ??= $this->horizontal ? [$position, $at] : [$at, $position];
                if ($definition['type'] !== 'bar') {
                    $points[] = [
                        'x' => $at,
                        'y' => $position,
                        'color' => $definition['color'],
                    ];
                }
            }

            $chart['targets'][] = [
                'index' => $index,
                'label' => $label,
                'values' => json_encode($payload[$index], JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR),
                'summary' => $label . ': ' . implode(', ', array_map(fn (array $value) => $value['label'] . ' ' . ($value['formattedValue'] ?? $value['value']), $payload[$index])),
                'hit' => $this->horizontal
                    ? $this->rect($this->left, $targetStart, $this->right - $this->left, $targetEnd - $targetStart)
                    : $this->rect($targetStart, $this->top, $targetEnd - $targetStart, $this->bottom - $this->top),
                'cursor' => $this->gridline($category, !$this->horizontal),
                'points' => $points,
                'anchor' => $anchor,
            ];
        }

        foreach ($series as $index => $definition) {
            $seriesRanges = $ranges[$index];
            if ($definition['type'] === 'bar') {
                $bars = [];
                foreach ($seriesRanges as $rowIndex => $values) {
                    if ($values === null || $values[0] === $values[1]) {
                        continue;
                    }
                    $shortSide = min($barWidth - $barGap, $definition['size'] ?? INF);
                    $category = $positions[$rowIndex] - $step * .36 + $definition['group'] * $barWidth + ($barWidth - $shortSide) / 2;
                    $startValue = $this->position($values[0], $definition['axis']);
                    $endValue = $this->position($values[1], $definition['axis']);
                    $startPixel = min($startValue, $endValue);
                    $length = abs($startValue - $endValue);
                    $shape = $this->horizontal
                        ? $this->rect($startPixel, $category, $length, $shortSide)
                        : $this->rect($category, $startPixel, $shortSide, $length);
                    $bars[] = $shape + [
                        'negative' => $values[1] < $values[0],
                        'path' => is_array($definition['radius']) ? $this->roundedRect($shape, $definition['radius']) : null,
                    ];
                }
                $chart['series'][] = $definition + ['bars' => $bars];
                continue;
            }

            $paths = [];
            $dots = [];
            foreach ($this->segments($seriesRanges, $positions, $definition['axis']) as [$high, $low]) {
                $stroke = $this->path($high, $definition['curve']);
                $paths[] = [
                    'stroke' => $stroke,
                    'fill' => $definition['type'] === 'area' && count($high) > 1
                        ? $stroke . $this->path(array_reverse($low), $definition['curve'], 'L') . 'Z'
                        : null,
                ];
                if ($definition['dots'] || count($high) === 1) {
                    foreach ($high as [$x, $y]) {
                        $dots[] = [self::number($x), self::number($y)];
                    }
                }
            }
            $chart['series'][] = $definition + ['paths' => $paths, 'dotsAt' => $dots];
        }

        return $chart;
    }

    private function series(array $definitions, string $kind): array
    {
        $result = [];
        foreach ($definitions as $definition) {
            if (is_string($definition)) {
                $definition = ['dataKey' => $definition];
            }
            $key = is_array($definition) ? ($definition['dataKey'] ?? null) : null;
            if (!is_string($key) || $key === '') {
                continue;
            }
            $type = $kind === 'composed' ? ($definition['type'] ?? 'line') : $kind;
            if (!in_array($type, ['area', 'bar', 'line'], true)) {
                continue;
            }
            $label = $definition['label'] ?? null;
            $color = $definition['color'] ?? null;
            $stack = $definition['stackId'] ?? null;
            $curve = $definition['curve'] ?? 'monotone';
            $radius = $definition['radius'] ?? 4;
            $size = $definition['size'] ?? null;
            $axis = $kind === 'composed' && ($definition['axis'] ?? null) === 'right' ? 'right' : 'left';
            $result[] = [
                'key' => $key,
                'type' => $type,
                'label' => is_string($label) && $label !== '' ? $label : $key,
                'color' => self::safeColor($color) ? $color : 'var(--jds-chart-' . (count($result) % 6 + 1) . ')',
                'stack' => $type !== 'line' && is_string($stack) && $stack !== '' ? $stack : null,
                'curve' => in_array($curve, ['linear', 'step', 'monotone'], true) ? $curve : 'monotone',
                'dots' => (bool) ($definition['dots'] ?? false),
                'dashed' => (bool) ($definition['dashed'] ?? false),
                'gradient' => (bool) ($definition['gradient'] ?? true),
                'radius' => is_array($radius) ? array_map(fn ($value) => is_numeric($value) ? max(0, min(32, (float) $value)) : 0, array_pad(array_slice(array_values($radius), 0, 4), 4, 0)) : (is_numeric($radius) ? max(0, min(32, (float) $radius)) : 4),
                'size' => is_numeric($size) ? max(1, (float) $size) : null,
                'axis' => $axis,
                'prefix' => is_string($definition['valuePrefix'] ?? null) ? $definition['valuePrefix'] : '',
                'suffix' => is_string($definition['valueSuffix'] ?? null) ? $definition['valueSuffix'] : '',
            ];
        }

        return $result;
    }

    private static function safeColor(mixed $color): bool
    {
        return is_string($color) && preg_match('/^(?:#[\da-f]{3,8}|[a-z]+|var\(--[\w-]+\)|(?:rgba?|hsla?|oklch|oklab|lch|lab|hwb)\([\d.e+%,\/\s-]+\))$/iD', $color);
    }

    private function mapValues(array $rows, array $series, string $key): array
    {
        $ranges = $labels = $payload = [];
        $bounds = [];

        foreach ($rows as $index => $row) {
            $label = $row[$key] ?? $index + 1;
            $labels[] = is_string($label) || is_int($label) || is_float($label) ? (string) $label : (string) ($index + 1);
            $payload[$index] = [];
            $stackTotals = [];

            foreach ($series as $seriesIndex => $definition) {
                $raw = $row[$definition['key']] ?? null;
                $value = is_numeric($raw) ? (float) $raw : null;
                if ($value === null || !is_finite($value) || abs($value) > 1e300) {
                    $ranges[$seriesIndex][$index] = null;
                    continue;
                }

                $base = 0.0;
                if ($definition['stack'] !== null) {
                    $stackKey = $definition['axis'] . ':' . $definition['type'] . ':' . $definition['stack'] . ':' . ($value >= 0 ? '+' : '-');
                    $base = $stackTotals[$stackKey] ?? 0.0;
                    $stackTotals[$stackKey] = $base + $value;
                }
                $end = $base + $value;
                $ranges[$seriesIndex][$index] = [$base, $end];
                $axis = $definition['axis'];
                $bounds[$axis] = [
                    min($bounds[$axis][0] ?? $end, $end),
                    max($bounds[$axis][1] ?? $end, $end),
                    ($bounds[$axis][2] ?? false) || $definition['type'] !== 'line',
                ];
                $item = ['label' => $definition['label'], 'value' => $value, 'color' => $definition['color']];
                if ($definition['prefix'] !== '' || $definition['suffix'] !== '') {
                    $formatted = rtrim(rtrim(number_format($value, 2, '.', ','), '0'), '.');
                    $item['formattedValue'] = $definition['prefix'] . $formatted . $definition['suffix'];
                }
                $payload[$index][] = $item;
            }
        }

        return [$ranges, $labels, $payload, $bounds];
    }

    private function scale(float $minimum, float $maximum, bool $includeZero, array $settings): array
    {
        if ($includeZero || !$this->sparkline) {
            $minimum = min(0, $minimum);
            $maximum = max(0, $maximum);
        }
        $domain = $settings['domain'] ?? [];
        $ticks = $settings['ticks'] ?? [];
        $ticks = is_array($ticks) ? array_values(array_unique(array_map('floatval', array_filter($ticks, fn ($value) => is_numeric($value) && is_finite((float) $value) && abs((float) $value) <= 1e300)))) : [];
        sort($ticks, SORT_NUMERIC);
        if (is_array($domain) && is_numeric($domain[0] ?? null) && is_numeric($domain[1] ?? null) && (float) $domain[0] < (float) $domain[1] && abs((float) $domain[0]) <= 1e300 && abs((float) $domain[1]) <= 1e300) {
            $minimum = min($minimum, (float) $domain[0]);
            $maximum = max($maximum, (float) $domain[1]);
            if ($ticks !== []) {
                return ['minimum' => $minimum, 'maximum' => $maximum, 'ticks' => array_values(array_filter($ticks, fn (float $tick) => $tick >= $minimum && $tick <= $maximum)), 'settings' => $settings];
            }
        }
        if ($minimum === $maximum) {
            $padding = abs($maximum) * .2 ?: 1;
            $minimum -= $padding;
            $maximum += $padding;
        }

        $roughStep = max(1e-300, ($maximum - $minimum) / 4);
        $power = 10 ** floor(log10($roughStep));
        $step = 10 * $power;
        foreach ([1, 2, 2.5, 5, 10] as $increment) {
            if ($roughStep <= $increment * $power) {
                $step = $increment * $power;
                break;
            }
        }

        $lower = (int) floor($minimum / $step);
        $upper = (int) ceil($maximum / $step);
        return [
            'minimum' => $lower * $step,
            'maximum' => $upper * $step,
            'ticks' => $ticks === []
                ? array_map(fn (int $index): float => $index * $step, range($lower, $upper))
                : array_values(array_filter($ticks, fn (float $tick) => $tick >= $lower * $step && $tick <= $upper * $step)),
            'settings' => $settings,
        ];
    }

    private function position(float $value, string $axis): float
    {
        $scale = $this->scales[$axis];
        $portion = ($value - $scale['minimum']) / ($scale['maximum'] - $scale['minimum']);

        return $this->horizontal
            ? $this->left + $portion * ($this->right - $this->left)
            : $this->bottom - $portion * ($this->bottom - $this->top);
    }

    private function gridline(float $position, ?bool $vertical = null): array
    {
        return ($vertical ?? $this->horizontal)
            ? [self::number($position), self::number($this->top), self::number($position), self::number($this->bottom)]
            : [self::number($this->left), self::number($position), self::number($this->right), self::number($position)];
    }

    private function tick(float $value, array $settings): string
    {
        $divisor = $settings['divisor'] ?? 1;
        $divisor = is_numeric($divisor) && is_finite((float) $divisor) && $divisor > 0 ? max(1e-300, (float) $divisor) : 1;
        $prefix = is_string($settings['prefix'] ?? null) ? $settings['prefix'] : '';
        $suffix = is_string($settings['suffix'] ?? null) ? $settings['suffix'] : '';
        $compact = (bool) ($settings['compact'] ?? ($divisor === 1.0 || $divisor === 1));
        return $prefix . $this->compactNumber($value / $divisor, $compact) . $suffix;
    }

    private function compactNumber(float $value, bool $compact): string
    {
        if ($value == 0) {
            return '0';
        }
        if ($compact && abs($value) >= 1000 && abs($value) < 1e9) {
            $divisor = abs($value) >= 1e6 ? 1e6 : 1000;

            return rtrim(rtrim(number_format($value / $divisor, 2, '.', ''), '0'), '.') . ($divisor === 1e6 ? 'M' : 'K');
        }
        if (abs($value) >= 1e9 || abs($value) < .01) {
            return sprintf('%.3g', $value);
        }

        return rtrim(rtrim(number_format($value, 3, '.', $compact ? ',' : ''), '0'), '.');
    }

    private function axisLabel(string $text, float $position, bool $numeric, float $step = 0, string $side = 'left'): array
    {
        if ($numeric ? $this->horizontal : !$this->horizontal) {
            return [
                'text' => $text,
                'axis' => 'x',
                'edge' => $position < 30 ? 'start' : ($position > self::WIDTH - 30 ? 'end' : 'middle'),
                'style' => 'left:' . self::number(100 * $position / self::WIDTH) . '%;top:' . self::number(100 * $this->bottom / $this->height) . '%;max-inline-size:' . self::number($step ? min(100, 100 * $step / self::WIDTH) : 17) . '%',
            ];
        }

        if ($side === 'right') {
            return [
                'text' => $text,
                'axis' => 'y-right',
                'edge' => 'start',
                'style' => 'left:' . self::number(100 * $this->right / self::WIDTH) . '%;top:' . self::number(100 * $position / $this->height) . '%;max-inline-size:max(8ch, calc(' . self::number(100 * (1 - $this->right / self::WIDTH)) . '% - .375rem))',
            ];
        }

        return [
            'text' => $text,
            'axis' => 'y',
            'edge' => 'end',
            'style' => 'right:' . self::number(100 * (1 - $this->left / self::WIDTH)) . '%;top:' . self::number(100 * $position / $this->height) . '%;max-inline-size:' . ($numeric ? 'max(8ch, ' : '') . 'calc(' . self::number(100 * $this->left / self::WIDTH) . '% - .375rem)' . ($numeric ? ')' : ''),
        ];
    }

    private function segments(array $ranges, array $positions, string $axis): array
    {
        $segments = [];
        $high = $low = [];
        foreach ($ranges as $index => $range) {
            if ($range === null) {
                if ($high !== []) {
                    $segments[] = [$high, $low];
                    $high = $low = [];
                }
                continue;
            }
            $high[] = [$positions[$index], $this->position($range[1], $axis)];
            $low[] = [$positions[$index], $this->position($range[0], $axis)];
        }
        if ($high !== []) {
            $segments[] = [$high, $low];
        }

        return $segments;
    }

    private function path(array $points, string $curve, string $start = 'M'): string
    {
        $point = fn (float $x, float $y): string => self::number($x) . ' ' . self::number($y);
        $path = $start . $point(...$points[0]);
        $last = count($points) - 1;
        $slope = [];

        if ($curve === 'monotone') {
            for ($i = 0; $i < $last; $i++) {
                $slope[$i] = ($points[$i + 1][1] - $points[$i][1]) / ($points[$i + 1][0] - $points[$i][0]);
            }
        }

        for ($i = 1; $i <= $last; $i++) {
            [$x1, $y1] = $points[$i - 1];
            [$x2, $y2] = $points[$i];
            if ($curve === 'monotone') {
                $dx = ($x2 - $x1) / 3;
                $from = $i === 1 ? $slope[0] : $this->tangent($slope[$i - 2], $slope[$i - 1]);
                $to = $i === $last ? $slope[$last - 1] : $this->tangent($slope[$i - 1], $slope[$i]);
                $path .= 'C' . $point($x1 + $dx, $y1 + $dx * $from) . ' ' . $point($x2 - $dx, $y2 - $dx * $to) . ' ' . $point($x2, $y2);
            } elseif ($curve === 'step') {
                $path .= 'H' . self::number(($x1 + $x2) / 2) . 'V' . self::number($y2) . 'H' . self::number($x2);
            } else {
                $path .= 'L' . $point($x2, $y2);
            }
        }

        return $path;
    }

    private function tangent(float $left, float $right): float
    {
        return $left * $right <= 0 ? 0 : (2 * $left * $right) / ($left + $right);
    }

    private function rect(float $x, float $y, float $width, float $height): array
    {
        return [self::number($x), self::number($y), self::number($width), self::number($height)];
    }

    private function roundedRect(array $rect, array $radii): string
    {
        [$x, $y, $width, $height] = array_map('floatval', $rect);
        [$tl, $tr, $br, $bl] = array_map(fn ($r) => min($r, $width / 2, $height / 2), $radii);
        $right = $x + $width;
        $bottom = $y + $height;
        $p = fn (float $a, float $b): string => self::number($a) . ' ' . self::number($b);

        return 'M' . $p($x + $tl, $y) . 'L' . $p($right - $tr, $y)
            . 'Q' . $p($right, $y) . ' ' . $p($right, $y + $tr) . 'L' . $p($right, $bottom - $br)
            . 'Q' . $p($right, $bottom) . ' ' . $p($right - $br, $bottom) . 'L' . $p($x + $bl, $bottom)
            . 'Q' . $p($x, $bottom) . ' ' . $p($x, $bottom - $bl) . 'L' . $p($x, $y + $tl)
            . 'Q' . $p($x, $y) . ' ' . $p($x + $tl, $y) . 'Z';
    }

    private static function number(float $value): string
    {
        return rtrim(rtrim(number_format($value, 4, '.', ''), '0'), '.');
    }
}
