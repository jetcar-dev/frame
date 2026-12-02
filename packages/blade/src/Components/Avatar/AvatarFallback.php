<?php

namespace Jetcar\Jds\Components\Avatar;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class AvatarFallback extends Component
{
    public function __construct(
        public ?string $color = null,
        public ?int $delayMs = null,
    ) {
        if ($color !== null && ! in_array($color, Avatar::COLORS, true)) {
            throw new InvalidArgumentException("Invalid JED avatar fallback color: {$color}.");
        }

        if ($delayMs < 0) {
            throw new InvalidArgumentException('The JED avatar fallback delay must be zero or greater.');
        }
    }

    public function render(): View
    {
        return view('jds::components.avatar.fallback');
    }
}
