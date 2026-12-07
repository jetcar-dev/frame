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
    $columns = ['name' => 'Name', 'role' => 'Role', 'status' => 'Status', 'email' => 'Email'];
    $statusColors = ['Active' => 'success', 'On Leave' => 'warning', 'Inactive' => 'danger'];
@endphp

<x-jds::table style="width: 100%;">
    <x-jds::table.scroll-container>
        <x-jds::table.content id="table-manual-demo" aria-label="Table with manual sorting and pagination" sort-mode="manual" style="min-width: 600px;">
            <x-jds::table.header>
                @foreach ($columns as $key => $label)
                    <x-jds::table.column :column-key="$key" :is-row-header="$key === 'name'" allows-sorting>
                        <x-jds::table.sortable-column-header>{{ $label }}</x-jds::table.sortable-column-header>
                    </x-jds::table.column>
                @endforeach
            </x-jds::table.header>
            <x-jds::table.body>
                @foreach ($users as $index => [$id, $name, $role, $status, $email])
                    <x-jds::table.row :row-key="$id" :hidden="$index >= 4">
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
    </x-jds::table.scroll-container>

    <x-jds::table.footer>
        <x-jds::pagination id="table-manual-pagination" size="sm" :total-pages="2">
            <x-jds::pagination.summary>
                <span id="table-manual-summary" aria-live="polite">1 to 4 of 8 results</span>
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
        const table = document.getElementById('table-manual-demo');
        const pagination = document.getElementById('table-manual-pagination');
        const summary = document.getElementById('table-manual-summary');
        const body = table.tBodies[0];
        const rows = Array.from(body.rows);
        const columns = ['name', 'role', 'status', 'email'];
        const compare = new Intl.Collator(undefined, {numeric: true}).compare;
        const pageSize = 4;
        let page = 1;

        function renderPage() {
            const start = (page - 1) * pageSize;
            const end = Math.min(start + pageSize, rows.length);

            rows.forEach((row, index) => {
                row.hidden = index < start || index >= end;
                body.append(row);
            });
            summary.textContent = `${start + 1} to ${end} of ${rows.length} results`;
        }

        table.addEventListener('sortchange', ({detail: {column, direction}}) => {
            const index = columns.indexOf(column);
            const order = direction === 'descending' ? -1 : 1;

            rows.sort((first, second) => order * compare(
                first.cells[index].textContent.trim(),
                second.cells[index].textContent.trim(),
            ));
            page = 1;
            pagination.dispatchEvent(new CustomEvent('jds:pagination-set-page', {bubbles: true, detail: {page}}));
            renderPage();
        });

        pagination.addEventListener('jds:pagination-change', event => {
            page = event.detail.page;
            renderPage();
        });
    })();
</script>
