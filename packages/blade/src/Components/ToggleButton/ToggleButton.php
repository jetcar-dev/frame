<?php

namespace Jetcar\Jds\Components\ToggleButton;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Components\ToggleButtonGroup\ToggleButtonGroup;
use Jetcar\Jds\Support\FieldAttributes;

final class ToggleButton extends Component
{
    public const SIZES = ['sm', 'md', 'lg'];

    public function __construct(
        public string $variant = 'default',
        public ?string $size = null,
        public string $type = 'button',
        public bool $isIconOnly = false,
        public bool $fullWidth = false,
        public ?bool $isSelected = null,
        public bool $defaultSelected = false,
        public ?bool $isDisabled = null,
    ) {
        foreach ([
            'variant' => ['default', 'ghost'],
            'size' => self::SIZES,
            'type' => ['button', 'submit', 'reset'],
        ] as $prop => $allowed) {
            if ($this->{$prop} !== null && ! in_array($this->{$prop}, $allowed, true)) {
                throw new InvalidArgumentException("Invalid JED toggle button {$prop}: {$this->{$prop}}.");
            }
        }
    }

    public function buttonAttributes(ComponentAttributeBag $attributes, ?ToggleButtonGroup $group = null): HtmlString
    {
        $attributes = new ComponentAttributeBag(FieldAttributes::normalizeAriaStates($attributes->all()));
        $local = $this->resolveAttributes($attributes);

        return $group === null
            ? new HtmlString($local->toHtml())
            : $group->registerButton($local, $this->resolveAttributes($attributes, $group));
    }

    private function resolveAttributes(ComponentAttributeBag $attributes, ?ToggleButtonGroup $group = null): ComponentAttributeBag
    {
        $size = $this->size ?? $group?->size ?? 'md';
        $disabled = ($this->isDisabled ?? $group?->isDisabled ?? false)
            || ! in_array($attributes->get('disabled'), [null, false], true);
        $selected = $this->isSelected ?? $this->defaultSelected;

        return $attributes
            ->except(['disabled', 'aria-pressed', 'data-selected', 'data-disabled', 'data-slot'])
            ->class([
                'jds-toggle-button',
                "jds-toggle-button--{$size}",
                "jds-toggle-button--{$this->variant}",
                'jds-toggle-button--icon-only' => $this->isIconOnly,
                'jds-toggle-button--full-width' => $this->fullWidth,
            ])
            ->merge([
                'type' => $this->type,
                'data-slot' => 'toggle-button',
                'disabled' => $disabled,
                'data-disabled' => $disabled || $attributes->get('aria-disabled') === 'true' ? 'true' : null,
                'aria-pressed' => $selected ? 'true' : 'false',
                'data-selected' => $selected ? 'true' : null,
                'is-selected' => $this->isSelected === null ? null : ($selected ? 'true' : 'false'),
            ]);
    }

    public function render(): View
    {
        return view('jds::components.toggle-button.toggle-button');
    }
}
