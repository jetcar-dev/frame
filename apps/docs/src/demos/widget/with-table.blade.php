@php
    $members = [
        ['Kate Moore', 'CEO', 'Active', 'kate@acme.com'],
        ['John Smith', 'CTO', 'Active', 'john@acme.com'],
        ['Sara Johnson', 'CMO', 'On Leave', 'sara@acme.com'],
        ['Michael Brown', 'CFO', 'Active', 'michael@acme.com'],
    ];
@endphp
<x-jds::widget as="section" aria-labelledby="widget-members-title" style="width:min(100%,640px)">
    <x-jds::widget.header>
        <x-jds::widget.title id="widget-members-title">Team Members</x-jds::widget.title>
        <x-jds::widget.description>4 members</x-jds::widget.description>
    </x-jds::widget.header>
    <x-jds::widget.content style="padding:0;overflow:hidden">
        <x-jds::table variant="secondary">
            <x-jds::table.scroll-container tabindex="0" aria-label="Scrollable team table">
                <x-jds::table.content aria-label="Team members" style="min-width:28rem">
                    <x-jds::table.header style="position:absolute;width:1px;height:1px;clip-path:inset(50%);overflow:hidden">
                        <x-jds::table.column is-row-header>Name</x-jds::table.column>
                        <x-jds::table.column>Role</x-jds::table.column>
                        <x-jds::table.column>Status</x-jds::table.column>
                        <x-jds::table.column>Email</x-jds::table.column>
                    </x-jds::table.header>
                    <x-jds::table.body>
                        @foreach ($members as [$name, $role, $status, $email])
                            <x-jds::table.row>
                                <x-jds::table.cell is-row-header>{{ $name }}</x-jds::table.cell>
                                <x-jds::table.cell>{{ $role }}</x-jds::table.cell>
                                <x-jds::table.cell><x-jds::chip size="sm" variant="soft" :color="$status === 'Active' ? 'success' : 'warning'">{{ $status }}</x-jds::chip></x-jds::table.cell>
                                <x-jds::table.cell>{{ $email }}</x-jds::table.cell>
                            </x-jds::table.row>
                        @endforeach
                    </x-jds::table.body>
                </x-jds::table.content>
            </x-jds::table.scroll-container>
        </x-jds::table>
    </x-jds::widget.content>
</x-jds::widget>
