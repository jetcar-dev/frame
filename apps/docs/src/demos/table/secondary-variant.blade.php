@php
    $users = [
        ['Kate Moore', 'CEO', 'Active', 'kate@acme.com'],
        ['John Smith', 'CTO', 'Active', 'john@acme.com'],
        ['Sara Johnson', 'CMO', 'On Leave', 'sara@acme.com'],
        ['Michael Brown', 'CFO', 'Active', 'michael@acme.com'],
    ];
@endphp

<x-jds::table variant="secondary" style="width: 100%;">
    <x-jds::table.scroll-container>
        <x-jds::table.content aria-label="Team members" style="min-width: 600px;">
            <x-jds::table.header>
                <x-jds::table.column is-row-header>Name</x-jds::table.column>
                <x-jds::table.column>Role</x-jds::table.column>
                <x-jds::table.column>Status</x-jds::table.column>
                <x-jds::table.column>Email</x-jds::table.column>
            </x-jds::table.header>
            <x-jds::table.body>
                @foreach ($users as [$name, $role, $status, $email])
                    <x-jds::table.row>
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
