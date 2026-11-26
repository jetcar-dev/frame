<?php

namespace Jetcar\Jds\Components\Badge;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;
use Jetcar\Jds\Support\SlotContent;

final class Badge extends Component
{
    public function __construct(
        public string $color = 'default',
        public string $variant = 'primary',
        public string $size = 'md',
        public string $placement = 'top-right',
    ) {
        foreach ([
            'color' => ['default', 'accent', 'success', 'warning', 'danger'],
            'variant' => ['primary', 'secondary', 'soft'],
            'size' => ['sm', 'md', 'lg'],
            'placement' => ['top-right', 'top-left', 'bottom-right', 'bottom-left'],
        ] as $prop => $choices) {
            if (! in_array($this->{$prop}, $choices, true)) {
                throw new InvalidArgumentException("Invalid JDS badge {$prop}: {$this->{$prop}}.");
            }
        }
    }

    public function badgeAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        return (new ComponentAttributeBag(FieldAttributes::normalizeAriaStates($attributes->all())))
            ->class(['jds-badge', 'jds-badge--'.$this->color, 'jds-badge--'.$this->variant, 'jds-badge--'.$this->size, 'jds-badge--'.$this->placement])
            ->merge(['data-slot' => 'badge']);
    }

    public function usesImplicitLabel(ComponentSlot $slot): bool
    {
        return SlotContent::isPlainText($slot);
    }

    public function render(): View
    {
        return view('jds::components.badge.badge');
    }
}
