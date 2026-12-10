<?php

namespace Jetcar\Jds\Components\CellSlider;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Components\Slider\Slider;

final class CellSlider extends Component
{
    public readonly Slider $slider;

    public readonly string $labelId;

    public function __construct(
        public string $variant = 'default',
        public ?string $label = null,
        float $minValue = 0,
        float $maxValue = 100,
        float $step = 1,
        ?float $defaultValue = null,
        ?float $value = null,
        array $formatOptions = [],
        ?string $locale = null,
        public bool $isDisabled = false,
    ) {
        if (! in_array($variant, ['default', 'secondary'], true)) {
            throw new InvalidArgumentException('Invalid Frame cell-slider variant: '.$variant);
        }

        $this->labelId = 'jds-cell-slider-'.Str::uuid().'-label';
        $this->slider = new Slider(minValue: $minValue, maxValue: $maxValue, step: $step, defaultValue: $defaultValue,
            value: $value, formatOptions: $formatOptions, locale: $locale);
    }

    public function jdsCellSlider(): self
    {
        return $this;
    }

    public function disabled(): bool
    {
        return $this->isDisabled || ! in_array($this->attributes->get('disabled'), [false, null], true);
    }

    private function isInputAttribute(string $name): bool
    {
        return in_array($name, ['id', 'name', 'form', 'autofocus', 'tabindex'], true)
            || str_starts_with($name, 'aria-') || str_starts_with($name, 'on');
    }

    public function rootAttributes(): ComponentAttributeBag
    {
        return $this->attributes->filter(fn ($value, $name) => ! $this->isInputAttribute($name) && $name !== 'disabled')
            ->class(['jds-slider', 'jds-cell-slider', 'jds-cell-slider--'.$this->variant])->merge([
                'data-slot' => 'slider',
                'data-orientation' => 'horizontal',
                'data-disabled' => $this->disabled() ? 'true' : null,
                'data-min' => $this->slider->minValue,
                'data-max' => $this->slider->maxValue,
                'data-step' => $this->slider->step,
                'data-locale' => $this->slider->locale,
                'data-format-options' => json_encode((object) $this->slider->formatOptions, JSON_THROW_ON_ERROR),
                'data-controlled' => $this->slider->value !== null ? 'true' : null,
            ]);
    }

    public function inputAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $attributes = $attributes->merge($this->attributes->filter(fn ($value, $name) => $this->isInputAttribute($name))->all(), escape: false);

        return $attributes->merge([
            'aria-labelledby' => $attributes->has('aria-label') ? null : $this->labelId,
            'aria-label' => $attributes->get('name') ?: '값',
            'aria-valuetext' => $this->slider->format($this->slider->end()),
            'class' => 'jds-slider__input jds-cell-slider__input',
            'type' => 'range',
            'min' => $this->slider->minValue,
            'max' => $this->slider->maxValue,
            'step' => $this->slider->step,
            'value' => $this->slider->end(),
            'disabled' => $this->disabled(),
        ]);
    }

    public function render(): View
    {
        return view('jds::components.cell-slider.cell-slider');
    }
}
