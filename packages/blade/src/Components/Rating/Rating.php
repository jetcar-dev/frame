<?php

namespace Jetcar\Jds\Components\Rating;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Rating extends Component
{
    private string $generatedId;

    private float $maximum = 0;

    public function __construct(
        public string $size = 'md',
        public float|false|null $value = false,
        public ?float $defaultValue = null,
        public ?string $name = null,
        public ?string $form = null,
        public bool $isReadOnly = false,
        public bool $isDisabled = false,
        public bool $isRequired = false,
    ) {
        if (! in_array($size, ['sm', 'md', 'lg'], true)) {
            throw new InvalidArgumentException("Invalid Frame Rating size: {$size}.");
        }

        $this->generatedId = 'jds-rating-'.Str::uuid();
        $this->name ??= $this->generatedId;
    }

    public function jdsRating(): self
    {
        return $this;
    }

    public function initialValue(): ?float
    {
        return $this->value === false ? $this->defaultValue : $this->value;
    }

    public function register(float $value): void
    {
        if (! is_finite($value)) {
            throw new InvalidArgumentException('Frame Rating Item requires a finite value.');
        }

        $this->maximum = max($this->maximum, $value);
    }

    public function valueLabel(): string
    {
        return '평점 '.($this->initialValue() ?? 0).' / '.$this->maximum;
    }

    public function generatedId(): string
    {
        return $this->generatedId;
    }

    public function render(): View
    {
        return view('jds::components.rating.rating');
    }
}
