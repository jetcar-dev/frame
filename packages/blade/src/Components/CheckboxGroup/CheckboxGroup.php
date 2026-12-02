<?php

namespace Jetcar\Jds\Components\CheckboxGroup;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;

final class CheckboxGroup extends Component
{
    private string $generatedId;

    private ?string $labelId = null;

    private array $messageIds = [];

    public function __construct(
        public ?string $name = null,
        public ?array $value = null,
        public ?array $defaultValue = null,
        public string $variant = 'primary',
        public bool $isDisabled = false,
        public bool $isRequired = false,
        public bool $isReadOnly = false,
        public ?bool $isInvalid = null,
        public array $validationErrors = [],
        public ?string $form = null,
    ) {
        if (! in_array($this->variant, ['primary', 'secondary'], true)) {
            throw new InvalidArgumentException("Invalid JED checkbox group variant: {$this->variant}.");
        }

        $this->generatedId = 'jds-checkbox-group-'.Str::uuid();
    }

    public function jdsCheckboxGroup(): self
    {
        return $this;
    }

    public function selected(string $option, bool $checked): bool
    {
        $selection = $this->value ?? $this->defaultValue;

        return $selection === null ? $checked : in_array($option, $selection, true);
    }

    public function invalid(): bool
    {
        return ($this->isInvalid ?? $this->validationErrors !== [])
            || ! in_array($this->attributes->get('aria-invalid'), [null, false, '', 'false'], true)
            || $this->attributes->get('data-invalid') === 'true';
    }

    public function labelAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $this->labelId ??= $attributes->get('id') ?? $this->generatedId.'-label';

        return $attributes->merge(['id' => $this->labelId], escape: false);
    }

    public function messageAttributes(ComponentAttributeBag $attributes, bool $error = false, bool $hasContent = true): ComponentAttributeBag
    {
        $slot = $error ? 'error' : 'description';
        $id = $attributes->get('id') ?? $this->generatedId.'-'.$slot;
        if ($hasContent && in_array($attributes->get('hidden'), [null, false], true)) {
            $this->messageIds[$slot] = $id;
        }

        return $attributes->merge(['id' => $id], escape: false);
    }

    public function descriptionReference(): string
    {
        return $this->generatedId.'-links';
    }

    public function groupContent(ComponentSlot $slot): HtmlString
    {
        return new HtmlString(FieldAttributes::replaceDescriptionReference(
            $slot->toHtml(), $this->descriptionReference(), $this->messageReferences(),
        ));
    }

    public function groupAttributes(): ComponentAttributeBag
    {
        $attributes = FieldAttributes::normalizeAriaStates($this->attributes->all());
        $attributes['aria-labelledby'] ??= empty($attributes['aria-label']) ? $this->labelId : null;
        $attributes['aria-describedby'] = FieldAttributes::idReferences($attributes['aria-describedby'] ?? null, $this->messageReferences());
        if ($this->invalid()) {
            $attributes['aria-invalid'] = 'true';
        }

        return (new ComponentAttributeBag($attributes))->class(['jds-checkbox-group', 'jds-checkbox-group--'.$this->variant])->merge([
            'role' => 'group',
            'data-slot' => 'checkbox-group',
            'aria-disabled' => $this->isDisabled ? 'true' : null,
            'data-disabled' => $this->isDisabled ? 'true' : null,
            'data-required' => $this->isRequired ? 'true' : null,
            'data-readonly' => $this->isReadOnly ? 'true' : null,
            'data-invalid' => $this->invalid() ? 'true' : null,
        ]);
    }

    public function render(): View
    {
        return view('jds::components.checkbox-group.checkbox-group');
    }

    private function messageReferences(): ?string
    {
        return FieldAttributes::idReferences($this->messageIds['description'] ?? null, $this->invalid() ? ($this->messageIds['error'] ?? null) : null);
    }
}
