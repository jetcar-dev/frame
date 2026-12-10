<?php

namespace Jetcar\Jds\Components\Charts;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class PolarRadialChart extends Component
{
    public function __construct(
        public array $data = [],
        public string $dataKey = 'value',
        public string $nameKey = 'name',
        public int $height = 300,
        public string|int $width = '100%',
        public int|float|string $innerRadius = '30%',
        public int|float|string $outerRadius = '80%',
        public float $startAngle = 90,
        public float $endAngle = -270,
        public float $barSize = 10,
        public float $max = 100,
        public bool $showTrack = true,
        public bool $rounded = false,
        public bool $showTooltip = true,
        public ?string $centerValue = null,
        public ?string $centerLabel = null,
        public bool $animated = true,
    ) {}

    public function render(): View
    {
        $width = PolarGeometry::canvasWidth($this->width, $this->height);
        $height = max(1, $this->height);
        $cx = $width / 2;
        $cy = $height / 2;
        $limit = min($cx, $cy);
        $outer = PolarGeometry::radius($this->outerRadius, $limit);
        $inner = min($outer, PolarGeometry::radius($this->innerRadius, $limit));
        $rows = array_values(array_filter($this->data, 'is_array'));
        $count = count($rows);
        $band = $count ? ($outer - $inner) / $count : 0;
        $thickness = min($band, max(0, PolarGeometry::number($this->barSize, 10)));
        $angle = PolarGeometry::angle($this->startAngle, 90);
        $span = PolarGeometry::span($this->startAngle, $this->endAngle);
        $defaultMax = PolarGeometry::number($this->max, 100);
        $defaultMax = $defaultMax > 0 ? $defaultMax : 100;
        $marks = [];

        if ($thickness > 0 && $span !== 0.0) {
            foreach ($rows as $index => $row) {
                $maximum = PolarGeometry::number($row['max'] ?? null, $defaultMax);
                $maximum = $maximum > 0 ? $maximum : $defaultMax;
                $value = PolarGeometry::number($row[$this->dataKey] ?? null);
                $label = PolarGeometry::label($row[$this->nameKey] ?? null, (string) ($index + 1));
                $shownValue = PolarGeometry::label($row['displayValue'] ?? null, (string) $value);
                $color = PolarGeometry::color($row['color'] ?? $row['fill'] ?? null, $index);
                $r = $inner + ($index + 0.5) * $band;
                $length = $span * (max(0, min($value, $maximum)) / $maximum);
                $track = PolarGeometry::arc($cx, $cy, $r, $angle, $span);
                [$x, $y] = PolarGeometry::point($cx, $cy, $r, $angle + $length / 2);
                $marks[] = [
                    'label' => $label,
                    'value' => $shownValue,
                    'color' => $color,
                    'track' => $track,
                    'path' => $length === 0.0 ? null : PolarGeometry::arc($cx, $cy, $r, $angle, $length),
                    'x' => $x,
                    'y' => $y,
                    'values' => PolarGeometry::values([[
                        'label' => $label,
                        'value' => $value,
                        'color' => $color,
                        ...isset($row['displayValue']) ? ['formattedValue' => $shownValue] : [],
                    ]]),
                ];
            }
        }

        return view('jds::components.radial-chart.index', [
            'marks' => $marks,
            'thickness' => $thickness,
            'viewBox' => "0 0 $width $height",
            'plotWidth' => PolarGeometry::dimension($this->width),
            'plotHeight' => $height,
        ]);
    }
}
