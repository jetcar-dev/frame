<?php

namespace Jetcar\Jds\Components\TextArea;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;
use Jetcar\Jds\Support\VisualOptions;

final class TextArea extends Component
{
    public string $variant;

    private bool $usesDefaultVariant;

    public function __construct(
        ?string $variant = null,
        public bool $fullWidth = false,
        public string $size = 'md',
        public ?string $radius = null,
    ) {
        VisualOptions::validate($this->radius, $this->size);
        $this->variant = $variant ?? 'primary';
        $this->usesDefaultVariant = $variant === null;

        if (! in_array($this->variant, ['primary', 'secondary', 'outline'], true)) {
            throw new InvalidArgumentException("Invalid JED textarea variant: {$this->variant}.");
        }
    }

    public function textareaAttributes(ComponentAttributeBag $attributes, ?string $fieldVariant = null, bool $grouped = false): ComponentAttributeBag
    {
        $normalized = FieldAttributes::normalizeAriaStates($attributes->except('value')->getAttributes());
        $variant = $this->usesDefaultVariant ? ($fieldVariant ?? $this->variant) : $this->variant;

        return (new ComponentAttributeBag($normalized))->class($grouped ? ['jds-input-group__input'] : [
            'jds-textarea',
            "jds-textarea--{$variant}",
            "jds-textarea--{$this->size}",
            VisualOptions::radiusClass($this->radius),
            'jds-textarea--full-width' => $this->fullWidth,
        ])->merge(['data-slot' => $grouped ? 'input-group-textarea' : 'textarea']);
    }

    public function initialValue(ComponentAttributeBag $attributes, ComponentSlot $slot): string
    {
        // Decode Blade's HTML before the view escapes it as textarea text.
        $value = $attributes->get('value') ?? $slot;

        return html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public function render(): View
    {
        return view('jds::components.textarea.textarea');
    }
}
