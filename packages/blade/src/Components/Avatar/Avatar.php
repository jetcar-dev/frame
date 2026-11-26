<?php

namespace Jetcar\Jds\Components\Avatar;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Avatar extends Component
{
    public const COLORS = ['default', 'accent', 'success', 'warning', 'danger'];

    public readonly string $avatarColor;

    public function __construct(
        string $color = 'default',
        public string $size = 'md',
        public string $variant = 'default',
    ) {
        foreach ([
            'color' => [$color, self::COLORS],
            'size' => [$size, ['sm', 'md', 'lg']],
            'variant' => [$variant, ['default', 'soft']],
        ] as $property => [$value, $choices]) {
            if (! in_array($value, $choices, true)) {
                throw new InvalidArgumentException("Invalid JDS avatar {$property}: {$value}.");
            }
        }

        $this->avatarColor = $color;
    }

    public function render(): View
    {
        return view('jds::components.avatar.avatar');
    }
}
