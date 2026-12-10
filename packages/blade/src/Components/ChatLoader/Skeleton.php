<?php

namespace Jetcar\Jds\Components\ChatLoader;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Skeleton extends Component
{
    public function __construct(
        public string $size = 'md',
        public ?string $label = null,
    ) {
        if (! in_array($size, ['sm', 'md', 'lg'], true)) {
            throw new InvalidArgumentException("Invalid JDS chat loader size: {$size}.");
        }
    }

    public function jdsChatLoaderSize(): string
    {
        return $this->size;
    }

    public function render(): View
    {
        return view('jds::components.chat-loader.skeleton');
    }
}
