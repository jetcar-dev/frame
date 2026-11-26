<?php

namespace Jetcar\Jds\Components\RadioGroup;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use Jetcar\Jds\Support\FieldAttributes;

final class Radio extends Component
{
    private string $generatedId;

    private array $messageIds = [];

    public function __construct(
        public string $value,
        public bool $isDisabled = false,
    ) {
        $this->generatedId = 'jds-radio-'.Str::uuid();
    }

    public function jdsRadio(): self
    {
        return $this;
    }

    public function stateAttributes(RadioGroup $group): array
    {
        return [
            'data-selected' => $this->selected($group) ? 'true' : null,
            'data-disabled' => $this->isDisabled || $group->isDisabled ? 'true' : null,
            'data-readonly' => $group->isReadOnly ? 'true' : null,
            'data-invalid' => $group->invalid() ? 'true' : null,
            'data-required' => $group->isRequired ? 'true' : null,
        ];
    }

    public function fieldAttributes(RadioGroup $group): ComponentAttributeBag
    {
        return $this->attributes->filter(fn ($value, $name) => ! $this->belongsToInput($name))
            ->class('jds-radio')
            ->merge(['data-slot' => 'radio'] + $this->stateAttributes($group));
    }

    public function inputAttributes(RadioGroup $group): ComponentAttributeBag
    {
        $attributes = FieldAttributes::normalizeAriaStates(
            $this->attributes->filter(fn ($value, $name) => $this->belongsToInput($name))->all()
        );
        $attributes['aria-describedby'] = FieldAttributes::idReferences(
            $attributes['aria-describedby'] ?? null, $this->generatedId.'-links', $group->descriptionReference(),
        );

        return (new ComponentAttributeBag($attributes))->merge([
            'id' => $this->generatedId,
            'type' => 'radio',
            'class' => 'jds-radio__input',
            'name' => $group->name,
            'value' => $this->value,
            'form' => $group->form,
            'checked' => $this->selected($group),
            'disabled' => $this->isDisabled || $group->isDisabled,
            'required' => $group->isRequired,
        ]);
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

    public function fieldContent(ComponentSlot $slot, RadioGroup $group): HtmlString
    {
        $ids = FieldAttributes::idReferences($this->messageIds['description'] ?? null, $group->invalid() ? ($this->messageIds['error'] ?? null) : null);

        return new HtmlString(FieldAttributes::replaceDescriptionReference($slot->toHtml(), $this->generatedId.'-links', $ids));
    }

    public function render(): View
    {
        return view('jds::components.radio-group.radio');
    }

    private function selected(RadioGroup $group): bool
    {
        return ($group->value ?? $group->defaultValue) === $this->value;
    }

    private function belongsToInput(string $name): bool
    {
        return in_array($name, ['id', 'autofocus', 'tabindex'], true)
            || str_starts_with($name, 'aria-')
            || str_starts_with($name, 'on')
            || str_starts_with($name, 'wire:model')
            || str_starts_with($name, 'x-model');
    }
}
