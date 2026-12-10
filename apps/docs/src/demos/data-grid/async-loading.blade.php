@php
    $clients = ['Cyberdyne Systems','Soylent Corp','LexCorp','Pied Piper','Massive Dynamic','Umbrella LLC','Umbrella LLC','Umbrella LLC'];
    $labels = ['Overdue'=>'danger', 'Paid'=>'success', 'Pending'=>'warning'];
    $first = array_map(fn ($id) => [
        'id'=>$id, 'invoice'=>sprintf('INV-%d', 1000 + $id), 'client'=>$clients[$id % count($clients)],
        'amount'=>'$'.number_format([9748,2012,9675,8000,6901,6263,389,3059][$id]),
        'status'=>['Overdue','Paid','Paid','Pending','Paid','Overdue','Overdue','Paid'][$id],
        'issued'=>['Jan 6, 2025','Feb 23, 2025','Mar 1, 2025','Apr 7, 2025','May 18, 2025','Jun 20, 2025','Jul 1, 2025','Aug 8, 2025'][$id],
    ], range(0,7));
    $columns = [
        ['id'=>'invoice','header'=>'Invoice','isRowHeader'=>true], ['id'=>'client','header'=>'Client'],
        ['id'=>'amount','header'=>'Amount','align'=>'end'], ['id'=>'status','header'=>'Status',
            'cell'=>fn ($row) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render(
                '<x-jds::chip :color="$color" variant="soft" size="sm">{{ $status }}</x-jds::chip>', $row + ['color'=>$labels[$row['status']]]))],
        ['id'=>'issued','header'=>'Issued'],
    ];
@endphp

<style>
    .demo-more-invoices { display:grid; gap:.75rem; width:100%; max-width:48rem; min-width:0; }
    .demo-more-invoices header { display:flex; align-items:center; gap:.5rem; }
    .demo-more-invoices h3 { margin:0; font-size:1.25rem; }
    .demo-more-invoices .jds-data-grid { --jds-data-grid-scroll-height:25rem; }
    .demo-more-invoices .jds-table__load-more td { padding:.5rem 1rem; text-align:center; }
</style>
<section class="demo-more-invoices" aria-labelledby="load-invoices-title">
    <header>
        <h3 id="load-invoices-title">Invoices</h3>
        <x-jds::chip variant="secondary" size="sm"><span data-invoice-count>8 / 50</span></x-jds::chip>
    </header>
    <x-jds::data-grid :columns="$columns" :rows="$first" aria-labelledby="load-invoices-title" sticky-header>
        <x-slot:loading><x-jds::spinner size="sm" aria-label="Loading more invoices" /></x-slot:loading>
    </x-jds::data-grid>
    <template data-invoice-template>
        <table><tbody>
            <x-jds::table.row row-key="example">
                <x-jds::table.cell is-row-header />
                <x-jds::table.cell />
                <x-jds::table.cell style="text-align:end" />
                <x-jds::table.cell />
                <x-jds::table.cell />
            </x-jds::table.row>
        </tbody></table>
    </template>
    @foreach ($labels as $status => $color)
        <template data-invoice-status="{{ $status }}"><x-jds::chip :color="$color" variant="soft" size="sm">{{ $status }}</x-jds::chip></template>
    @endforeach
</section>

<script>
    (() => {
        const demo = document.currentScript.previousElementSibling;
        const table = demo.querySelector('table');
        const loadMore = table.querySelector('[data-slot="table-load-more"]');
        const template = demo.querySelector('[data-invoice-template]').content.querySelector('tr');
        const clients = @js($clients);
        const statuses = [...demo.querySelectorAll('[data-invoice-status]')];
        const formatMoney = new Intl.NumberFormat('en-US', {style:'currency', currency:'USD', maximumFractionDigits:0});
        const formatDate = new Intl.DateTimeFormat('en', {month:'short', day:'numeric', year:'numeric'});
        let loaded = 8;
        let pending = false;
        function append() {
            if (pending || loaded >= 50) return;
            pending = true;
            setTimeout(() => {
                const batch = document.createDocumentFragment();
                const end = Math.min(50, loaded + 8);
                for (; loaded < end; loaded++) {
                    const row = template.cloneNode(true);
                    row.dataset.rowKey = loaded;
                    row.cells[0].textContent = 'INV-' + (1000 + loaded);
                    row.cells[1].textContent = clients[loaded % clients.length];
                    row.cells[2].textContent = formatMoney.format(389 + loaded * 307 % 8800);
                    row.cells[3].append(statuses[loaded % statuses.length].content.cloneNode(true));
                    row.cells[4].textContent = formatDate.format(new Date(2025, 0, 6 + loaded * 8));
                    batch.append(row);
                }
                loadMore.before(batch);
                demo.querySelector('[data-invoice-count]').textContent = loaded + ' / 50';
                loadMore.hidden = loaded === 50;
                pending = false;
            }, 300);
        }
        table.addEventListener('loadmore', append);
    })();
</script>

