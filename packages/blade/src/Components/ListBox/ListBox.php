<?php

namespace Jetcar\Jds\Components\ListBox;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;

final class ListBox extends Component
{
    private string $uid;

    private array $initialKeys;

    private array $disabled;

    private array $registered = [];

    public function __construct(
        public string $selectionMode = 'none',
        public string $selectionBehavior = 'toggle',
        ?array $selectedKeys = null,
        array $defaultSelectedKeys = [],
        array $disabledKeys = [],
        public string $variant = 'default',
        public bool $disallowEmptySelection = false,
    ) {
        if (! in_array($selectionMode, ['none', 'single', 'multiple'], true)
            || ! in_array($selectionBehavior, ['toggle', 'replace'], true)
            || ! in_array($variant, ['default', 'danger'], true)) {
            throw new InvalidArgumentException('Invalid JED ListBox options.');
        }

        $keys = array_values(array_unique(array_map('strval', $selectedKeys ?? $defaultSelectedKeys)));
        $this->initialKeys = match ($selectionMode) {
            'none' => [],
            'single' => array_slice($keys, 0, 1),
            default => $keys,
        };
        $this->disabled = array_values(array_unique(array_map('strval', $disabledKeys)));
        $this->uid = 'jds-list-box-'.Str::uuid();
    }

    public function jdsListBox(): self
    {
        return $this;
    }

    public function listBoxAttributes(bool $standalone): ComponentAttributeBag
    {
        return $this->attributes->class(['jds-list-box', 'jds-list-box--'.$this->variant])->merge([
            'data-slot' => 'list-box',
            'role' => 'listbox',
            'aria-orientation' => 'vertical',
            'tabindex' => $standalone ? '0' : '-1',
        ] + ($standalone ? [
            'id' => $this->uid,
            'aria-multiselectable' => $this->selectionMode === 'multiple' ? 'true' : null,
            'data-jds-list-box' => '',
            'data-selection-mode' => $this->selectionMode,
            'data-selection-behavior' => $this->selectionBehavior,
            'data-disallow-empty-selection' => $this->disallowEmptySelection ? 'true' : null,
            'data-disabled-keys' => json_encode($this->disabled, JSON_THROW_ON_ERROR),
            'data-selected-keys' => json_encode($this->initialKeys, JSON_THROW_ON_ERROR),
        ] : []));
    }

    public function registerOption(string $value, string $text, bool $disabled): array
    {
        if ($value === '' || isset($this->registered[$value])) {
            throw new InvalidArgumentException('JED ListBox item values must be unique and non-empty.');
        }

        $this->registered[$value] = true;

        return [
            'value' => $value,
            'text' => $text,
            'disabled' => $disabled || in_array($value, $this->disabled, true),
            'selected' => in_array($value, $this->initialKeys, true),
        ];
    }

    public function render(): View
    {
        return view('jds::components.list-box.list-box');
    }
}
