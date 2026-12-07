<?php

namespace Jetcar\Jds\Components\Table;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use InvalidArgumentException;

final class TableContent extends Component
{
    private array $visibleRows = [];
    private array $columns = [];

    public function __construct(
        public string $selectionMode = 'none',
        public array $selectedKeys = [],
        public array $expandedKeys = [],
        public ?string $treeColumn = null,
        public ?string $sortColumn = null,
        public string $sortDirection = 'ascending',
        public string $sortMode = 'auto',
    ) {
        if (! in_array($selectionMode, ['none', 'single', 'multiple'], true)
            || ! in_array($sortDirection, ['ascending', 'descending'], true)
            || ! in_array($sortMode, ['auto', 'manual'], true)) {
            throw new InvalidArgumentException('Invalid Frame Table selection or sorting mode.');
        }

        $this->selectedKeys = self::keys($selectedKeys);
        $this->expandedKeys = self::keys($expandedKeys);
        if ($selectionMode === 'single') {
            $this->selectedKeys = array_slice($this->selectedKeys, 0, 1);
        }
    }

    public function jdsTable(): self
    {
        return $this;
    }

    public function registerColumn(?string $key, bool $rowHeader, int $span): void
    {
        for ($index = 0; $index < max(1, $span); $index++) {
            $this->columns[] = ['key' => $key, 'rowHeader' => $rowHeader];
        }
    }

    public function columnAt(?int $index): array
    {
        return $this->columns[$index] ?? ['key' => null, 'rowHeader' => false];
    }

    public function contentAttributes(): ComponentAttributeBag
    {
        return $this->attributes->class('jds-table__content')->merge([
            'role' => $this->treeColumn === null ? 'grid' : 'treegrid',
            'tabindex' => 0,
            'data-slot' => 'table-content',
            'data-selection-mode' => $this->selectionMode,
            'aria-multiselectable' => $this->selectionMode === 'multiple' ? 'true' : null,
            'data-selected-keys' => json_encode($this->selectedKeys, JSON_THROW_ON_ERROR),
            'data-expanded-keys' => json_encode($this->expandedKeys, JSON_THROW_ON_ERROR),
            'data-tree-column' => $this->treeColumn,
            'data-sort-column' => $this->sortColumn,
            'data-sort-direction' => $this->sortDirection,
            'data-sort-mode' => $this->sortMode,
        ]);
    }

    public function rowAttributes(?string $key, ?string $parentKey, int $level, bool $hasChildren, bool $disabled): array
    {
        $visible = $parentKey === null || (($this->visibleRows[$parentKey] ?? false)
            && in_array($parentKey, $this->expandedKeys, true));
        if ($key !== null) {
            $this->visibleRows[$key] = $visible;
        }

        $selected = ! $disabled && $this->selectionMode !== 'none' && in_array($key, $this->selectedKeys, true);
        return [
            'aria-disabled' => $disabled ? 'true' : null,
            'data-disabled' => $disabled ? 'true' : null,
            'aria-selected' => $this->selectionMode !== 'none' ? ($selected ? 'true' : 'false') : null,
            'data-selected' => $selected ? 'true' : null,
            'aria-level' => $this->treeColumn !== null ? max(1, $level) : null,
            'aria-expanded' => $hasChildren ? (in_array($key, $this->expandedKeys, true) ? 'true' : 'false') : null,
            'data-table-collapsed' => $visible ? null : 'true',
        ];
    }

    public function render(): View
    {
        return view('jds::components.table.content');
    }

    private static function keys(array $keys): array
    {
        return array_values(array_unique(array_map(strval(...), $keys)));
    }
}
