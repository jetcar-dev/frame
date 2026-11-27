<?php

namespace Jetcar\Jds\Components\ProgressBar;

use Illuminate\Contracts\View\View;
use Jetcar\Jds\Components\ProgressIndicator;

final class ProgressBar extends ProgressIndicator
{
    protected const COMPONENT = 'progress-bar';

    public function progressStyle(): string
    {
        $percentage = rtrim(rtrim(sprintf('%.10F', $this->percentage()), '0'), '.');

        return "--progress-bar-percentage: {$percentage}%;";
    }

    public function render(): View
    {
        return view('jds::components.progress-bar.progress-bar');
    }
}
