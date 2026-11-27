<?php

namespace Jetcar\Jds\Components\Meter;

use Illuminate\Contracts\View\View;
use Jetcar\Jds\Components\ProgressIndicator;

final class Meter extends ProgressIndicator
{
    protected const COMPONENT = 'meter';

    protected const ROLE = 'meter';

    public function __construct(
        string $size = 'md',
        string $color = 'accent',
        float $value = 0,
        float $minValue = 0,
        float $maxValue = 100,
        ?string $valueLabel = null,
    ) {
        parent::__construct($size, $color, $value, $minValue, $maxValue, valueLabel: $valueLabel);
    }

    public function meterStyle(): string
    {
        return sprintf('--meter-percentage: %.10F%%;', $this->percentage());
    }

    public function render(): View
    {
        return view('jds::components.meter.meter');
    }
}
