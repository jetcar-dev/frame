@php
    $users = [
        ['Kate Moore', 'CEO', 'Active'],
        ['John Smith', 'CTO', 'Active'],
        ['Sara Johnson', 'CMO', 'On leave'],
    ];
@endphp

<style>
    .team-table {
        width: min(100%, 42rem);
        overflow: hidden;
        border: 1px solid var(--border);
        border-radius: .75rem;
        box-shadow: 0 1px 3px color-mix(in oklab, var(--foreground) 10%, transparent);
    }

    .team-table .jds-table__column {
        background: var(--surface-secondary);
        color: var(--muted);
        font-size: .75rem;
        font-weight: 600;
        letter-spacing: .025em;
        text-transform: uppercase;
    }

    .team-table .jds-table__row:nth-child(even) > .jds-table__cell {
        background: color-mix(in oklab, var(--surface-secondary) 45%, var(--surface));
    }

    @media (hover: hover) {
        .team-table .jds-table__row:hover > .jds-table__cell {
            background: var(--surface-secondary);
        }
    }

    .team-table .jds-table__cell[scope="row"] {
        font-weight: 500;
    }
</style>

<x-jds::table class="team-table">
    <x-jds::table.scroll-container>
        <x-jds::table.content aria-label="Team members" style="min-width: 600px;">
            <x-jds::table.header>
                <x-jds::table.column is-row-header>Name</x-jds::table.column>
                <x-jds::table.column>Role</x-jds::table.column>
                <x-jds::table.column>Status</x-jds::table.column>
            </x-jds::table.header>
            <x-jds::table.body>
                @foreach ($users as [$name, $role, $status])
                    <x-jds::table.row>
                        <x-jds::table.cell is-row-header>{{ $name }}</x-jds::table.cell>
                        <x-jds::table.cell>{{ $role }}</x-jds::table.cell>
                        <x-jds::table.cell>{{ $status }}</x-jds::table.cell>
                    </x-jds::table.row>
                @endforeach
            </x-jds::table.body>
        </x-jds::table.content>
    </x-jds::table.scroll-container>
</x-jds::table>
