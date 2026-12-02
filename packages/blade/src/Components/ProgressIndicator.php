<?php

namespace Jetcar\Jds\Components;

use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;

abstract class ProgressIndicator extends Component
{
    protected const COMPONENT = '';

    protected const ROLE = 'progressbar';

    private ?string $labelId = null;

    private float $currentValue;

    private float $percentage;

    public function __construct(
        public string $size = 'md',
        public string $color = 'accent',
        float $value = 0,
        public float $minValue = 0,
        public float $maxValue = 100,
        public bool $isIndeterminate = false,
        public ?string $valueLabel = null,
    ) {
        if (! in_array($size, ['sm', 'md', 'lg'], true)) {
            throw new InvalidArgumentException('Invalid JED '.static::COMPONENT." size: {$size}.");
        }

        if (! in_array($color, ['default', 'accent', 'success', 'warning', 'danger'], true)) {
            throw new InvalidArgumentException('Invalid JED '.static::COMPONENT." color: {$color}.");
        }

        $range = $maxValue - $minValue;
        if (! is_finite($value) || ! is_finite($range) || $range < 0) {
            throw new InvalidArgumentException('The JED '.static::COMPONENT.' requires a finite value and an ordered, finite range.');
        }

        $this->currentValue = max($minValue, min($maxValue, $value));
        $this->percentage = $range === 0.0 ? 0 : (($this->currentValue - $minValue) / $range) * 100;
    }

    public function jdsProgressIndicator(): self
    {
        return $this;
    }

    public function labelAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        $id = $attributes->get('id') ?: 'jds-'.static::COMPONENT.'-'.Str::uuid().'-label';
        $this->labelId ??= $id;

        return $attributes->merge(['id' => $id], escape: false);
    }

    public function valueText(): ?string
    {
        return $this->isIndeterminate ? null : ($this->valueLabel ?? round($this->percentage).'%');
    }

    public function progressAttributes(ComponentAttributeBag $attributes, array $defaults = []): ComponentAttributeBag
    {
        $block = 'jds-'.static::COMPONENT;
        $attributes = new ComponentAttributeBag(FieldAttributes::normalizeAriaStates($attributes->all()));
        $accessibleValue = $attributes->get('aria-valuetext') ?? e($this->valueText());

        return $attributes
            ->except(['aria-valuemin', 'aria-valuemax', 'aria-valuenow', 'aria-valuetext'])
            ->class([$block, "{$block}--{$this->size}", "{$block}--{$this->color}"])
            ->merge([
                'role' => static::ROLE,
                'data-slot' => static::COMPONENT,
                'aria-labelledby' => $attributes->get('aria-label') ? null : $this->labelId,
                'aria-valuemin' => $this->minValue,
                'aria-valuemax' => $this->maxValue,
                'aria-valuenow' => $this->isIndeterminate ? null : $this->currentValue,
                'aria-valuetext' => $this->isIndeterminate ? null : $accessibleValue,
            ] + $defaults, escape: false);
    }

    protected function percentage(): float
    {
        return $this->percentage;
    }
}
