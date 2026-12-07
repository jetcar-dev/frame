@php
    $users = [
        [1, 'Kate Moore', 'CEO', 'Active', 'kate@acme.com'],
        [2, 'John Smith', 'CTO', 'Active', 'john@acme.com'],
        [3, 'Sara Johnson', 'CMO', 'On Leave', 'sara@acme.com'],
        [4, 'Michael Brown', 'CFO', 'Active', 'michael@acme.com'],
        [5, 'Emily Davis', 'Product Manager', 'Inactive', 'emily@acme.com'],
    ];
    $columns = ['name' => 'Name', 'role' => 'Role', 'status' => 'Status', 'email' => 'Email'];
    usort($users, fn (array $first, array $second) => strcasecmp($first[1], $second[1]));
@endphp

<x-jds::table style="width: 100%;">
    <x-jds::table.scroll-container>
        <x-jds::table.content id="table-sorting-demo" aria-label="Sortable table" sort-column="name" sort-direction="ascending" style="min-width: 600px;">
            <x-jds::table.header>
                @foreach ($columns as $key => $label)
                    <x-jds::table.column :column-key="$key" :is-row-header="$key === 'name'" allows-sorting>
                        <x-jds::table.sortable-column-header>{{ $label }}</x-jds::table.sortable-column-header>
                    </x-jds::table.column>
                @endforeach
            </x-jds::table.header>
            <x-jds::table.body>
                @foreach ($users as [$id, $name, $role, $status, $email])
                    <x-jds::table.row :row-key="$id">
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
