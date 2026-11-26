<?php

namespace Jetcar\Jds\Components\Switch;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;

final class SwitchField extends Component
{
    public function __construct(
        public string $size = 'md',
        public bool $checked = false,
        public bool $disabled = false,
        public bool $required = false,
        public bool $isInvalid = false,
        public bool $isReadOnly = false,
    ) {
        if (! in_array($size, ['sm', 'md', 'lg'], true)) {
            throw new InvalidArgumentException("Invalid JDS switch size: {$size}.");
        }
    }

    public function fieldAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        return $attributes->filter(fn ($value, $name) => ! $this->isInputAttribute($name))
            ->class(['jds-switch', "jds-switch--{$this->size}"])
            ->merge(['data-slot' => 'switch']);
    }

    public function inputAttributes(ComponentAttributeBag $attributes, ?string $descriptionId, ?string $errorId): ComponentAttributeBag
    {
        $input = FieldAttributes::normalizeAriaStates(
            $attributes->filter(fn ($value, $name) => $this->isInputAttribute($name))->all()
        );

        if ($this->isInvalid) {
            $input['aria-invalid'] = 'true';
        }
        if ($this->isReadOnly) {
            $input['aria-readonly'] = 'true';
        }
        $invalid = ! in_array($input['aria-invalid'] ?? null, [null, '', 'false'], true);
        $input['aria-describedby'] = FieldAttributes::idReferences(
            $input['aria-describedby'] ?? null,
            $descriptionId,
            $invalid ? $errorId : null,
        );

        return (new ComponentAttributeBag($input))->merge([
            'class' => 'jds-switch__input',
            'role' => 'switch',
            'type' => 'checkbox',
            'checked' => $this->checked,
            'disabled' => $this->disabled,
            'required' => $this->required,
        ]);
    }

    public function stateAttributes(ComponentAttributeBag $input): array
    {
        return [
            'data-selected' => $this->checked ? 'true' : null,
            'data-disabled' => $this->disabled ? 'true' : null,
            'data-required' => $this->required ? 'true' : null,
            'data-invalid' => ! in_array($input->get('aria-invalid'), [null, '', 'false'], true) ? 'true' : null,
            'data-readonly' => $input->get('aria-readonly') === 'true' ? 'true' : null,
        ];
    }

    public function render(): View
    {
        return view('jds::components.switch.switch');
    }

    private function isInputAttribute(string $name): bool
    {
        return in_array($name, ['id', 'name', 'value', 'form', 'autofocus', 'autocomplete', 'tabindex'], true)
            || str_starts_with($name, 'aria-')
            || str_starts_with($name, 'on')
            || str_starts_with($name, 'wire:model')
            || str_starts_with($name, 'x-model');
    }
}
