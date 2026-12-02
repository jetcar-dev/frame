<?php

namespace Jetcar\Jds\Components\Toolbar;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Toolbar extends Component
{
    public function __construct(
        public string $orientation = 'horizontal',
        public bool $isAttached = false,
    ) {
        if (! in_array($orientation, ['horizontal', 'vertical'], true)) {
            throw new InvalidArgumentException("Invalid Frame toolbar orientation: {$orientation}.");
        }
    }

    public function jdsToolbar(): self
    {
        return $this;
    }

    public function render(): View
    {
        return view('jds::components.toolbar.toolbar');
    }
}
