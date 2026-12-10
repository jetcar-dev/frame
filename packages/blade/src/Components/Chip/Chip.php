<?php

namespace Jetcar\Jds\Components\Chip;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;
use Jetcar\Jds\Support\VisualOptions;

final class Chip extends Component
{
    public function __construct(
        public string $color = 'default',
        public string $variant = 'secondary',
        public string $size = 'md',
        public ?string $radius = null,
    ) {
        VisualOptions::validate($this->radius);
        foreach ([
            'color' => ['default', 'accent', 'success', 'warning', 'danger'],
            'variant' => ['primary', 'secondary', 'tertiary', 'soft', 'outline'],
            'size' => ['sm', 'md', 'lg'],
        ] as $prop => $choices) {
            if (! in_array($this->{$prop}, $choices, true)) {
                throw new InvalidArgumentException("Invalid JED chip {$prop}: {$this->{$prop}}.");
            }
        }
    }

    public function chipAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        return (new ComponentAttributeBag(FieldAttributes::normalizeAriaStates($attributes->all())))
            ->class(['jds-chip', 'jds-chip--'.$this->color, 'jds-chip--'.$this->variant, 'jds-chip--'.$this->size, VisualOptions::radiusClass($this->radius)])
            ->merge(['data-slot' => 'chip']);
    }

    public function render(): View
    {
        return view('jds::components.chip.chip');
    }
}
