<?php

namespace Jetcar\Jds\Components\Spinner;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;
use Jetcar\Jds\Support\FieldAttributes;

final class Spinner extends Component
{
    private const SIZES = ['sm', 'md', 'lg', 'xl'];

    private const COLORS = ['current', 'accent', 'success', 'warning', 'danger'];

    public readonly string $gradientId;

    public function __construct(
        public string $size = 'md',
        public string $color = 'accent',
    ) {
        if (! in_array($this->size, self::SIZES, true)) {
            throw new InvalidArgumentException("Invalid JDS spinner size: {$this->size}.");
        }
        if (! in_array($this->color, self::COLORS, true)) {
            throw new InvalidArgumentException("Invalid JDS spinner color: {$this->color}.");
        }

        $this->gradientId = 'jds-spinner-'.Str::uuid();
    }

    public function spinnerAttributes(ComponentAttributeBag $attributes): ComponentAttributeBag
    {
        return (new ComponentAttributeBag(FieldAttributes::normalizeAriaStates($attributes->all())))
            ->class(['jds-spinner', 'jds-spinner--'.$this->size, 'jds-spinner--'.$this->color])
            ->merge(['data-slot' => 'spinner', 'role' => 'status', 'aria-label' => 'Loading']);
    }

    public function render(): View
    {
        return view('jds::components.spinner.spinner');
    }
}
