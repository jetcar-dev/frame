<?php

namespace Jetcar\Jds\Components\CellSelect;

use Illuminate\Contracts\View\View;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Components\Select\Select;

final class CellSelect extends Select
{
    public array $choices;

    public function __construct(
        string|array|null $value = null,
        string|array|null $defaultValue = null,
        string $selectionMode = 'single',
        string $variant = 'default',
        ?string $placeholder = null,
        bool $fullWidth = false,
        bool $isRequired = false,
        bool $isDisabled = false,
        ?bool $isInvalid = null,
        string $validationBehavior = 'native',
        array $validationErrors = [],
        array $disabledKeys = [],
        bool $defaultOpen = false,
        ?bool $isOpen = null,
        bool $autoFocus = false,
        bool $allowsEmptyCollection = false,
        public ?string $label = null,
        array $options = [],
    ) {
        if (! in_array($variant, ['default', 'secondary'], true)) {
            throw new InvalidArgumentException('Invalid Frame cell-select variant: '.$variant);
        }

        parent::__construct(
            value: $value,
            defaultValue: $defaultValue,
            selectionMode: $selectionMode,
            variant: $variant === 'default' ? 'primary' : 'secondary',
            placeholder: $placeholder,
            fullWidth: $fullWidth,
            isRequired: $isRequired,
            isDisabled: $isDisabled,
            isInvalid: $isInvalid,
            validationBehavior: $validationBehavior,
            validationErrors: $validationErrors,
            disabledKeys: $disabledKeys,
            defaultOpen: $defaultOpen,
            isOpen: $isOpen,
            autoFocus: $autoFocus,
            allowsEmptyCollection: $allowsEmptyCollection,
        );
        $this->variant = $variant;
        $this->choices = [];
        foreach ($options as $key => $text) {
            if (! is_string($text) && ! is_numeric($text)) {
                throw new InvalidArgumentException('Cell Select options must map values to text labels.');
            }
            $this->choices[] = ['value' => (string) $key, 'text' => (string) $text];
        }
    }

    public function rootAttributes(): ComponentAttributeBag
    {
        return parent::rootAttributes()->class(['jds-cell-select', 'jds-cell-select--'.$this->variant]);
    }

    public function triggerAttributes(ComponentAttributeBag $attributes, bool $fullWidth): ComponentAttributeBag
    {
        return parent::triggerAttributes($attributes, $fullWidth)->class('jds-cell-select__trigger--'.$this->variant);
    }

    public function render(): View
    {
        return view('jds::components.cell-select.cell-select');
    }
}
