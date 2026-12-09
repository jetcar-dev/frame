@php
    $users = [
        [1, 'Kate Moore', 'CEO', 'Active', 'kate@acme.com'],
        [2, 'John Smith', 'CTO', 'Active', 'john@acme.com'],
        [3, 'Sara Johnson', 'CMO', 'On Leave', 'sara@acme.com'],
        [4, 'Michael Brown', 'CFO', 'Active', 'michael@acme.com'],
    ];
@endphp

<div style="display: grid; gap: .75rem; width: 100%;">
    <x-jds::table>
        <x-jds::table.scroll-container>
            <x-jds::table.content id="table-selection-demo" aria-label="Table with selection" selection-mode="multiple" style="min-width: 600px;">
                <x-jds::table.header>
                    <x-jds::table.column style="padding-inline-end: 0; width: 2rem;">
                        <x-jds::checkbox slot="selection" aria-label="Select all" />
                    </x-jds::table.column>
                    <x-jds::table.column is-row-header>Name</x-jds::table.column>
                    <x-jds::table.column>Role</x-jds::table.column>
                    <x-jds::table.column>Status</x-jds::table.column>
                    <x-jds::table.column>Email</x-jds::table.column>
                </x-jds::table.header>
                <x-jds::table.body>
                    @foreach ($users as [$id, $name, $role, $status, $email])
                        <x-jds::table.row :id="'table-member-'.$id" :row-key="$id">
                            <x-jds::table.cell style="padding-inline-end: 0;">
                                <x-jds::checkbox slot="selection" :aria-label="'Select '.$name" variant="secondary" />
                            </x-jds::table.cell>
                            <x-jds::table.cell is-row-header>{{ $name }}</x-jds::table.cell>
                            <x-jds::table.cell>{{ $role }}</x-jds::table.cell>
                            <x-jds::table.cell>{{ $status }}</x-jds::table.cell>
                            <x-jds::table.cell>{{ $email }}</x-jds::table.cell>
                        </x-jds::table.row>
                    @endforeach
                </x-jds::table.body>
            </x-jds::table.content>
        </x-jds::table.scroll-container>
    </x-jds::table>

    <p aria-live="polite" style="margin: 0; font-size: .875rem; color: var(--jds-muted);">
        Selected: <strong id="table-selection-summary">None</strong>
    </p>
</div>

<script>
    (() => {
        const table = document.getElementById('table-selection-demo');
        const summary = document.getElementById('table-selection-summary');
        table.addEventListener('jds:table-selection-change', ({detail: {selectedKeys}}) => {
            summary.textContent = selectedKeys.length === table.tBodies[0].rows.length
                ? 'All'
                : selectedKeys.join(', ') || 'None';
        });
    })();
</script>
