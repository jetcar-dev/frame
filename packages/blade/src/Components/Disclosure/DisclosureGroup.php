<?php

namespace Jetcar\Jds\Components\Disclosure;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class DisclosureGroup extends Component
{
    public function __construct(
        public bool $allowsMultipleExpanded = false,
        public bool $isDisabled = false,
        public array $defaultExpandedKeys = [],
        public ?array $expandedKeys = null,
    ) {}

    public function jdsDisclosureGroup(): self
    {
        return $this;
    }

    public function isOpen(string $key): bool
    {
        return in_array($key, array_map('strval', $this->expandedKeys ?? $this->defaultExpandedKeys), true);
    }

    public function render(): View
    {
        return view('jds::components.disclosure.group');
    }
}
