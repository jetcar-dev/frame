<?php

namespace Jetcar\Jds\Components\DropZone;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use InvalidArgumentException;
use LogicException;

final class DropZone extends Component
{
    public string $uid;
    public bool $hasInput = false;
    public bool $hasFileList = false;

    public function __construct(
        public ?string $name = null,
        public ?string $accept = null,
        public bool $multiple = false,
        public bool $disabled = false,
        public bool $isDisabled = false,
        public bool $required = false,
        public ?int $maxSize = null,
        public bool $showFiles = true,
        public string $label = 'Drag files here or click to browse',
        public ?string $description = null,
        public string $buttonLabel = 'Select files',
    ) {
        if ($maxSize !== null && $maxSize <= 0) {
            throw new InvalidArgumentException('Frame Drop Zone max-size must be a positive number of bytes.');
        }
        $this->disabled = $disabled || $isDisabled;
        $this->uid = 'jds-drop-zone-'.Str::uuid();
    }

    public function jdsDropZone(): self
    {
        return $this;
    }

    public function registerInput(): void
    {
        if ($this->hasInput) {
            throw new LogicException('Frame Drop Zone accepts one file input per root.');
        }
        $this->hasInput = true;
    }

    public function render(): View
    {
        return view('jds::components.drop-zone.drop-zone');
    }
}
