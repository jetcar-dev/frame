<?php

namespace Jetcar\Jds\Components\RadioGroup;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;

final class RadioGroup extends Component
{
    private string $generatedId;

    private ?string $labelId = null;

    private array $messageIds = [];

    public function __construct(
        public ?string $name = null,
        public ?string $value = null,
        public ?string $defaultValue = null,
        public string $variant = 'primary',
        public string $orientation = 'vertical',
        public bool $isDisabled = false,
        public bool $isRequired = false,
        public bool $isReadOnly = false,
        public ?bool $isInvalid = null,
        public array $validationErrors = [],
        public ?string $form = null,
    ) {
        if (! in_array($this->variant, ['primary', 'secondary'], true)) {
            throw new InvalidArgumentException("Invalid JED radio group variant: {$this->variant}.");
        }
        if (! in_array($this->orientation, ['vertical', 'horizontal'], true)) {
            throw new InvalidArgumentException("Invalid JED radio group orientation: {$this->orientation}.");
        }

        $this->generatedId = 'jds-radio-group-'.Str::uuid();
        $this->name ??= $this->generatedId;
    }

    public function jdsRadioGroup(): self
    {
        return $this;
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

        return (new ComponentAttributeBag($attributes))->class(['jds-radio-group', 'jds-radio-group--'.$this->variant])->merge([
            'role' => 'radiogroup',
            'data-slot' => 'radio-group',
            'aria-orientation' => $this->orientation,
            'data-orientation' => $this->orientation,
            'aria-required' => $this->isRequired ? 'true' : null,
            'data-required' => $this->isRequired ? 'true' : null,
            'aria-disabled' => $this->isDisabled ? 'true' : null,
            'data-disabled' => $this->isDisabled ? 'true' : null,
            'aria-readonly' => $this->isReadOnly ? 'true' : null,
            'data-readonly' => $this->isReadOnly ? 'true' : null,
            'data-invalid' => $this->invalid() ? 'true' : null,
        ]);
    }

    public function render(): View
    {
        return view('jds::components.radio-group.radio-group');
    }

    private function messageReferences(): ?string
    {
        return FieldAttributes::idReferences($this->messageIds['description'] ?? null, $this->invalid() ? ($this->messageIds['error'] ?? null) : null);
    }
}
