<?php

namespace Jetcar\Jds\Components\Segment;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class Segment extends Component
{
    private array $keys = [];

    public function __construct(
        public string $variant = 'default',
        public string $size = 'md',
        public string|int|false|null $selectedKey = false,
        public string|int|null $defaultSelectedKey = null,
        public bool $isDisabled = false,
    ) {
        if (! in_array($variant, ['default', 'ghost'], true) || ! in_array($size, ['sm', 'md', 'lg'], true)) {
            throw new InvalidArgumentException('Invalid Frame Segment variant or size.');
        }
    }

    public function jdsSegment(): self
    {
        return $this;
    }

    public function isControlled(): bool
    {
        return $this->selectedKey !== false;
    }

    public function initialKey(): ?string
    {
        $key = $this->isControlled() ? $this->selectedKey : $this->defaultSelectedKey;

        return $key === null ? null : (string) $key;
    }

    public function register(string $key): bool
    {
        if ($key === '' || isset($this->keys[$key])) {
            throw new InvalidArgumentException('Frame Segment items require unique non-empty keys.');
        }

        $this->keys[$key] = true;

        return $this->initialKey() === $key;
    }

    public function render(): View
    {
        return view('jds::components.segment.segment');
    }
}
