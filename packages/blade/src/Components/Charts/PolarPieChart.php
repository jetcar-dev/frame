<?php

namespace Jetcar\Jds\Components\Charts;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class PolarPieChart extends Component
{
    public function __construct(
        public array $data = [],
        public string $dataKey = 'value',
        public string $nameKey = 'name',
        public int $height = 300,
        public string|int $width = '100%',
        public int|float|string $innerRadius = 0,
        public int|float|string $outerRadius = '80%',
        public float $startAngle = 0,
        public float $endAngle = 360,
        public float $paddingAngle = 0,
        public bool $rounded = false,
        public bool $showLabels = false,
        public array $rings = [],
        public ?string $centerValue = null,
        public ?string $centerLabel = null,
        public bool $showTooltip = true,
        public bool $animated = true,
    ) {}

    public function render(): View
    {
        $width = PolarGeometry::canvasWidth($this->width, $this->showLabels ? 360 : 300);
        $height = max(1, $this->height);
        $cx = $width / 2;
        $cy = $height / 2;
        $limit = min($cx, $cy);
        $sectors = [];
        $rings = $this->rings ?: [['data' => $this->data]];

        foreach ($rings as $ring) {
            if (! is_array($ring) || ! is_array($ring['data'] ?? null)) {
                continue;
            }

            $outer = PolarGeometry::radius($ring['outerRadius'] ?? $this->outerRadius, $limit);
            // Percentage radii share the same chart-size basis, including nested rings.
            $inner = min($outer, PolarGeometry::radius($ring['innerRadius'] ?? $this->innerRadius, $limit));
            $span = PolarGeometry::span($this->startAngle, $this->endAngle);
            $angle = PolarGeometry::angle($this->startAngle);
            $items = [];

            foreach ($ring['data'] as $index => $row) {
                if (! is_array($row)) {
                    continue;
                }

                $value = PolarGeometry::number($row[$ring['dataKey'] ?? $this->dataKey] ?? null);

                if ($value > 0) {
                    $items[] = [
                        'label' => PolarGeometry::label($row[$ring['nameKey'] ?? $this->nameKey] ?? null, (string) $index),
                        'value' => $value,
                        'color' => PolarGeometry::color($row['color'] ?? $row['fill'] ?? null, count($items)),
                    ];
                }
            }

            if ($items === [] || $outer <= $inner || $span === 0.0) {
                continue;
            }

            $full = abs($span) >= 360;
            $direction = $span < 0 ? -1 : 1;
            $gaps = max(1, count($items) - ($full ? 0 : 1));
            $padding = count($items) > 1 ? min(max(0, PolarGeometry::number($ring['paddingAngle'] ?? $this->paddingAngle)), abs($span) / ($gaps * 2)) : 0;
            $extent = abs($span) - $padding * $gaps;
            $peak = max(array_column($items, 'value'));
            $total = array_sum(array_map(fn ($item) => $item['value'] / $peak, $items));
            $angle += $full && count($items) > 1 ? $direction * $padding / 2 : 0;

            foreach ($items as $item) {
                $slice = $direction * (($item['value'] / $peak) / $total) * $extent;
                $middle = $angle + $slice / 2;
                [$x, $y] = PolarGeometry::point($cx, $cy, ($inner + $outer) / 2, $middle);
                [$lineX, $lineY] = PolarGeometry::point($cx, $cy, $outer, $middle);
                [$labelX, $labelY] = PolarGeometry::point($cx, $cy, $outer + 16, $middle);

                $radius = ($inner + $outer) / 2;
                $thickness = $outer - $inner;
                $inset = rad2deg(asin($thickness / 2 / $radius));
                $isRounded = ($ring['rounded'] ?? $this->rounded) && $inner > 0 && abs($slice) > 2 * $inset && abs($slice) < 360;
                $sectors[] = $item + [
                    'path' => $isRounded
                        ? PolarGeometry::arc($cx, $cy, $radius, $angle + $direction * $inset, $slice - 2 * $direction * $inset)
                        : PolarGeometry::sector($cx, $cy, $inner, $outer, $angle, $slice),
                    'strokeWidth' => $isRounded ? $thickness : null,
                    'values' => PolarGeometry::values([['label' => $item['label'], 'value' => $item['value'], 'color' => $item['color']]]),
                    'x' => $x,
                    'y' => $y,
                    'line' => "M $lineX $lineY L $labelX $labelY",
                    'labelX' => $labelX + ($labelX < $cx ? -3 : 3),
                    'labelY' => $labelY,
                    'labelSide' => $labelX < $cx ? 'end' : 'start',
                    'hasLabel' => $ring['showLabels'] ?? $this->showLabels,
                ];

                $angle += $slice + $direction * $padding;
            }
        }

        return view('jds::components.pie-chart.index', [
            'sectors' => $sectors,
            'viewBox' => "0 0 $width $height",
            'plotWidth' => PolarGeometry::dimension($this->width),
            'plotHeight' => $height,
            'sweepStart' => 90 - PolarGeometry::angle($this->startAngle),
            'sweepCounterclockwise' => $this->endAngle > $this->startAngle,
        ]);
    }
}
