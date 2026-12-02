<?php

namespace Jetcar\Jds\Components\ToggleButtonGroup;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Components\ToggleButton\ToggleButton;
use Jetcar\Jds\Support\DirectButtonChildren;

final class ToggleButtonGroup extends Component
{
    private const MARKER = 'data-jds-toggle-button-group-candidate';

    private array $buttons = [];

    public function __construct(
        public string $selectionMode = 'single',
        public ?string $orientation = null,
        public string $size = 'md',
        public bool $fullWidth = false,
        public bool $isDetached = false,
        public bool $isDisabled = false,
        public bool $disallowEmptySelection = false,
        public array $defaultSelectedKeys = [],
        public ?array $selectedKeys = null,
    ) {
        foreach ([
            'selectionMode' => ['single', 'multiple'],
            'orientation' => [null, 'horizontal', 'vertical'],
            'size' => ToggleButton::SIZES,
        ] as $prop => $allowed) {
            if (! in_array($this->{$prop}, $allowed, true)) {
                throw new InvalidArgumentException("Invalid JED toggle button group {$prop}: {$this->{$prop}}.");
            }
        }
    }

    public function jdsToggleButtonGroup(): self
    {
        return $this;
    }

    public function groupAttributes(ComponentAttributeBag $attributes, ?string $toolbarOrientation = null): ComponentAttributeBag
    {
        $orientation = $this->orientation ?? $toolbarOrientation ?? 'horizontal';
        $role = $attributes->get('role', $this->selectionMode === 'single' ? 'radiogroup' : ($toolbarOrientation ? 'group' : 'toolbar'));

        return $attributes->class([
            'jds-toggle-button-group',
            "jds-toggle-button-group--{$orientation}",
            'jds-toggle-button-group--full-width' => $this->fullWidth,
            'jds-toggle-button-group--detached' => $this->isDetached,
        ])->merge([
            'role' => $role,
            'aria-orientation' => $role === 'group' ? null : $orientation,
            'data-slot' => 'toggle-button-group',
            'data-selection-mode' => $this->selectionMode,
            'data-disallow-empty-selection' => $this->disallowEmptySelection ? 'true' : null,
            'data-controlled' => $this->selectedKeys !== null ? 'true' : null,
            'data-disabled' => $this->isDisabled ? 'true' : null,
            'data-selected-keys' => json_encode($this->initialKeys(), JSON_THROW_ON_ERROR),
        ]);
    }

    public function registerButton(ComponentAttributeBag $local, ComponentAttributeBag $grouped): HtmlString
    {
        $marker = (string) Str::uuid();
        $tag = $local.' '.self::MARKER.'="'.$marker.'"';
        if ((string) $grouped->get('id') === '') {
            $grouped = $grouped->except('id')->merge(['id' => 'jds-toggle-'.$marker]);
        }
        $this->buttons[$marker] = [$tag, $local, $grouped];

        return new HtmlString($tag);
    }

    public function groupContent(ComponentSlot $slot): HtmlString
    {
        $html = $slot->toHtml();
        if ($this->buttons === []) {
            return new HtmlString($html);
        }

        $direct = DirectButtonChildren::markers($html, self::MARKER);
        $keys = [];
        foreach ($direct as $marker => $_) {
            if (isset($this->buttons[$marker])) {
                $keys[] = (string) $this->buttons[$marker][2]->get('id');
            }
        }
        $selected = array_values(array_intersect($this->initialKeys(), $keys));
        $single = $this->selectionMode === 'single';
        if ($single) {
            $selected = array_slice($selected, 0, 1);
        }

        $replacements = [];
        foreach ($this->buttons as $marker => [$tag, $local, $grouped]) {
            $checked = in_array((string) $grouped->get('id'), $selected, true);
            $owned = $grouped->except(['role', 'aria-checked', 'aria-pressed', 'is-selected', 'data-selected'])->merge([
                'role' => $single ? 'radio' : null,
                $single ? 'aria-checked' : 'aria-pressed' => $checked ? 'true' : 'false',
                'data-selected' => $checked ? 'true' : null,
            ]);
            $replacements['<button '.$tag.'>'] = '<button '.(isset($direct[$marker]) ? $owned : $local).'>';
        }

        return new HtmlString(strtr($html, $replacements));
    }

    private function initialKeys(): array
    {
        return array_values(array_unique(array_map('strval', $this->selectedKeys ?? $this->defaultSelectedKeys)));
    }

    public function render(): View
    {
        return view('jds::components.toggle-button-group.toggle-button-group');
    }
}
