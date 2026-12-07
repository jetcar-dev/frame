@php
    $users = [
        [1, 'Kate Moore', 'CEO', 'Active', 'kate@acme.com'],
        [2, 'John Smith', 'CTO', 'Active', 'john@acme.com'],
        [3, 'Sara Johnson', 'CMO', 'On Leave', 'sara@acme.com'],
        [4, 'Michael Brown', 'CFO', 'Active', 'michael@acme.com'],
        [5, 'Emily Davis', 'Product Manager', 'Inactive', 'emily@acme.com'],
    ];
    $statusColors = ['Active' => 'success', 'On Leave' => 'warning', 'Inactive' => 'danger'];
@endphp

<x-jds::table style="width: 100%;">
    <x-jds::table.resizable-container>
        <x-jds::table.content aria-label="Table with resizable columns" style="min-width: 700px;">
            <x-jds::table.header>
                <x-jds::table.column column-key="name" min-width="160" is-row-header>
                    Name
                    <x-jds::table.column-resizer aria-label="Name column width" />
                </x-jds::table.column>
                <x-jds::table.column column-key="role" min-width="220">
                    Role
                    <x-jds::table.column-resizer aria-label="Role column width" />
                </x-jds::table.column>
                <x-jds::table.column column-key="status" min-width="100">
                    Status
                    <x-jds::table.column-resizer aria-label="Status column width" />
                </x-jds::table.column>
                <x-jds::table.column column-key="email" min-width="200">Email</x-jds::table.column>
            </x-jds::table.header>
            <x-jds::table.body>
                @foreach ($users as [$id, $name, $role, $status, $email])
                    <x-jds::table.row :row-key="$id">
                        <x-jds::table.cell is-row-header>{{ $name }}</x-jds::table.cell>
                        <x-jds::table.cell>{{ $role }}</x-jds::table.cell>
                        <x-jds::table.cell>
                            <x-jds::chip :color="$statusColors[$status]" size="sm" variant="soft">{{ $status }}</x-jds::chip>
                        </x-jds::table.cell>
                        <x-jds::table.cell>{{ $email }}</x-jds::table.cell>
                    </x-jds::table.row>
                @endforeach
            </x-jds::table.body>
        </x-jds::table.content>
    </x-jds::table.resizable-container>
</x-jds::table>
