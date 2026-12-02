<?php

namespace Jetcar\Jds\Components\Checkbox;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Components\CheckboxGroup\CheckboxGroup;
use Jetcar\Jds\Support\FieldAttributes;

final class Checkbox extends Component
{
    public function __construct(
        public ?string $variant = null,
        public bool $checked = false,
        public bool $disabled = false,
        public bool $required = false,
        public bool $isIndeterminate = false,
        public bool $isInvalid = false,
        public bool $isReadOnly = false,
        public bool $rounded = false,
        public string $size = 'md',
    ) {
        if (! in_array($this->variant, [null, 'primary', 'secondary'], true)) {
            throw new InvalidArgumentException("Invalid JED checkbox variant: {$this->variant}.");
        }

        if (! in_array($this->size, ['sm', 'md', 'lg', 'xl'], true)) {
            throw new InvalidArgumentException("Invalid JED checkbox size: {$this->size}.");
        }
    }

    public function jdsCheckbox(): self
    {
        return $this;
    }

    public function stateAttributes(ComponentAttributeBag $input): array
    {
        return [
            'data-selected' => $input->get('checked') ? 'true' : null,
            'data-indeterminate' => $this->isIndeterminate ? 'true' : null,
            'data-disabled' => $input->get('disabled') ? 'true' : null,
            'data-required' => $input->get('required') ? 'true' : null,
            'data-invalid' => ! in_array($input->get('aria-invalid'), [null, '', 'false'], true) ? 'true' : null,
            'data-readonly' => $input->get('aria-readonly') === 'true' ? 'true' : null,
        ];
    }

    public function fieldAttributes(ComponentAttributeBag $attributes, ?CheckboxGroup $group): ComponentAttributeBag
    {
        $variant = $this->variant ?? $group?->variant ?? 'primary';

        return $attributes->filter(fn ($value, $name) => ! $this->isInputAttribute($name))
            ->class([
                'jds-checkbox',
                "jds-checkbox--{$variant}",
                'jds-checkbox--rounded' => $this->rounded,
                "jds-checkbox--{$this->size}" => $this->size !== 'md',
            ])
            ->merge(['data-slot' => 'checkbox']);
    }

    public function inputAttributes(ComponentAttributeBag $attributes, ?string $descriptionId, ?string $errorId, ?CheckboxGroup $group): ComponentAttributeBag
    {
        $input = FieldAttributes::normalizeAriaStates(
            $attributes->filter(fn ($value, $name) => $this->isInputAttribute($name))->getAttributes()
        );

        if ($this->isInvalid) {
            $input['aria-invalid'] = 'true';
        }
        if ($this->isReadOnly || $group?->isReadOnly) {
            $input['aria-readonly'] = 'true';
        }

        $invalid = isset($input['aria-invalid']) && ! in_array($input['aria-invalid'], ['', 'false'], true);
        $input['aria-describedby'] = FieldAttributes::idReferences(
            $input['aria-describedby'] ?? null,
            $descriptionId,
            $invalid || $group?->invalid() ? $errorId : null,
            $group?->descriptionReference(),
        );

        $input['name'] ??= $group?->name;
        $input['form'] ??= $group?->form;
        if ($group?->invalid()) {
            $input['data-jds-previous-invalid'] = $input['aria-invalid'] ?? '';
            $input['aria-invalid'] = 'true';
        }

        return (new ComponentAttributeBag($input))->merge([
            'class' => 'jds-checkbox__input',
            'type' => 'checkbox',
            'checked' => $group?->selected((string) ($input['value'] ?? 'on'), $this->checked) ?? $this->checked,
            'disabled' => $this->disabled || $group?->isDisabled,
            'required' => $this->required,
            'data-jds-checkbox-input' => '',
            'data-jds-indeterminate' => $this->isIndeterminate ? 'true' : null,
            'data-jds-checkbox-group-item' => $group ? '' : null,
        ]);
    }

    public function render(): View
    {
        return view('jds::components.checkbox.checkbox');
    }

    private function isInputAttribute(string $name): bool
    {
        return in_array($name, ['id', 'name', 'value', 'form', 'autofocus', 'tabindex'], true)
            || str_starts_with($name, 'aria-')
            || str_starts_with($name, 'on')
            || str_starts_with($name, 'wire:model')
            || str_starts_with($name, 'x-model');
    }
}
