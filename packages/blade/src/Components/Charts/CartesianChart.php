<?php

namespace Jetcar\Jds\Components\Charts;

use Illuminate\View\Component;

abstract class CartesianChart extends Component
{
    protected const TYPE = 'line';

    public readonly string $kind;
    public readonly string $cssWidth;
    public readonly int $plotHeight;
    public readonly bool $horizontal;
    public readonly array $geometry;
    public readonly string $chartLabel;

    public function __construct(
        array $data = [],
        array $series = ['value'],
        string $xKey = 'label',
        int $height = 300,
        int|string $width = '100%',
        array $margin = [],
        bool $showGrid = true,
        bool $showXAxis = true,
        bool $showYAxis = true,
        public bool $sparkline = false,
        string $orientation = 'vertical',
        public bool $showTooltip = true,
        array $leftAxis = [],
        array $rightAxis = [],
        public bool $animated = true,
    ) {
        $this->kind = static::TYPE . '-chart';
        $this->chartLabel = match (static::TYPE) {
            'area' => '영역 차트',
            'bar' => '막대 차트',
            'composed' => '복합 차트',
            default => '선 차트',
        };

        $this->horizontal = static::TYPE === 'bar' && $orientation === 'horizontal';
        $this->plotHeight = max(24, min(1600, $height));
        $this->cssWidth = is_int($width)
            ? max(1, $width) . 'px'
            : (preg_match('/^\d+(?:\.\d+)?(?:px|%)$/D', $width) ? $width : '100%');

        $this->geometry = (new CartesianGeometry(
            $this->plotHeight,
            $this->horizontal,
            $showGrid && !$sparkline,
            $showXAxis && !$sparkline,
            $showYAxis && !$sparkline,
            $sparkline,
            $margin,
            $leftAxis,
            $rightAxis,
        ))->build($data, $series, $xKey, static::TYPE);
    }

    public function render()
    {
        return view('jds::components.cartesian-chart.chart');
    }
}
