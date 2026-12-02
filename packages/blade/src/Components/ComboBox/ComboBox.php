<?php

namespace Jetcar\Jds\Components\ComboBox;

use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Components\Select\Select;

final class ComboBox extends Select
{
    public const COMPONENT = 'combo-box';

    public function __construct(
        string|array|null $value = null,
        string|array|null $defaultValue = null,
        ?string $selectedKey = null,
        ?string $defaultSelectedKey = null,
        public ?string $inputValue = null,
        public ?string $defaultInputValue = null,
        string $selectionMode = 'single',
        string $variant = 'primary',
        bool $fullWidth = false,
        bool $isRequired = false,
        bool $isDisabled = false,
        public bool $isReadOnly = false,
        ?bool $isInvalid = null,
        string $validationBehavior = 'native',
        array $validationErrors = [],
        array $disabledKeys = [],
        bool $defaultOpen = false,
        ?bool $isOpen = null,
        bool $autoFocus = false,
        bool $allowsEmptyCollection = false,
        public bool $allowsCustomValue = false,
        public string $menuTrigger = 'focus',
        public string $formValue = 'key',
    ) {
        if (! in_array($menuTrigger, ['focus', 'input', 'manual'], true)
            || ! in_array($formValue, ['key', 'text'], true)) {
            throw new InvalidArgumentException('Invalid JED ComboBox options.');
        }

        parent::__construct(
            value: $value ?? $selectedKey,
            defaultValue: $defaultValue ?? $defaultSelectedKey,
            selectionMode: $selectionMode,
            variant: $variant,
            placeholder: '',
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
    }

    public function rootAttributes(): ComponentAttributeBag
    {
        return parent::rootAttributes()->merge([
            'data-menu-trigger' => $this->menuTrigger,
            'data-form-value' => $this->submitsText() ? 'text' : 'key',
            'data-allow-custom-value' => $this->allowsCustomValue ? 'true' : null,
            'data-initial-input' => $this->inputValue ?? $this->defaultInputValue,
            'data-readonly' => $this->isReadOnly || $this->attributes->has('readonly') ? 'true' : null,
        ]);
    }

    public function controlAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $root = $this->attributes;
        $defaults = $this->triggerAttributes(new ComponentAttributeBag, false)
            ->only(['id', 'aria-label', 'aria-labelledby', 'aria-describedby', 'aria-details', 'aria-invalid', 'disabled']);

        return $attributes->except('name')->merge($defaults->all() + [
            'role' => 'combobox',
            'aria-autocomplete' => 'list',
            'aria-expanded' => 'false',
            'aria-readonly' => $this->isReadOnly || $root->has('readonly') ? 'true' : null,
            'readonly' => $this->isReadOnly || $root->has('readonly'),
            'autocomplete' => $root->get('autocomplete', 'off'),
            'value' => $this->inputValue ?? $this->defaultInputValue
                ?? ($this->selectionMode === 'single' ? $this->valueMarker() : ''),
            'name' => $this->submitsText() ? $root->get('name') : null,
            'form' => $root->get('form'),
        ]);
    }

    public function nativeAttributes(): ComponentAttributeBag
    {
        $attributes = parent::nativeAttributes();

        return $this->submitsText() ? $attributes->except(['name', 'required']) : $attributes;
    }

    private function submitsText(): bool
    {
        return $this->allowsCustomValue || $this->formValue === 'text';
    }
}
