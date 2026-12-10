@props([
    'columns', 'rows', 'rowKey' => 'id', 'variant' => 'primary', 'rootClass' => '',
    'selectionMode' => 'none', 'selectedKeys' => [], 'showSelectionCheckboxes' => false,
    'sortColumn' => null, 'sortDirection' => 'ascending', 'sortMode' => 'auto',
    'allowsColumnResize' => false, 'stickyHeader' => false, 'scrollClass' => '',
    'treeColumn' => null, 'treeIndent' => 20, 'expandedKeys' => [], 'childrenKey' => 'children',
    'allowsReordering' => false, 'verticalAlign' => 'middle', 'showColumnDividers' => false,
])
@php
    if (! in_array($verticalAlign, ['top', 'middle', 'bottom'], true)) {
        throw new \InvalidArgumentException("Invalid Frame Data Grid vertical alignment: {$verticalAlign}.");
    }
    $definitions = [];
    foreach ($columns as $column) {
        $key = (string) ($column['id'] ?? '');
        if ($key === '' || isset($definitions[$key])) {
            throw new \InvalidArgumentException('Frame Data Grid column IDs must be non-empty and unique.');
        }
        $pinned = $column['pinned'] ?? null;
        if ($pinned !== null && ! in_array($pinned, ['start', 'end'], true)) {
            throw new \InvalidArgumentException("Invalid Frame Data Grid pin edge: {$pinned}.");
        }
        if ($pinned !== null && ! (is_numeric($column['width'] ?? null) || is_numeric($column['minWidth'] ?? null))) {
            throw new \InvalidArgumentException("Pinned Frame Data Grid column {$key} requires a numeric width or minWidth.");
        }
        if (isset($column['align']) && ! in_array($column['align'], ['start', 'center', 'end'], true)) {
            throw new \InvalidArgumentException("Invalid Frame Data Grid column alignment: {$column['align']}.");
        }
        $definitions[$key] = $column;
    }
    if ($definitions === []) {
        throw new \InvalidArgumentException('Frame Data Grid requires at least one column.');
    }
    $definitions = array_values($definitions);
    $rowKeys = [];
    $flat = [];
    $tree = false;
    $flatten = function ($items, $parent = null, $level = 1) use (&$flatten, &$flat, &$rowKeys, &$tree, $rowKey, $childrenKey) {
        foreach ($items as $item) {
            $id = (string) ($rowKey instanceof \Closure ? $rowKey($item) : data_get($item, $rowKey));
            if ($id === '' || isset($rowKeys[$id])) {
                throw new \InvalidArgumentException('Frame Data Grid row keys must be non-empty and unique.');
            }
            $rowKeys[$id] = true;
            $children = data_get($item, $childrenKey, []);
            $hasChildren = is_countable($children) && count($children) > 0;
            $tree = $tree || $hasChildren;
            $flat[] = [$item, $id, $parent, $level, $hasChildren];
            if ($hasChildren) {
                $flatten($children, $id, $level + 1);
            }
        }
    };
    $flatten($rows);
    if ($tree && $treeColumn === null) {
        $treeColumn = collect($definitions)->first(fn ($column) => $column['isRowHeader'] ?? false)['id'] ?? $definitions[0]['id'];
    }
    $treeColumn = $treeColumn === null ? null : (string) $treeColumn;
    $treeIndent = is_numeric($treeIndent) ? max(0, (float) $treeIndent) : 20;
    $checkboxes = $showSelectionCheckboxes && $selectionMode !== 'none';
    $draggable = $allowsReordering && $treeColumn === null;
    $hasStart = collect($definitions)->contains(fn ($column) => ($column['pinned'] ?? null) === 'start');
    $leadingPin = $hasStart ? 'start' : null;
    $columnCount = count($definitions) + (int) $checkboxes + (int) $draggable;
    $rowTitleColumn = collect($definitions)->first(fn ($column) => $column['isRowHeader'] ?? false) ?? $definitions[0];
