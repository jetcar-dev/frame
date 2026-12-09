<?php

namespace Jetcar\Jds\Components\ListView;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use InvalidArgumentException;

final class ListView extends Component
{
    private array $items = [];

    private array $initialKeys;

    private bool $hasSelection = false;

    public function __construct(
        public string $variant = 'primary',
        public string $selectionMode = 'none',
        public string $selectionBehavior = 'toggle',
        public ?array $selectedKeys = null,
        public array $defaultSelectedKeys = [],
        public array $disabledKeys = [],
        public ?string $name = null,
    ) {
        if (! in_array($variant, ['primary', 'secondary'], true)
            || ! in_array($selectionMode, ['none', 'single', 'multiple'], true)
            || ! in_array($selectionBehavior, ['toggle', 'replace'], true)) {
            throw new InvalidArgumentException('Invalid Frame List View variant or selection setting.');
        }

        $this->initialKeys = array_map('strval', $selectedKeys ?? $defaultSelectedKeys);
        $this->disabledKeys = array_map('strval', $disabledKeys);
    }

    public function jdsListView(): self
    {
        return $this;
    }

    public function register(string $key, bool $disabled): array
    {
        if ($key === '' || isset($this->items[$key])) {
            throw new InvalidArgumentException('Frame List View items require unique non-empty keys.');
        }

        $this->items[$key] = true;
        $disabled = $disabled || in_array($key, $this->disabledKeys, true);
        $selected = ! $disabled && $this->selectionMode !== 'none'
            && ($this->selectionMode !== 'single' || ! $this->hasSelection)
            && in_array($key, $this->initialKeys, true);
        $this->hasSelection = $this->hasSelection || $selected;

        return [$disabled, $selected];
    }

    public function render(): View
    {
        return view('jds::components.list-view.list-view');
    }
}
