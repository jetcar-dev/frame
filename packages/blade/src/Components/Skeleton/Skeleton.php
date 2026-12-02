<?php

namespace Jetcar\Jds\Components\Skeleton;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Skeleton extends Component
{
    public function __construct(public ?string $animationType = null)
    {
        if ($animationType !== null && ! in_array($animationType, ['shimmer', 'pulse', 'none'], true)) {
            throw new InvalidArgumentException("Invalid JED skeleton animation type: {$animationType}.");
        }
    }

    public function render(): View
    {
        return view('jds::components.skeleton.skeleton');
    }
}
