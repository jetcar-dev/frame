<?php

namespace Jetcar\Jds\Components\NumberStepper;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use NumberFormatter;

final class NumberStepper extends Component
{
    public readonly float $initial;

    public readonly string $uid;

    public function __construct(
        public string $size = 'md',
        public ?float $value = null,
        ?float $defaultValue = null,
        public ?float $minValue = null,
        public ?float $maxValue = null,
        public float $step = 1,
        public ?string $label = null,
        public ?string $locale = null,
        public array $formatOptions = [],
        public bool $isDisabled = false,
        public bool $isReadOnly = false,
    ) {
        if (! in_array($size, ['sm', 'md', 'lg'], true)) {
            throw new InvalidArgumentException('Invalid Frame number-stepper size: '.$size);
        }
        foreach ([$value, $defaultValue, $minValue, $maxValue, $step] as $number) {
            if ($number !== null && ! is_finite($number)) {
                throw new InvalidArgumentException('Number Stepper requires finite numbers.');
            }
        }
        if ($step <= 0 || ($minValue !== null && $maxValue !== null && $minValue > $maxValue)) {
            throw new InvalidArgumentException('Number Stepper requires ordered bounds and a positive step.');
        }

        $this->initial = max($minValue ?? -INF, min($maxValue ?? INF, $value ?? $defaultValue ?? 0));
        $this->uid = 'jds-number-stepper-'.Str::uuid();
    }

    public function jdsNumberStepper(): self
    {
        return $this;
    }

    private function isInputAttribute(string $name): bool
    {
        return in_array($name, ['id', 'form', 'name', 'disabled', 'readonly', 'tabindex'], true)
            || str_starts_with($name, 'aria-') || str_starts_with($name, 'on');
    }

    public function inputId(): string
    {
        return $this->attributes->get('id', $this->uid);
    }

    private function hasFlag(ComponentAttributeBag $attributes, string $flag): bool
    {
        return ! in_array($attributes->get($flag), [false, null], true);
    }

    private function resolvedLocale(): string
    {
        return $this->locale ?: (app()->getLocale() ?: 'ko');
    }

    public function inputAttributes(): ComponentAttributeBag
    {
        $input = $this->attributes->filter(fn ($value, $name) => $this->isInputAttribute($name))->except(['disabled', 'readonly']);

        return $input->merge([
            'id' => $this->inputId(),
            'class' => 'jds-number-stepper__input',
            'data-slot' => 'number-stepper-input',
            'type' => 'number',
            'tabindex' => '-1',
            'value' => $this->initial,
            'min' => $this->minValue,
            'max' => $this->maxValue,
            'step' => 'any',
            'disabled' => $this->isDisabled || $this->hasFlag($this->attributes, 'disabled'),
            'readonly' => $this->isReadOnly || $this->hasFlag($this->attributes, 'readonly'),
            'aria-labelledby' => $this->label !== null && ! $input->has('aria-label') ? $this->uid.'-label' : null,
            'aria-label' => $this->label === null && ! $input->has('aria-labelledby') ? ($input->get('name') ?? '수량') : null,
        ]);
    }

    public function rootAttributes(): ComponentAttributeBag
    {
        return $this->attributes->filter(fn ($value, $name) => ! $this->isInputAttribute($name))
            ->class(['jds-number-stepper', 'jds-number-stepper--'.$this->size])->merge([
                'data-slot' => 'number-stepper',
                'data-step' => $this->step,
                'data-locale' => $this->resolvedLocale(),
                'data-format-options' => json_encode((object) $this->formatOptions, JSON_THROW_ON_ERROR),
                'data-disabled' => $this->isDisabled || $this->hasFlag($this->attributes, 'disabled') ? 'true' : null,
                'data-controlled' => $this->value !== null ? 'true' : null,
            ]);
    }

    public function part(ComponentAttributeBag $attributes, string $part): ComponentAttributeBag
    {
        return $attributes->class(['jds-number-stepper__'.$part, 'jds-number-stepper__'.$part.'--'.$this->size])
            ->merge(['data-slot' => 'number-stepper-'.$part]);
    }

    public function buttonAttributes(ComponentAttributeBag $attributes, string $direction): ComponentAttributeBag
    {
        $disabled = $this->hasFlag($attributes, 'disabled');
        $bound = $direction === 'increment' ? $this->maxValue : $this->minValue;
        $atBound = $bound !== null && $this->initial === $bound;

        return $this->part($attributes->except(['type', 'disabled']), $direction.'-button')->merge([
            'type' => 'button',
            'aria-label' => $attributes->has('aria-labelledby') ? null : ($direction === 'increment' ? '늘리기' : '줄이기'),
            'aria-controls' => $this->inputId(),
            'data-step-action' => $direction === 'increment' ? '1' : '-1',
            'data-step-disabled' => $disabled ? 'true' : null,
            'disabled' => $disabled || $atBound || $this->isDisabled || $this->isReadOnly
                || $this->hasFlag($this->attributes, 'disabled') || $this->hasFlag($this->attributes, 'readonly'),
        ]);
    }

    public function format(): string
    {
        if (! class_exists(NumberFormatter::class)) {
            return (string) $this->initial;
        }

        $options = $this->formatOptions;
        $style = match ($options['style'] ?? null) {
            'currency' => NumberFormatter::CURRENCY,
            'percent' => NumberFormatter::PERCENT,
            default => NumberFormatter::DECIMAL,
        };
        $format = new NumberFormatter($this->resolvedLocale(), $style);
        if ($style === NumberFormatter::CURRENCY && isset($options['currency'])) {
            $format->setTextAttribute(NumberFormatter::CURRENCY_CODE, $options['currency']);
        }
        foreach (['minimumFractionDigits' => NumberFormatter::MIN_FRACTION_DIGITS, 'maximumFractionDigits' => NumberFormatter::MAX_FRACTION_DIGITS, 'useGrouping' => NumberFormatter::GROUPING_USED] as $key => $attribute) {
            if (isset($options[$key])) {
                $format->setAttribute($attribute, (int) $options[$key]);
            }
        }

        $formatted = $format->format($this->initial);

        return $formatted === false ? (string) $this->initial : $formatted;
    }

    public function render(): View
    {
        return view('jds::components.number-stepper.number-stepper');
    }
}
