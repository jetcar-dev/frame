<?php

namespace Jetcar\Jds\Components\Input;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;
use Jetcar\Jds\Support\VisualOptions;

final class Input extends Component
{
    private const VARIANTS = ['primary', 'secondary', 'outline', 'bordered'];

    private const MASKABLE_TYPES = ['text', 'tel', 'search', 'url', 'password'];

    public string $variant;

    private bool $usesDefaultVariant;

    public function __construct(
        ?string $variant = null,
        public bool $fullWidth = false,
        public ?string $mask = null,
        public string $size = 'md',
        public ?string $radius = null,
    ) {
        VisualOptions::validate($this->radius, $this->size);
        $this->variant = $variant ?? 'primary';
        $this->usesDefaultVariant = $variant === null;

        if (! in_array($this->variant, self::VARIANTS, true)) {
            throw new InvalidArgumentException("Invalid JED input variant: {$this->variant}.");
        }

        if ($this->mask !== null && $this->mask !== 'comma') {
            $tokens = $this->unescapedMask();

            if (! preg_match('/[9ak]/', $tokens) || str_contains($tokens, '\\') || preg_match('/[\x00-\x1F]/', $this->mask)) {
                throw new InvalidArgumentException('A JED input mask must be comma or a pattern using 9, a or k.');
            }
        }
    }

    public function inputAttributes(ComponentAttributeBag $attributes, ?string $fieldVariant = null, bool $grouped = false): ComponentAttributeBag
    {
        $normalized = FieldAttributes::normalizeAriaStates($attributes->getAttributes());

        if ($this->mask !== null) {
            $type = strtolower(trim($normalized['type'] ?? 'text'));

            if (! in_array($type, self::MASKABLE_TYPES, true)) {
                throw new InvalidArgumentException('A JED input mask requires type text, tel, search, url or password.');
            }

            if ($this->mask === 'comma' || ! preg_match('/[ak]/', $this->unescapedMask())) {
                $normalized['inputmode'] ??= 'numeric';
            }
        }

        $value = $normalized['value'] ?? null;

        if (is_string($value)) {
            // The attribute bag trims serialized strings. Keep whitespace in the input value.
            $normalized['value'] = preg_replace_callback(
                '/\A\s+|\s+\z/',
                static fn (array $match): string => strtr($match[0], [
                    ' ' => '&#32;', "\t" => '&#9;', "\r" => '&#13;', "\n" => '&#10;', "\v" => '&#11;', "\f" => '&#12;',
                ]),
                $value,
            );
        }

        $variant = $this->usesDefaultVariant ? ($fieldVariant ?? $this->variant) : $this->variant;

        return (new ComponentAttributeBag($normalized))->class($grouped ? ['jds-input-group__input'] : [
            'jds-input',
            "jds-input--{$variant}",
            "jds-input--{$this->size}",
            VisualOptions::radiusClass($this->radius),
            'jds-input--full-width' => $this->fullWidth,
        ])->merge([
            'type' => 'text',
            'data-slot' => $grouped ? 'input-group-input' : 'input',
            'data-jds-mask' => $this->mask,
        ]);
    }

    public function render(): View
    {
        return view('jds::components.input.input');
    }

    private function unescapedMask(): string
    {
        return preg_replace('/\x5c./u', '', $this->mask ?? '') ?? '';
    }
}
