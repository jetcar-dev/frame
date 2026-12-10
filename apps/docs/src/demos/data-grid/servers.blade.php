@php
    $render = fn ($source, $row) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render($source, $row));
    $columns = [
        ['id'=>'cluster','header'=>'Cluster ID','isRowHeader'=>true,'allowsSorting'=>true,'width'=>142,'cell'=>fn ($row) => $render(
            '<div class="demo-server-cluster"><span>{{ $cluster }}</span>
                <x-jds::button variant="ghost" size="sm" is-icon-only aria-label="Copy {{ $cluster }}" data-server-copy="{{ $cluster }}">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><rect x="2.5" y="6" width="7.5" height="7.5" rx="1.7"/><path d="M6 6V4a1.5 1.5 0 0 1 1.5-1.5H12A1.5 1.5 0 0 1 13.5 4v4.5A1.5 1.5 0 0 1 12 10h-2"/></svg>
                </x-jds::button></div>', $row)],
        ['id'=>'instances','header'=>'Instances','allowsSorting'=>true,'width'=>88,'align'=>'center'],
        ['id'=>'status','header'=>'Status','allowsSorting'=>true,'width'=>97,'cell'=>fn ($row) => $render(
            '<x-jds::chip :color="$color" variant="soft" size="sm"><span class="demo-server-status-dot" aria-hidden="true"></span>{{ $status }}</x-jds::chip>',
            $row + ['color'=>$row['active'] ? 'success' : 'default'])],
        ['id'=>'region','header'=>'Region','allowsSorting'=>true,'width'=>117],
        ['id'=>'capacity','header'=>'Capacity','width'=>114,'allowsSorting'=>true,'cell'=>fn ($row) => $render(
            '<div class="demo-server-capacity" data-capacity-color="{{ $color }}">
                <x-jds::progress-circle :value="$capacity" :color="$color" size="sm" aria-label="{{ $capacity }}% capacity">
                    <x-jds::progress-circle.track><x-jds::progress-circle.track-circle /><x-jds::progress-circle.fill-circle /></x-jds::progress-circle.track>
                </x-jds::progress-circle><span>{{ number_format($capacity, 2) }}%</span>
            </div>', $row + ['color'=>match (true) {
                $row['capacity'] >= 90 => 'danger', $row['capacity'] >= 60 => 'warning',
                $row['capacity'] >= 20 => 'accent', default => 'default',
            }])],
        ['id'=>'cost','header'=>'Cost','width'=>90,'align'=>'end','allowsSorting'=>true,'cellClass'=>'demo-server-cost',
            'cell'=>fn ($row) => '$'.number_format($row['cost'], 2)],
        ['id'=>'requests','header'=>'Requests','width'=>122,'cell'=>fn ($row) => $render(
            '<x-jds::area-chart :data="$requests" :height="36" :width="90" :margin="$margin"
                :show-tooltip="false" :animated="false" sparkline class="demo-server-requests" aria-label="Requests trend" />',
            $row + ['margin'=>['top'=>2, 'right'=>0, 'bottom'=>0, 'left'=>0]])],
    ];
    $fraction = static function (int $seed): float {
        $number = 10000 * sin($seed);
        return $number - floor($number);
    };
    $rows = array_map(static function ($values, $id) use ($fraction) {
        [$instances,$active,$region,$capacity,$cost] = $values;
        $cluster = '#'.(4586930 + $id);
        $status = $active ? 'Active' : 'Inactive';
        $requests = [['value' => 30 + 30 * $fraction(3 * $id)]];
        for ($index = 1; $index < 16; $index++) {
            $change = ($fraction(13 * $id + 7 * $index) - .45) * 8;
            $requests[] = ['value' => max(10, min(90, $requests[$index - 1]['value'] + $change))];
        }
        return compact('id','cluster','instances','status','active','region','capacity','cost','requests');
    }, [[25,true,'US-West 1',20.01,830.04],[13,true,'US-East 2',7.36,752.72],[27,false,'EU-Central 1',48.25,517.60],
        [28,false,'AP-South 1',21.15,544.93],[6,true,'US-West 2',73.12,412.71],[19,true,'EU-West 1',72.65,354.06],
        [27,true,'CA-Central 1',15.19,775.45],[27,true,'AP-Northeast 1',11.35,146.05]], range(0,7));
