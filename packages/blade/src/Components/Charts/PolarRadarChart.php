<?php

namespace Jetcar\Jds\Components\Charts;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class PolarRadarChart extends Component
{
    public function __construct(
        public array $data = [],
        public array $series = [['key' => 'value', 'label' => '값']],
        public string $categoryKey = 'category',
        public int $height = 300,
        public string|int $width = '100%',
        public int|float|string $outerRadius = '80%',
        public ?float $max = null,
        public int $levels = 4,
        public string $grid = 'polygon',
        public bool $showSpokes = true,
        public bool $showAngleAxis = true,
        public bool $showRadiusAxis = false,
        public bool $showTooltip = true,
        public bool $animated = true,
    ) {}

    public function render(): View
    {
        $width = PolarGeometry::canvasWidth($this->width, 400);
        $height = max(1, $this->height);
        $cx = $width / 2;
        $cy = $height / 2;
        $radius = PolarGeometry::radius($this->outerRadius, min($cx, $cy));
        $rows = array_values(array_filter($this->data, 'is_array'));
        $count = count($rows);
        $step = $count ? 360 / $count : 0;
        $points = [];
        $datasets = [];
        $ticks = [];
        $maximum = 0;

        foreach ($this->series as $series) {
            if (is_string($series)) {
                $series = ['key' => $series];
            }

            if (! is_array($series) || ! is_string($series['key'] ?? null)) {
                continue;
            }

            $key = $series['key'];
            $values = array_map(static fn ($row) => PolarGeometry::number($row[$key] ?? null), $rows);
            $maximum = max([$maximum, ...$values]);
            $datasets[] = [
                'label' => PolarGeometry::label($series['label'] ?? null, $key),
                'color' => PolarGeometry::color($series['color'] ?? null, count($datasets)),
                'fillOpacity' => min(1, max(0, PolarGeometry::number($series['fillOpacity'] ?? null, 0.2))),
                'strokeWidth' => max(0, PolarGeometry::number($series['strokeWidth'] ?? null, 2)),
                'dotRadius' => max(0, PolarGeometry::number($series['dotRadius'] ?? null, 0)),
                'dashed' => ($series['dashed'] ?? false) === true,
                'values' => $values,
                'nodes' => [],
            ];
        }

        $maximum = $this->max !== null && is_finite($this->max) && $this->max > 0 ? $this->max : max(1, $maximum);
        $coordinate = fn (float $r, int $index) => PolarGeometry::point($cx, $cy, $r, 90 - $index * $step);
        $levels = max(1, min($this->levels, 20));

        if ($count >= 3 && $radius > 0) {
            foreach ($rows as $index => $row) {
                $angle = 90 - $index * $step;
                $axis = $coordinate($radius, $index);
                $labelPosition = $coordinate($radius + 13, $index);
                $values = [];
                $anchor = $axis;

                foreach ($datasets as $seriesIndex => $dataset) {
                    $value = $dataset['values'][$index];
                    $node = $coordinate($radius * (max(0, min($value, $maximum)) / $maximum), $index);
                    $datasets[$seriesIndex]['nodes'][$index] = $node;
                    $values[] = ['label' => $dataset['label'], 'value' => $value, 'color' => $dataset['color']];
                    if ($seriesIndex === 0 && $node !== [$cx, $cy]) {
                        $anchor = $node;
                    }
                }

                $label = PolarGeometry::label($row[$this->categoryKey] ?? null, (string) ($index + 1));
                $textAlign = abs($labelPosition[0] - $cx) < 0.5 ? 'middle' : ($labelPosition[0] < $cx ? 'end' : 'start');
                $points[] = [
                    'label' => $label,
                    'aria-label' => implode(', ', [$label, ...array_map(fn ($item) => $item['label'].': '.$item['value'], $values)]),
                    'axis' => $axis,
                    'anchor' => $anchor,
                    'labelPosition' => $labelPosition,
                    'textAlign' => $textAlign,
                    'path' => PolarGeometry::sector($cx, $cy, 0, $radius + 5, $angle + $step / 2, -$step),
                    'values' => PolarGeometry::values($values),
                ];
            }

            for ($level = 0; $level <= $levels; $level++) {
                $r = $radius * $level / $levels;
                $nodes = [];

                foreach (array_keys($rows) as $index) {
                    $nodes[] = implode(',', $coordinate($r, $index));
                }

                $ticks[] = [
                    'r' => $r,
                    'nodes' => implode(' ', $nodes),
                    'value' => round($maximum * ($level / $levels), 2),
                    'label' => PolarGeometry::point($cx, $cy, $r, 30),
                ];
            }
        }

        return view('jds::components.radar-chart.index', [
            'cx' => $cx,
            'cy' => $cy,
            'points' => $points,
            'datasets' => $datasets,
            'ticks' => $ticks,
            'viewBox' => "0 0 $width $height",
            'plotWidth' => PolarGeometry::dimension($this->width),
            'plotHeight' => $height,
        ]);
    }
}
