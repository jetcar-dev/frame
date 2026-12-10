<?php

namespace Jetcar\Jds\Components\Button;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Components\ButtonGroup\ButtonGroup;
use Jetcar\Jds\Components\Disclosure\Disclosure;
use Jetcar\Jds\Components\Disclosure\DisclosureGroup;
use Jetcar\Jds\Support\VisualOptions;

final class Button extends Component
{
    public const VARIANTS = ['primary', 'secondary', 'tertiary', 'outline', 'ghost', 'danger', 'danger-soft'];

    public const SIZES = ['sm', 'md', 'lg'];

    private const TYPES = ['button', 'submit', 'reset'];

    public string $variant;

    public string $size;

    public bool $fullWidth;

    public bool $isDisabled;

    private readonly array $allowGroupDefault;

    public function __construct(
        ?string $variant = null,
        ?string $size = null,
        public string $type = 'button',
        ?bool $fullWidth = null,
        public bool $isIconOnly = false,
        ?bool $isDisabled = null,
        public bool $isPending = false,
        public ?string $loadingText = null,
        public ?string $radius = null,
    ) {
        VisualOptions::validate($this->radius);
        $this->variant = $variant ?? 'primary';
        $this->size = $size ?? 'md';
        $this->fullWidth = $fullWidth ?? false;
        $this->isDisabled = $isDisabled ?? false;
        $this->allowGroupDefault = [
            'variant' => $variant === null,
            'size' => $size === null,
            'fullWidth' => $fullWidth === null,
            'isDisabled' => $isDisabled === null,
        ];

        foreach (['variant' => self::VARIANTS, 'size' => self::SIZES, 'type' => self::TYPES] as $prop => $choices) {
            if (! in_array($this->{$prop}, $choices, true)) {
                throw new InvalidArgumentException("Invalid JED button {$prop}: {$this->{$prop}}.");
            }
        }
    }

    public function classes(?ButtonGroup $group = null): array
    {
        $size = ($this->allowGroupDefault['size'] ? $group?->size : null) ?? $this->size;
        $variant = ($this->allowGroupDefault['variant'] ? $group?->variant : null) ?? $this->variant;
        $fullWidth = ($this->allowGroupDefault['fullWidth'] ? $group?->fullWidth : null) ?? $this->fullWidth;

        return [
            'jds-button',
            "jds-button--{$size}",
            "jds-button--{$variant}",
            VisualOptions::radiusClass($this->radius),
            'jds-button--full-width' => $fullWidth,
            'jds-button--icon-only' => $this->isIconOnly,
        ];
    }

    public function buttonAttributes(ComponentAttributeBag $attributes, ?ButtonGroup $group = null, ?Disclosure $disclosure = null, ?DisclosureGroup $disclosureGroup = null): HtmlString
    {
        $local = $this->resolveAttributes($attributes);
        if ($disclosure !== null) {
            $local = $disclosure->triggerAttributes($local, $disclosure->expanded($disclosureGroup), $disclosureGroup?->isDisabled ?? false, styled: true);
        }
        if ($group === null) {
            return new HtmlString($local->toHtml());
        }
        $grouped = $this->resolveAttributes($attributes, $group);
        if ($disclosure !== null) {
            $grouped = $disclosure->triggerAttributes($grouped, $disclosure->expanded($disclosureGroup), $disclosureGroup?->isDisabled ?? false, styled: true);
        }

        return $group->registerButton($local, $grouped);
    }

    private function resolveAttributes(ComponentAttributeBag $attributes, ?ButtonGroup $group = null): ComponentAttributeBag
    {
        $isDisabled = ($this->allowGroupDefault['isDisabled'] ? $group?->isDisabled : null) ?? $this->isDisabled;
        $disabled = $isDisabled || ! in_array($attributes->get('disabled'), [null, false], true);
        $defaults = [
            'type' => $this->isPending ? 'button' : $this->type,
            'disabled' => $disabled,
            'data-disabled' => $disabled ? 'true' : null,
            'data-slot' => 'button',
        ];
        $attributes = $attributes->except(['type', 'disabled', 'data-disabled']);

        if ($this->isPending) {
            $attributes = $attributes->except(['aria-disabled', 'aria-busy', 'data-pending', 'data-jds-pending-type']);
            $defaults += [
                'is-pending' => true,
                'data-jds-pending-type' => $this->type,
                'aria-disabled' => 'true',
                'aria-busy' => 'true',
                'data-pending' => 'true',
            ];
        }

        return $attributes->class($this->classes($group))->merge($defaults);
    }

    public function render(): View
    {
        return view('jds::components.button.button');
    }
}
