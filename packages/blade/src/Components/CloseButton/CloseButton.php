<?php

namespace Jetcar\Jds\Components\CloseButton;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;

final class CloseButton extends Component
{
    public function __construct(
        public string $variant = 'default',
        public string $type = 'button',
        public bool $isDisabled = false,
        public bool $isPending = false,
    ) {
        if ($this->variant !== 'default') {
            throw new InvalidArgumentException("Invalid JED close button variant: {$this->variant}.");
        }

        if (! in_array($this->type, ['button', 'submit', 'reset'], true)) {
            throw new InvalidArgumentException("Invalid JED close button type: {$this->type}.");
        }
    }

    public function buttonAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $attributes = new ComponentAttributeBag(FieldAttributes::normalizeAriaStates($attributes->all()));
        $disabled = $this->isDisabled || ! in_array($attributes->get('disabled'), [null, false], true);
        $defaults = [
            'type' => $this->isPending ? 'button' : $this->type,
            'data-slot' => 'close-button',
            'disabled' => $disabled,
            'data-disabled' => $disabled ? 'true' : null,
            'aria-label' => $attributes->get('aria-labelledby') === null ? 'Close' : null,
        ];

        $attributes = $attributes->except(['disabled', 'data-disabled']);
        if ($this->isPending) {
            $attributes = $attributes->except(['aria-disabled', 'aria-busy', 'data-pending']);
            $defaults += [
                'is-pending' => true,
                'data-jds-pending-type' => $this->type,
                'aria-disabled' => 'true',
                'aria-busy' => 'true',
                'data-pending' => 'true',
            ];
        }

        return $attributes->class(['jds-close-button', 'jds-close-button--default'])->merge($defaults);
    }

    public function render(): View
    {
        return view('jds::components.close-button.close-button');
    }
}
