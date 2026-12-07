<?php

namespace Jetcar\Jds\Components\Table;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class TableRow extends Component
{
    private int $columnIndex = 0;

    public function __construct(
        public ?string $rowKey = null,
        public ?string $parentKey = null,
        public int $level = 1,
        public bool $hasChildren = false,
        public bool $isDisabled = false,
    ) {}

    public function jdsTableRow(): self
    {
        return $this;
    }

    public function nextColumn(int $span): int
    {
        $index = $this->columnIndex;
        $this->columnIndex += max(1, $span);

        return $index;
    }

    public function render(): View
    {
        return view('jds::components.table.row');
    }
}