@endphp
<x-jds::table :variant="$variant" :show-column-dividers="$showColumnDividers" :class="'jds-data-grid '.$rootClass" data-data-grid
    :data-sticky-header="$stickyHeader ? 'true' : null" :data-vertical-align="$verticalAlign">
    <x-jds::table.scroll-container :class="'jds-data-grid__scroll-container '.$scrollClass">
        <x-jds::table.content :attributes="$attributes->class('jds-data-grid__content')->merge([
            'aria-label' => $attributes->has('aria-labelledby') ? null : '데이터 그리드',
        ])" :selection-mode="$selectionMode" :selected-keys="$selectedKeys" :sort-column="$sortColumn"
            :sort-direction="$sortDirection" :sort-mode="$sortMode" :tree-column="$treeColumn" :expanded-keys="$expandedKeys">
            <x-jds::table.header>
                @if ($checkboxes)
                    <x-jds::table.column class="jds-data-grid__control jds-data-grid__selection" :width="40" :data-pinned="$leadingPin">
                        @if ($selectionMode === 'multiple')
                            <x-jds::checkbox variant="primary" slot="selection" aria-label="모든 행 선택" />
                        @else
                            <span class="jds-data-grid__status">행 선택</span>
                        @endif
                    </x-jds::table.column>
                @endif
                @if ($draggable)
                    <x-jds::table.column class="jds-data-grid__control jds-data-grid__reorder" :width="32" :data-pinned="$leadingPin"><span class="jds-data-grid__status">순서 변경</span></x-jds::table.column>
                @endif
                @foreach ($definitions as $column)
                    @php
                        $key = (string) $column['id'];
                        $header = $column['header'] ?? $key;
                        $sortable = $column['allowsSorting'] ?? false;
                        $pinned = $column['pinned'] ?? null;
                        $width = $column['defaultWidth'] ?? $column['width'] ?? ($pinned ? $column['minWidth'] : null);
                    @endphp
                    <x-jds::table.column :column-key="$key" :is-row-header="$column['isRowHeader'] ?? false" :class="$column['headerClass'] ?? ''"
                        :allows-sorting="$sortable" :width="$width" :min-width="$column['minWidth'] ?? null" :max-width="$column['maxWidth'] ?? null"
                        :data-pinned="$pinned" :data-align="$column['align'] ?? null">
                        @if ($sortable)
                            <x-jds::table.sortable-column-header>{{ $header }}</x-jds::table.sortable-column-header>
                        @else
                            {{ $header }}
                        @endif
                        @if ($allowsColumnResize && ($column['allowsResizing'] ?? false))
                            <x-jds::table.column-resizer :aria-label="strip_tags((string) $header).' 열 너비 조절'" />
                        @endif
                    </x-jds::table.column>
                @endforeach
            </x-jds::table.header>
            <x-jds::table.body :columns="$columnCount">
                <x-slot:empty>
                    @isset($empty)
                        {{ $empty }}
                    @else
                        <div class="jds-data-grid__empty-state">표시할 행이 없습니다.</div>
                    @endisset
                </x-slot:empty>
                @foreach ($flat as [$item, $key, $parent, $level, $hasChildren])
                    @php
                        $rowTitle = data_get($item, $rowTitleColumn['accessorKey'] ?? $rowTitleColumn['id']);
                        $rowTitle = is_scalar($rowTitle) ? (string) $rowTitle : $key;
                        $disabled = (bool) data_get($item, 'disabled', false);
                    @endphp
                    <x-jds::table.row :row-key="$key" :parent-key="$parent" :level="$level" :has-children="$hasChildren" :is-disabled="$disabled">
                        @if ($checkboxes)
                            <x-jds::table.cell class="jds-data-grid__control jds-data-grid__selection" :data-pinned="$leadingPin">
                                <x-jds::checkbox variant="secondary" slot="selection" :aria-label="$rowTitle.' 선택'" :disabled="$disabled" />
                            </x-jds::table.cell>
                        @endif
                        @if ($draggable)
                            <x-jds::table.cell class="jds-data-grid__control jds-data-grid__reorder" :data-pinned="$leadingPin">
                                <button type="button" class="jds-data-grid__drag-handle" data-data-grid-drag-handle aria-pressed="false" aria-label="{{ $rowTitle }} 행 이동" @disabled($disabled || $sortColumn !== null)>
                                    <svg aria-hidden="true" viewBox="0 0 16 16" fill="currentColor" width="16" height="16">
                                        <circle cx="5.5" cy="3" r="1.5"/><circle cx="10.5" cy="3" r="1.5"/>
                                        <circle cx="5.5" cy="8" r="1.5"/><circle cx="10.5" cy="8" r="1.5"/>
                                        <circle cx="5.5" cy="13" r="1.5"/><circle cx="10.5" cy="13" r="1.5"/>
                                    </svg>
                                </button>
                            </x-jds::table.cell>
                        @endif
                        @foreach ($definitions as $column)
                            @php
                                $columnKey = (string) $column['id'];
                                $value = data_get($item, $column['accessorKey'] ?? $columnKey);
                                $contents = isset($column['cell']) ? ($column['cell'])($item, $column) : $value;
                                $sortValue = isset($column['sortValue']) ? ($column['sortValue'])($item, $column) : $value;
                                $isTree = $treeColumn === $columnKey;
                            @endphp
                            <x-jds::table.cell :is-tree-column="$isTree" :is-row-header="$column['isRowHeader'] ?? false" :class="$column['cellClass'] ?? ''"
                                :sort-value="is_scalar($sortValue) ? (string) $sortValue : null" :data-pinned="$column['pinned'] ?? null"
                                :data-align="$column['align'] ?? null" :style="$isTree ? '--jds-data-grid-tree-indent: '.(($level - 1) * $treeIndent).'px' : ''">
                                @if ($isTree)
                                    <span class="jds-data-grid__tree-cell">
                                        @if ($hasChildren)
                                            <x-jds::button variant="ghost" size="sm" is-icon-only class="jds-data-grid__expand" slot="chevron" :aria-label="$rowTitle.' 하위 행'">
                                                <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 4 4 4-4 4"/></svg>
                                            </x-jds::button>
                                        @else
                                            <span class="jds-data-grid__expand-spacer" aria-hidden="true"></span>
                                        @endif
                                        <span>{{ $contents }}</span>
                                    </span>
                                @else
                                    {{ $contents }}
                                @endif
                            </x-jds::table.cell>
                        @endforeach
                    </x-jds::table.row>
                @endforeach
                @isset($loading)
                    <x-jds::table.load-more :columns="$columnCount">{{ $loading }}</x-jds::table.load-more>
                @endisset
            </x-jds::table.body>
        </x-jds::table.content>
    </x-jds::table.scroll-container>
    @isset($footer)
        <x-jds::table.footer :attributes="$footer->attributes->class('jds-data-grid__footer')">{{ $footer }}</x-jds::table.footer>
    @endisset
    @if ($draggable)
        <span class="jds-data-grid__status" role="status" data-data-grid-status></span>
    @endif
</x-jds::table>
