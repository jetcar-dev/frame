<?php

namespace Jetcar\Jds\Components\Label;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Label extends Component
{
    public function __construct(
        public bool $isRequired = false,
        public bool $isDisabled = false,
        public bool $isInvalid = false,
        public string $elementType = 'label',
    ) {
        if (! in_array($this->elementType, ['label', 'span'], true)) {
            throw new InvalidArgumentException("Invalid JED label element type: {$this->elementType}.");
        }
    }

    public function render(): View
    {
        return view('jds::components.label.label');
    }
}
