<?php

namespace Jetcar\Jds\Components\InputGroup;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Components\TextField\TextField;
use Jetcar\Jds\Support\FieldAttributes;

final class InputGroup extends Component
{
    public function __construct(
        public ?string $variant = null,
        public bool $fullWidth = false,
        public ?bool $isDisabled = null,
        public ?bool $isInvalid = null,
        public bool $isReadOnly = false,
    ) {
        if ($this->variant !== null && ! in_array($this->variant, ['primary', 'secondary'], true)) {
            throw new InvalidArgumentException("Invalid JDS input group variant: {$this->variant}.");
        }
    }

    public function groupAttributes(?TextField $field): ComponentAttributeBag
    {
        $attributes = new ComponentAttributeBag(FieldAttributes::normalizeAriaStates($this->attributes->all()));
        $variant = $this->variant ?? $field?->variant ?? 'primary';
        $inherited = [];
        $states = [];

        foreach (['disabled' => $this->isDisabled, 'invalid' => $this->isInvalid] as $name => $state) {
            $data = 'data-'.$name;
            $aria = $attributes->get('aria-'.$name);

            if ($field && $state === null && $aria === null && ! $attributes->has($data)) {
                $inherited[] = $name;
                $state = $field->stateAttributes()[$data] === 'true';
            }

            $states[$data] = ($state ?? ! in_array($aria, [null, '', 'false'], true)) ? 'true' : null;
        }

        return $attributes->class([
            'jds-input-group',
            'jds-input-group--'.$variant,
            'jds-input-group--full-width' => $this->fullWidth,
        ])->merge($states + [
            'data-slot' => 'input-group',
            'data-readonly' => $this->isReadOnly ? 'true' : null,
            'data-jds-field-state' => $inherited === [] ? null : implode(' ', $inherited),
            'role' => $field ? 'presentation' : 'group',
        ]);
    }

    public function render(): View
    {
        return view('jds::components.input-group.input-group');
    }
}
