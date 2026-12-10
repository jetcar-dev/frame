<x-jds::table show-column-dividers style="width:100%;">
    <x-jds::table.scroll-container>
        <x-jds::table.content id="divided-table" aria-label="Team members with column dividers">
            <x-jds::table.header>
                <x-jds::table.column is-row-header>Name</x-jds::table.column>
                <x-jds::table.column>Role</x-jds::table.column>
                <x-jds::table.column>Email</x-jds::table.column>
            </x-jds::table.header>
            <x-jds::table.body>
                @foreach ([['Kate Moore','CEO','kate@acme.com'],['John Smith','CTO','john@acme.com'],['Sara Johnson','CMO','sara@acme.com']] as [$name,$role,$email])
                    <x-jds::table.row>
                        <x-jds::table.cell is-row-header>{{ $name }}</x-jds::table.cell>
                        <x-jds::table.cell>{{ $role }}</x-jds::table.cell>
                        <x-jds::table.cell>{{ $email }}</x-jds::table.cell>
                    </x-jds::table.row>
                @endforeach
            </x-jds::table.body>
        </x-jds::table.content>
    </x-jds::table.scroll-container>
</x-jds::table>
