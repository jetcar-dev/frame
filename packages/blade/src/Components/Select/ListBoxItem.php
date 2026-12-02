<?php

namespace Jetcar\Jds\Components\Select;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Components\ListBox\ListBox;

final class ListBoxItem extends Component
{
    public function __construct(
        public ?string $value = null,
        public ?string $textValue = null,
        public bool $isDisabled = false,
        public string $variant = 'default',
    ) {}

    public function jdsListBoxItem(): self
    {
        return $this;
    }

    public function options(Select|ListBox|null $field, ComponentSlot $slot): ComponentAttributeBag
    {
        $key = $this->value ?? $this->attributes->get('id');
        if ($key === null || $key === '') {
            throw new InvalidArgumentException('A JED ListBox item requires a value or id.');
        }
        $label = $this->textValue ?? trim(html_entity_decode(strip_tags($slot->toHtml()), ENT_QUOTES, 'UTF-8'));
        $option = $field?->registerOption($key, $label, $this->isDisabled)
            ?? ['value' => $key, 'text' => $label, 'disabled' => $this->isDisabled, 'selected' => false];

        return $this->attributes->class(['jds-list-box-item', 'jds-list-box-item--'.$this->variant])->merge([
            'data-slot' => 'list-box-item', 'data-key' => $option['value'], 'data-text-value' => $option['text'],
            'data-selected' => $option['selected'] ? 'true' : null,
            'data-disabled' => $option['disabled'] ? 'true' : null,
            'data-jds-item-disabled' => $this->isDisabled ? 'true' : null,
            'role' => 'option', 'tabindex' => '-1',
            'aria-selected' => $field instanceof ListBox && $field->selectionMode === 'none' ? null : ($option['selected'] ? 'true' : 'false'),
            'aria-disabled' => $option['disabled'] ? 'true' : null,
            'aria-label' => $this->textValue,
        ]);
    }

    public function render(): View
    {
        return view('jds::components.list-box.item');
    }
}
