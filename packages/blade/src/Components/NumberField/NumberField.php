<?php

namespace Jetcar\Jds\Components\NumberField;

use Illuminate\Contracts\View\View;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Illuminate\View\ComponentSlot;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;

final class NumberField extends Component
{
    private const INPUT_ATTRIBUTES = [
        'id', 'name', 'form', 'disabled', 'readonly', 'required', 'autofocus', 'autocomplete',
        'placeholder', 'inputmode', 'enterkeyhint', 'tabindex', 'spellcheck', 'autocorrect',
    ];

    private string $generatedId;

    private ?ComponentAttributeBag $input = null;

    private ?string $labelId = null;

    private array $messageIds = [];

    public function __construct(
        public string $variant = 'primary',
        public bool $fullWidth = false,
        public float|int|null $value = null,
        public float|int|null $defaultValue = null,
        public float|int|null $minValue = null,
        public float|int|null $maxValue = null,
        public float|int|null $step = null,
        public ?string $locale = null,
        public array $formatOptions = [],
        public bool $isRequired = false,
        public bool $isDisabled = false,
        public bool $isReadOnly = false,
        public bool $isWheelDisabled = false,
        public ?bool $isInvalid = null,
        public array $validationErrors = [],
        public string $validationBehavior = 'native',
        public string $commitBehavior = 'snap',
    ) {
        if (! in_array($variant, ['primary', 'secondary'], true)) {
            throw new InvalidArgumentException("Invalid JED number field variant: {$variant}.");
        }
        if (! in_array($validationBehavior, ['native', 'aria'], true) || ! in_array($commitBehavior, ['snap', 'validate'], true)) {
            throw new InvalidArgumentException('Invalid NumberField validation or commit behavior.');
        }
        foreach ([$value, $defaultValue, $minValue, $maxValue, $step] as $number) {
            if ($number !== null && ! is_finite($number)) {
                throw new InvalidArgumentException('NumberField requires finite numbers.');
            }
        }
        if (($step !== null && $step <= 0) || ($minValue !== null && $maxValue !== null && $minValue > $maxValue)) {
            throw new InvalidArgumentException('NumberField requires a positive step and an ordered range.');
        }

        $this->generatedId = 'jds-number-field-'.Str::uuid();
    }

    public function jdsNumberField(): self
    {
        return $this;
    }

    public function labelAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $this->labelId = $attributes->get('id') ?? $this->generatedId.'-label';

