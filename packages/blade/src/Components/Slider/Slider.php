<?php

namespace Jetcar\Jds\Components\Slider;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use NumberFormatter;

final class Slider extends Component
{
    public readonly array $values;

    private ?string $labelId = null;

    public function __construct(
        public float $minValue = 0,
        public float $maxValue = 100,
        public float $step = 1,
        public string $orientation = 'horizontal',
        public bool $isDisabled = false,
        public ?string $name = null,
        public int|float|array|null $defaultValue = null,
        public int|float|array|null $value = null,
        public array $formatOptions = [],
        public ?string $locale = null,
    ) {
        if (! in_array($orientation, ['horizontal', 'vertical'], true)
            || $maxValue < $minValue || ! is_finite($step) || $step <= 0
            || ! is_finite(($maxValue - $minValue) / $step)) {
            throw new InvalidArgumentException('JED Slider requires a valid orientation, finite ordered bounds and a positive step.');
        }

        $values = (array) ($value ?? $defaultValue ?? $minValue);
        if ($values === []) {
            throw new InvalidArgumentException('JED Slider requires at least one value.');
        }
        $values = array_map(function ($number): float {
            if (! is_numeric($number) || ! is_finite((float) $number)) {
                throw new InvalidArgumentException('JED Slider values must be finite numbers.');
            }

            $number = max($this->minValue, min($this->maxValue, (float) $number));
            $nearest = round(($number - $this->minValue) / $this->step);

            return min($this->maxValue, $this->stepValue(min($nearest, $this->stepCount() - 1)));
        }, array_values($values));
        sort($values, SORT_NUMERIC);
        $this->values = $values;
    }

    public function jdsSlider(): self
    {
        return $this;
    }

    public function labelAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $this->labelId = $attributes->get('id') ?: 'jds-slider-'.Str::uuid().'-label';

        return $attributes->merge(['id' => $this->labelId]);
    }

    public function labelId(): ?string
    {
        return $this->labelId;
    }

    public function part(ComponentAttributeBag $attributes, string $part, array $state = []): ComponentAttributeBag
    {
        return $attributes->class('jds-slider__'.$part)->merge([
            'data-slot' => 'slider-'.$part,
            'data-disabled' => $this->isDisabled ? 'true' : null,
        ] + $state);
    }

    public function percent(float $value): float
    {
        return $this->maxValue === $this->minValue ? 0 : ($value - $this->minValue) / ($this->maxValue - $this->minValue) * 100;
    }

    public function start(): float
    {
        return count($this->values) > 1 ? $this->values[0] : $this->minValue;
    }

    public function end(): float
    {
        return $this->values[array_key_last($this->values)];
    }

    public function isFilled(float $value): bool
    {
        return $value >= $this->start() && $value <= $this->end();
    }

    private function stepCount(): float
    {
        $steps = ($this->maxValue - $this->minValue) / $this->step;

        return floor($steps + PHP_FLOAT_EPSILON * max(1, $steps) * 4) + 1;
    }

    private function stepValue(float $index): float
    {
        $number = $this->minValue + $index * $this->step;

        return (float) sprintf('%.15g', $number);
    }

    public function steps(): array
    {
        $count = $this->stepCount();

        return $count > 1000 ? [] : array_map($this->stepValue(...), range(0, (int) $count - 1));
    }

    public function format(float $value): string
    {
        if (! class_exists(NumberFormatter::class)) {
            return (string) $value;
        }

        $options = $this->formatOptions;
        $style = match ($options['style'] ?? null) {
            'percent' => NumberFormatter::PERCENT,
            'currency' => NumberFormatter::CURRENCY,
            default => NumberFormatter::DECIMAL,
        };
        $formatter = new NumberFormatter($this->locale ?: (app()->getLocale() ?: 'ko'), $style);
        if ($style === NumberFormatter::CURRENCY && isset($options['currency'])) {
            $formatter->setTextAttribute(NumberFormatter::CURRENCY_CODE, $options['currency']);
        }
        foreach (['minimumFractionDigits' => NumberFormatter::MIN_FRACTION_DIGITS, 'maximumFractionDigits' => NumberFormatter::MAX_FRACTION_DIGITS, 'useGrouping' => NumberFormatter::GROUPING_USED] as $key => $attribute) {
            if (isset($options[$key])) {
                $formatter->setAttribute($attribute, (int) $options[$key]);
            }
        }

        return $formatter->format($value) ?: (string) $value;
    }

    public function render(): View
    {
        return view('jds::components.slider.slider');
    }
}
