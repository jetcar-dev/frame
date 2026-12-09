@php
    $files = [
        ['1', 'Documents', 'Directory', '10/20/2025', null, 1, true],
        ['2', 'Project', 'Directory', '8/2/2025', '1', 2, true],
        ['3', 'Weekly Report', 'File', '7/10/2025', '2', 3, false],
        ['4', 'Budget', 'File', '8/20/2025', '2', 3, false],
        ['5', 'Photos', 'Directory', '2/3/2026', null, 1, true],
        ['6', 'Image 1', 'File', '1/23/2026', '5', 2, false],
        ['7', 'Image 2', 'File', '2/3/2026', '5', 2, false],
    ];
@endphp

<style>
    .file-table [slot="chevron"] svg {
        color: var(--jds-muted);
        transition: transform 150ms var(--jds-ease-out);
    }

    .file-table:dir(rtl) [slot="chevron"] svg {
        transform: rotate(180deg);
    }

    .file-table [aria-expanded="true"] [slot="chevron"] svg {
        transform: rotate(90deg);
    }

    @media (prefers-reduced-motion: reduce) {
        .file-table [slot="chevron"] svg {
            transition: none;
        }
    }

    .file-table[data-reduce-motion="true"] [slot="chevron"] svg,
    [data-reduce-motion="true"] .file-table [slot="chevron"] svg {
        transition: none;
    }
</style>

<x-jds::table class="file-table" style="width: 100%;">
    <x-jds::table.scroll-container>
        <x-jds::table.content aria-label="Files" tree-column="name" :expanded-keys="['1']" style="min-width: 520px;">
            <x-jds::table.header>
                <x-jds::table.column column-key="name" is-row-header>Name</x-jds::table.column>
                <x-jds::table.column column-key="type">Type</x-jds::table.column>
                <x-jds::table.column column-key="date">Date Modified</x-jds::table.column>
            </x-jds::table.header>
            <x-jds::table.body>
                @foreach ($files as [$id, $name, $type, $date, $parent, $level, $hasChildren])
                    <x-jds::table.row :id="'file-row-'.$id" :row-key="$id" :parent-key="$parent" :level="$level" :has-children="$hasChildren">
                        <x-jds::table.cell is-row-header>
                            <span style="display: flex; align-items: center; gap: .25rem;">
                                @if ($hasChildren)
                                    <x-jds::button slot="chevron" :aria-label="'Toggle '.$name" variant="ghost" size="sm" is-icon-only>
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                            <path d="m6 4 4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </x-jds::button>
                                @endif
                                {{ $name }}
                            </span>
                        </x-jds::table.cell>
                        <x-jds::table.cell>{{ $type }}</x-jds::table.cell>
                        <x-jds::table.cell>{{ $date }}</x-jds::table.cell>
                    </x-jds::table.row>
                @endforeach
            </x-jds::table.body>
        </x-jds::table.content>
    </x-jds::table.scroll-container>
</x-jds::table>