        return $attributes->merge(['id' => $this->labelId, 'for' => $this->generatedId.'-input']);
    }

    public function messageAttributes(ComponentAttributeBag $attributes, bool $error = false, bool $hasContent = true): ComponentAttributeBag
    {
        $key = $error ? 'error' : 'description';
        $id = $attributes->get('id') ?? $this->generatedId.'-'.$key;
        if ($hasContent && ! self::hasAttribute($attributes->get('hidden'))) {
            $this->messageIds[$key] = $id;
        }

        return $attributes->merge(['id' => $id], escape: false);
    }

    public function inputAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        if ($this->input !== null) {
            throw new InvalidArgumentException('A NumberField accepts one number-field.input.');
        }
        $defaults = $this->attributes->filter(fn ($value, $name) => $this->isInputAttribute($name))->all();
        $input = FieldAttributes::normalizeAriaStates($attributes->merge($defaults, escape: false)->all());
        $input['id'] ??= $this->generatedId;
        $input['required'] = $this->isRequired || self::hasAttribute($input['required'] ?? null);
        $input['disabled'] = $this->isDisabled || self::hasAttribute($input['disabled'] ?? null);
        $input['readonly'] = $this->isReadOnly || self::hasAttribute($input['readonly'] ?? null);
        if ($this->isInvalid ?? ($this->validationErrors !== [])) {
            $input['aria-invalid'] = 'true';
        }
        $this->input = new ComponentAttributeBag($input);

        unset($input['name'], $input['value'], $input['type']);
        if ($this->validationBehavior === 'aria') {
            $input['aria-required'] = $input['required'] ? 'true' : null;
            unset($input['required']);
        }
        $input['aria-describedby'] = $this->generatedId.'-links';

        return (new ComponentAttributeBag($input))->class('jds-number-field__input')->merge([
            'type' => 'text',
            'data-slot' => 'number-field-input',
            'aria-roledescription' => 'Number field',
            'value' => $this->value ?? $this->defaultValue,
            'autocomplete' => 'off',
            'autocorrect' => 'off',
            'spellcheck' => 'false',
            'inputmode' => $this->inputMode(),
            'data-jds-number-inputmode' => isset($input['inputmode']) ? null : '',
        ]);
    }

    public function groupAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        return $attributes->class([
            'jds-number-field__group',
            'jds-number-field__group--full-width' => $this->fullWidth,
        ])->merge(['data-slot' => 'number-field-group', 'role' => 'group']);
    }

    public function buttonAttributes(ComponentAttributeBag $attributes, string $direction, bool $buttonDisabled): ComponentAttributeBag
    {
        $disabled = $this->isDisabled || $this->isReadOnly
            || self::hasAttribute($this->attributes->get('disabled')) || self::hasAttribute($this->attributes->get('readonly'));
        $id = $attributes->get('id') ?? $this->generatedId.'-'.$direction;
        $hasLabel = $attributes->has('aria-label') || $attributes->has('aria-labelledby');
        $attributes = $attributes->except(['type', 'slot', 'disabled']);

        return $attributes->class("jds-number-field__{$direction}-button")->merge([
            'type' => 'button',
            'data-slot' => "number-field-{$direction}-button",
            'slot' => $direction,
            'id' => $id,
            'tabindex' => '-1',
            'aria-label' => $direction === 'increment' ? 'Increase' : 'Decrease',
            'aria-labelledby' => $hasLabel ? null : $id.' '.$this->generatedId.'-button-label',
            'aria-controls' => $this->generatedId.'-input',
            'disabled' => $disabled || $buttonDisabled,
            'data-jds-step-disabled' => $buttonDisabled ? '' : null,
        ]);
    }

    public function fieldAttributes(): ComponentAttributeBag
    {
        return $this->attributes->filter(fn ($value, $name) => ! $this->isInputAttribute($name))
            ->class([
                'jds-number-field', 'jds-number-field--'.$this->variant,
                'jds-number-field--full-width' => $this->fullWidth,
            ])->merge([
                'data-slot' => 'number-field',
                'data-min' => $this->minValue,
                'data-max' => $this->maxValue,
                'data-step' => $this->step,
                'data-locale' => $this->locale,
                'data-format-options' => $this->formatOptions === [] ? null : json_encode($this->formatOptions, JSON_THROW_ON_ERROR),
                'data-commit-behavior' => $this->commitBehavior,
                'data-validation-behavior' => $this->validationBehavior,
                'data-wheel-disabled' => $this->isWheelDisabled ? 'true' : null,
                'data-required' => $this->input?->get('required') ? 'true' : null,
                'data-disabled' => $this->input?->get('disabled') ? 'true' : null,
                'data-readonly' => $this->input?->get('readonly') ? 'true' : null,
                'data-invalid' => $this->invalid() ? 'true' : null,
            ]);
    }

    public function submissionAttributes(): ComponentAttributeBag
    {
        return new ComponentAttributeBag([
            'name' => $this->input?->get('name'),
            'form' => $this->input?->get('form'),
            'disabled' => $this->input?->get('disabled'),
            'value' => $this->value ?? $this->defaultValue ?? '',
        ]);
    }

    public function fieldContent(ComponentSlot $slot): HtmlString
    {
        $html = FieldAttributes::replaceDescriptionReference(
            $slot->toHtml(),
            $this->generatedId.'-links',
            FieldAttributes::idReferences(
                $this->input?->get('aria-describedby'),
                $this->messageIds[$this->invalid() ? 'error' : 'description'] ?? null,
            ),
        );
        $id = $this->input?->get('id');
        $labelId = $this->input?->get('aria-labelledby') ?? $this->labelId;
        $buttonLabel = $this->generatedId.'-button-label';
        $html = preg_replace_callback(
            '/ aria-labelledby="([^"]+) '.preg_quote($buttonLabel, '/').'"/',
            fn ($match) => $labelId === null ? '' : ' '.new ComponentAttributeBag(['aria-labelledby' => $match[1].' '.$labelId]),
            $html,
        );

        return new HtmlString(strtr($html, [
            'for="'.$this->generatedId.'-input"' => (string) new ComponentAttributeBag(['for' => $id]),
            'aria-controls="'.$this->generatedId.'-input"' => (string) new ComponentAttributeBag(['aria-controls' => $id]),
        ]));
    }

    public function render(): View
    {
        return view('jds::components.number-field.number-field');
    }

    private function invalid(): bool
    {
        return ! in_array($this->input?->get('aria-invalid'), [null, '', 'false'], true);
    }

    private function inputMode(): string
    {
        $digits = $this->formatOptions['maximumFractionDigits'] ?? null;
        $percent = ($this->formatOptions['style'] ?? null) === 'percent';

        return $digits === 0 || ($percent && $digits === null) ||
            ($this->step !== null && floor($this->step) === (float) $this->step)
            ? 'numeric' : 'decimal';
    }

    private function isInputAttribute(string $name): bool
    {
        return in_array($name, self::INPUT_ATTRIBUTES, true) || str_starts_with($name, 'aria-')
            || str_starts_with($name, 'on') || str_starts_with($name, 'wire:model') || str_starts_with($name, 'x-model');
    }

    private static function hasAttribute(mixed $value): bool
    {
        return $value !== null && $value !== false;
    }
}
