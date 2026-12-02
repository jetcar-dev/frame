<?php

namespace Jetcar\Jds\Components\Kbd;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Kbd extends Component
{
    public function __construct(public string $variant = 'default')
    {
        if (! in_array($this->variant, ['default', 'light'], true)) {
            throw new InvalidArgumentException("Invalid JED kbd variant: {$this->variant}.");
        }
    }

    public function render(): View
    {
        return view('jds::components.kbd.kbd');
    }
}
