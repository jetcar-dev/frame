<?php

namespace Jetcar\Jds\Components\Accordion;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Accordion extends Component
{
    public function __construct(
        public string $variant = 'default',
        public bool $allowsMultipleExpanded = false,
        public bool $hideSeparator = false,
        public bool $isDisabled = false,
        public array $defaultExpandedKeys = [],
        public ?array $expandedKeys = null,
    ) {
        if (! in_array($variant, ['default', 'surface'], true)) {
            throw new InvalidArgumentException("Invalid Frame accordion variant: {$variant}.");
        }
    }

    public function jdsAccordion(): self
    {
        return $this;
    }

    public function isOpen(string $key, bool $default): bool
    {
        $keys = $this->expandedKeys ?? $this->defaultExpandedKeys;

        return ($default && $this->expandedKeys === null) || in_array($key, array_map('strval', $keys), true);
    }

    public function render(): View
    {
        return view('jds::components.accordion.accordion');
    }
}
