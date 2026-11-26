<?php

namespace Jetcar\Jds\Components\Description;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Description extends Component
{
    public function __construct(public string $elementType = 'span')
    {
        if (! in_array($this->elementType, ['span', 'p', 'div'], true)) {
            throw new InvalidArgumentException("Invalid JDS description element type: {$this->elementType}.");
        }
    }

    public function render(): View
    {
        return view('jds::components.description.description');
    }
}
