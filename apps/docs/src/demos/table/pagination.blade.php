@php
    $users = [
        [1, 'Kate Moore', 'CEO', 'Active', 'kate@acme.com'],
        [2, 'John Smith', 'CTO', 'Active', 'john@acme.com'],
        [3, 'Sara Johnson', 'CMO', 'On Leave', 'sara@acme.com'],
        [4, 'Michael Brown', 'CFO', 'Active', 'michael@acme.com'],
        [5, 'Emily Davis', 'Product Manager', 'Inactive', 'emily@acme.com'],
        [6, 'Davis Wilson', 'Lead Designer', 'Active', 'davis@acme.com'],
        [7, 'Olivia Martinez', 'Frontend Engineer', 'Active', 'olivia@acme.com'],
        [8, 'James Taylor', 'Backend Engineer', 'Active', 'james@acme.com'],
    ];
@endphp

<x-jds::table style="width: 100%;">
    <x-jds::table.scroll-container>
        <x-jds::table.content id="table-pagination-demo" aria-label="Table with pagination" style="min-width: 600px;">
            <x-jds::table.header>
                <x-jds::table.column is-row-header>Name</x-jds::table.column>
                <x-jds::table.column>Role</x-jds::table.column>
                <x-jds::table.column>Status</x-jds::table.column>
                <x-jds::table.column>Email</x-jds::table.column>
            </x-jds::table.header>
            <x-jds::table.body>
                @foreach ($users as $index => [$id, $name, $role, $status, $email])
                    <x-jds::table.row :row-key="$id" :hidden="$index >= 4" data-page="{{ intdiv($index, 4) + 1 }}">
                        <x-jds::table.cell is-row-header>{{ $name }}</x-jds::table.cell>
                        <x-jds::table.cell>{{ $role }}</x-jds::table.cell>
                        <x-jds::table.cell>{{ $status }}</x-jds::table.cell>
                        <x-jds::table.cell>{{ $email }}</x-jds::table.cell>
                    </x-jds::table.row>
                @endforeach
            </x-jds::table.body>
        </x-jds::table.content>
    </x-jds::table.scroll-container>

    <x-jds::table.footer>
        <x-jds::pagination id="table-page-pagination" size="sm" :total-pages="2">
            <x-jds::pagination.summary>
                <span id="table-page-summary" aria-live="polite">1 to 4 of 8 results</span>
            </x-jds::pagination.summary>
            <x-jds::pagination.content>
                <x-jds::pagination.item>
                    <x-jds::pagination.previous>
                        <x-jds::pagination.previous-icon /> Prev
                    </x-jds::pagination.previous>
                </x-jds::pagination.item>
                @for ($page = 1; $page <= 2; $page++)
                    <x-jds::pagination.item>
                        <x-jds::pagination.link :page="$page">{{ $page }}</x-jds::pagination.link>
                    </x-jds::pagination.item>
                @endfor
                <x-jds::pagination.item>
                    <x-jds::pagination.next>
                        Next <x-jds::pagination.next-icon />
                    </x-jds::pagination.next>
                </x-jds::pagination.item>
            </x-jds::pagination.content>
        </x-jds::pagination>
    </x-jds::table.footer>
</x-jds::table>

<script>
    (() => {
        const table = document.getElementById('table-pagination-demo');
        const pagination = document.getElementById('table-page-pagination');
        const summary = document.getElementById('table-page-summary');
        const rows = Array.from(table.tBodies[0].rows);
        const pageSize = 4;

        pagination.addEventListener('jds:pagination-change', ({detail: {page}}) => {
            rows.forEach(row => { row.hidden = Number(row.dataset.page) !== page; });
            const start = (page - 1) * pageSize + 1;
            const end = Math.min(page * pageSize, rows.length);
            summary.textContent = `${start} to ${end} of ${rows.length} results`;
        });
    })();
</script>
