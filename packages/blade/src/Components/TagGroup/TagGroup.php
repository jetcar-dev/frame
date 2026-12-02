<?php

namespace Jetcar\Jds\Components\TagGroup;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;

final class TagGroup extends Component
{
    public function __construct(
        public string $size = 'md',
        public string $variant = 'default',
        public string $selectionMode = 'none',
        public array $defaultSelectedKeys = [],
        public ?array $selectedKeys = null,
        public array $disabledKeys = [],
        public bool $isDisabled = false,
        public bool $isInvalid = false,
        public bool $allowsRemoving = false,
        public bool $disallowEmptySelection = false,
    ) {
        foreach ([
            'size' => ['sm', 'md', 'lg'],
            'variant' => ['default', 'surface'],
            'selectionMode' => ['none', 'single', 'multiple'],
        ] as $name => $values) {
            if (! in_array($this->{$name}, $values, true)) {
                throw new InvalidArgumentException("Invalid Frame tag group {$name}.");
            }
        }
    }

    public function jdsTagGroup(): self
    {
        return $this;
    }

    public function initialKeys(): array
    {
        $keys = array_values(array_unique(array_map('strval', $this->selectedKeys ?? $this->defaultSelectedKeys)));

        return match ($this->selectionMode) {
            'single' => array_slice($keys, 0, 1),
            'multiple' => $keys,
            default => [],
        };
    }

    public function disables(?string $key): bool
    {
        return $this->isDisabled || in_array($key, array_map('strval', $this->disabledKeys), true);
    }

    public function accessibleAttributes(): ComponentAttributeBag
    {
        return $this->attributes->only(['aria-label', 'aria-labelledby', 'aria-describedby', 'aria-invalid', 'aria-errormessage']);
    }

    public function render(): View
    {
        return view('jds::components.tag-group.tag-group');
    }
}
