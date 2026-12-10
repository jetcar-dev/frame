@php
    $statusColors = ['paid'=>'success','pending'=>'warning','overdue'=>'danger'];
    $columns = [
        ['id'=>'invoice','header'=>'Invoice','isRowHeader'=>true],['id'=>'customer','header'=>'Customer','allowsSorting'=>true],
        ['id'=>'date','header'=>'Date'],['id'=>'status','header'=>'Status',
            'cell'=>fn ($row) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render(
                '<x-jds::chip variant="soft" size="sm" :color="$color">{{ $status }}</x-jds::chip>', $row + ['color'=>$statusColors[$row['status']]]))],
        ['id'=>'amount','header'=>'Amount','align'=>'end','cell'=>fn ($row) => '$'.number_format($row['amount'])],
    ];
    $rows = array_map(fn ($name, $index) => [
        'id'=>$index, 'invoice'=>sprintf('INV-%03d', $index), 'customer'=>$name, 'date'=>'2024-03-'.sprintf('%02d', $index * 2 + 1),
        'status'=>['paid','paid','pending','overdue'][($index - 1) % 4], 'amount'=>[1250,890,2340,560][($index - 1) % 4] + intdiv($index - 1, 4) * 140,
    ], ['Acme Corp','Globex','Initech','Umbrella Co','Stark Industries','Wayne Enterprises','Wonka Industries','Tyrell Corp','Aperture Science','Black Mesa','Cyberdyne','Oceanic'], range(1,12));
@endphp

<x-jds::data-grid id="invoice-pages" :columns="$columns" :rows="$rows" aria-label="Invoices" root-class="demo-invoice-pages">
    <x-slot:footer>
        <x-jds::pagination id="invoice-pagination" size="sm" :total-pages="3" aria-label="Invoice pages" style="width:100%">
            <x-jds::pagination.summary><span data-invoice-range>1 to 4 of 12 invoices</span></x-jds::pagination.summary>
            <x-jds::pagination.content>
                <x-jds::pagination.item><x-jds::pagination.previous aria-label="Previous page"><x-jds::pagination.previous-icon /></x-jds::pagination.previous></x-jds::pagination.item>
                @foreach (range(1, 3) as $page)
                    <x-jds::pagination.item :page="$page"><x-jds::pagination.link :page="$page">{{ $page }}</x-jds::pagination.link></x-jds::pagination.item>
                @endforeach
                <x-jds::pagination.item><x-jds::pagination.next aria-label="Next page"><x-jds::pagination.next-icon /></x-jds::pagination.next></x-jds::pagination.item>
            </x-jds::pagination.content>
        </x-jds::pagination>
    </x-slot:footer>
</x-jds::data-grid>

<script>
    (() => {
        const table = document.getElementById('invoice-pages');
        const pagination = document.getElementById('invoice-pagination');
        const summary = pagination.querySelector('[data-invoice-range]');
        let page = 1;
        function showPage() {
            const start = (page - 1) * 4;
            const rows = [...table.querySelectorAll('[data-row-key]')];
            rows.forEach((row, index) => row.hidden = index < start || index >= start + 4);
            summary.textContent = (start + 1) + ' to ' + (start + 4) + ' of ' + rows.length + ' invoices';
        }
        pagination.addEventListener('jds:pagination-change', event => {
            page = event.detail.page;
            showPage();
        });
        table.addEventListener('sortchange', showPage);
        showPage();
    })();
</script>
