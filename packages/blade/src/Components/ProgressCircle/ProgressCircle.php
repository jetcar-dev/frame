<?php

namespace Jetcar\Jds\Components\ProgressCircle;

use Illuminate\Contracts\View\View;
use Jetcar\Jds\Components\ProgressIndicator;

final class ProgressCircle extends ProgressIndicator
{
    protected const COMPONENT = 'progress-circle';

    public const CIRCUMFERENCE = 32 * M_PI;

    public function dashOffset(): float
    {
        return self::CIRCUMFERENCE * ($this->isIndeterminate ? 0.75 : 1 - $this->percentage() / 100);
    }

    public function render(): View
    {
        return view('jds::components.progress-circle.progress-circle');
    }
}