@endphp
<style>
    .demo-servers { display:grid; gap:1rem; width:100%; max-width:64rem; min-width:0; }
    .demo-servers header,.demo-servers header > div,.demo-server-capacity,.demo-server-cluster { display:flex; align-items:center; gap:.5rem; }
    .demo-servers header { gap:1rem 1.5rem; flex-wrap:wrap; }
    .demo-servers h3 { margin:0; font-size:1.25rem; font-weight:700; line-height:1.75rem; }
    .demo-servers .demo-server-tools { margin-inline-start:auto; gap:.75rem; flex-wrap:wrap; }
    .demo-server-tools .jds-search-field { width:13.5rem; max-width:100%; }
    .demo-server-cluster { gap:.375rem; }
    .demo-server-cluster span,.demo-server-cost { font-weight:500; font-variant-numeric:tabular-nums; }
    .demo-server-cluster .jds-button { color:var(--jds-muted); }
    .demo-server-status-dot { display:inline-block; width:.375rem; height:.375rem; margin-inline-end:.25rem; border-radius:50%; background:currentColor; vertical-align:.05em; }
    .demo-server-capacity { font-variant-numeric:tabular-nums; }
    .demo-server-capacity[data-capacity-color="warning"] { color:var(--jds-warning); }
    .demo-server-capacity[data-capacity-color="danger"] { color:var(--jds-danger); }
    .demo-server-requests { mask-image:linear-gradient(to right, transparent, #000 10%, #000 90%, transparent); }
    .demo-servers .jds-table__cell { height:3.8125rem; }
</style>
<section class="demo-servers" aria-labelledby="servers-title">
    <header>
        <div><h3 id="servers-title">Servers</h3><x-jds::chip variant="soft" size="sm"><span data-server-count>{{ count($rows) }}</span></x-jds::chip></div>
        <div class="demo-server-tools">
            <x-jds::button variant="secondary" size="sm" data-server-filter aria-pressed="false">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round" aria-hidden="true"><path d="M3 4c0-2 10-2 10 0s-10 2-10 0Zm0 0c0 3 2.2 4 3.5 5v3l3 1V9C10.8 8 13 7 13 4"/></svg>
                Filter
            </x-jds::button>
            <x-jds::button variant="secondary" size="sm" data-server-sort>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" aria-hidden="true"><path d="M2 5h2m4 0h6M2 11h6m4 0h2"/><circle cx="6" cy="5" r="2"/><circle cx="10" cy="11" r="2"/></svg>
                Sort
            </x-jds::button>
            <x-jds::button variant="secondary" size="sm" data-server-columns aria-pressed="false">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><rect x="2" y="3" width="12" height="10" rx="2"/><path d="M6 3v10m4-10v10"/></svg>
                Columns
            </x-jds::button>
            <x-jds::search-field>
                <x-jds::search-field.group>
                    <x-jds::search-field.search-icon />
                    <x-jds::search-field.input aria-label="Search servers" placeholder="Search..." />
                    <x-jds::search-field.clear-button />
                </x-jds::search-field.group>
            </x-jds::search-field>
        </div>
    </header>
    <x-jds::data-grid :columns="$columns" :rows="$rows" selection-mode="multiple" show-selection-checkboxes
        sort-column="cluster" aria-labelledby="servers-title" style="min-width:810px" />
</section>
<script>
    (() => {
        const demo = document.currentScript.previousElementSibling;
        const table = demo.querySelector('table');
        const filter = demo.querySelector('[data-server-filter]');
        const search = demo.querySelector('input[type="search"]');
        const columns = demo.querySelector('[data-server-columns]');
        const updateRows = () => {
            const query = search.value.trim().toLowerCase();
            const onlyActive = filter.getAttribute('aria-pressed') === 'true';
            const rows = [...table.querySelectorAll('[data-row-key]')];
            rows.forEach(row => {
                const matchesStatus = !onlyActive || row.cells[3].textContent.trim() === 'Active';
                const matchesSearch = [row.cells[1], row.cells[3], row.cells[4]].some(
                    cell => cell.textContent.toLowerCase().includes(query),
                );
                row.hidden = !matchesStatus || !matchesSearch;
            });
            demo.querySelector('[data-server-count]').textContent = rows.filter(row => !row.hidden).length;
        };
        search.addEventListener('input', updateRows);
        filter.addEventListener('click', () => {
            filter.setAttribute('aria-pressed', filter.getAttribute('aria-pressed') !== 'true');
            updateRows();
        });
        demo.querySelector('[data-server-sort]').addEventListener('click', () => {
            table.sortDescriptor = {column:'capacity', direction:table.sortDescriptor?.direction === 'descending' ? 'ascending' : 'descending'};
        });
        columns.addEventListener('click', () => {
            const hidden = columns.getAttribute('aria-pressed') !== 'true';
            columns.setAttribute('aria-pressed', hidden);
            [...table.querySelectorAll('thead tr, tbody [data-row-key]')].forEach(row => row.cells[7].hidden = hidden);
        });
        demo.addEventListener('click', async event => {
            const copy = event.target.closest('[data-server-copy]');
            if (!copy) return;
            const value = copy.dataset.serverCopy;
            try {
                await navigator.clipboard.writeText(value);
            } catch {
                const field = document.createElement('textarea');
                field.value = value;
                field.style.cssText = 'position:fixed;opacity:0;pointer-events:none';
                demo.append(field);
                field.select();
                document.execCommand('copy');
                field.remove();
                copy.focus({preventScroll:true});
            }
        });
    })();
</script>

