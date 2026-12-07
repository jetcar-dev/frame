<?php

namespace Jetcar\Jds\Components\ScrollShadow;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class ScrollShadow extends Component
{
    public function __construct(
        public string $orientation = 'vertical',
        public string $variant = 'fade',
        public float $size = 40,
        public float $offset = 0,
        public bool $hideScrollBar = false,
        public bool $isEnabled = true,
        public string $visibility = 'auto',
    ) {
        if (! in_array($orientation, ['vertical', 'horizontal'], true)) {
            throw new InvalidArgumentException("Invalid ScrollShadow orientation: {$orientation}.");
        }

        if ($variant !== 'fade') {
            throw new InvalidArgumentException("Invalid ScrollShadow variant: {$variant}.");
        }

        if (! in_array($visibility, ['auto', 'both', 'top', 'bottom', 'left', 'right', 'none'], true)) {
            throw new InvalidArgumentException("Invalid ScrollShadow visibility: {$visibility}.");
        }

        if (! is_finite($size) || ! is_finite($offset)) {
            throw new InvalidArgumentException('ScrollShadow size and offset must be finite numbers.');
        }
    }

    public function shadowAttributes(): array
    {
        return [
            'data-slot' => 'scroll-shadow',
            'data-orientation' => $this->orientation,
            'data-scroll-shadow-mode' => $this->isEnabled && $this->visibility === 'auto' ? 'auto' : 'manual',
            'data-scroll-shadow-size' => $this->size,
            'data-scroll-shadow-offset' => $this->offset,
            'data-scroll-shadow-enabled' => $this->isEnabled ? 'true' : 'false',
            'data-scroll-shadow-visibility' => $this->visibility,
            'data-top-scroll' => $this->visibility === 'top' ? 'true' : null,
            'data-bottom-scroll' => $this->visibility === 'bottom' ? 'true' : null,
            'data-left-scroll' => $this->visibility === 'left' ? 'true' : null,
            'data-right-scroll' => $this->visibility === 'right' ? 'true' : null,
            'data-top-bottom-scroll' => $this->visibility === 'both' && $this->orientation === 'vertical' ? 'true' : null,
            'data-left-right-scroll' => $this->visibility === 'both' && $this->orientation === 'horizontal' ? 'true' : null,
        ];
    }

    public function render(): View
    {
        return view('jds::components.scroll-shadow.scroll-shadow');
    }
}
