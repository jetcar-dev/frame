@php
    $columns = [
        ['id'=>'name','header'=>'Product','width'=>280,'isRowHeader'=>true],
        ['id'=>'sku','header'=>'SKU','width'=>92],
        ['id'=>'status','header'=>'Status','width'=>140],
        ['id'=>'stock','header'=>'Stock','align'=>'center','width'=>92],
        ['id'=>'price','header'=>'Price','align'=>'end','width'=>92],
        ['id'=>'cost','header'=>'Cost','align'=>'end','width'=>92],
        ['id'=>'rating','header'=>'Rating','width'=>92],
        ['id'=>'sales','header'=>'Sales','align'=>'end','width'=>92],
    ];
    $stock = [
        'available' => ['In Stock','success','m5 8 2 2 4-4'],
        'out' => ['Out of Stock','danger','m6 6 4 4m0-4-4 4'],
        'low' => ['Low Stock','warning','M8 5v4m0 2h.01'],
    ];
@endphp
<style>
    .demo-catalog { display:grid; gap:.75rem; width:100%; max-width:64rem; min-width:0; }
    .demo-catalog-toolbar { display:flex; align-items:center; justify-content:space-between; gap:.75rem; flex-wrap:wrap; }
    .demo-catalog .jds-data-grid { --jds-data-grid-scroll-height:37.5rem; }
    .demo-catalog table { table-layout:fixed; }
    .demo-catalog .jds-table__cell { box-sizing:border-box; height:58px; padding-block:0; overflow:hidden; white-space:nowrap; text-overflow:ellipsis; }
    .demo-catalog .jds-table__cell[data-align="center"] { text-align:center; }
    .demo-catalog .jds-table__cell[data-align="end"] { text-align:end; font-variant-numeric:tabular-nums; }
    .demo-catalog-product { display:flex; align-items:center; gap:.75rem; white-space:nowrap; }
    .demo-catalog-product img { width:2.5rem; height:2.5rem; flex:none; border-radius:var(--jds-radius); object-fit:cover; background:var(--jds-surface-secondary); }
    .demo-catalog-product span:last-child { overflow:hidden; text-overflow:ellipsis; }
    .demo-catalog-spacer td { padding:0; border:0; }
    .demo-catalog-sku { color:var(--jds-muted); font: .75rem var(--jds-font-mono, monospace); }
    .demo-catalog [data-slot="table-footer"] { display:flex; flex-wrap:wrap; }
    .demo-catalog [data-total-products] { margin-inline-end:auto; }
</style>
<section class="demo-catalog" aria-label="Product catalog">
    <div class="demo-catalog-toolbar">
        <x-jds::segment size="sm" default-selected-key="all" aria-label="Inventory filter">
            <x-jds::segment.item item-key="all">All</x-jds::segment.item>
            @foreach ($stock as $type => [$label])
                <x-jds::segment.item :item-key="$type">{{ $label }}</x-jds::segment.item>
            @endforeach
        </x-jds::segment>
        <x-jds::search-field aria-label="Search products" style="width:min(100%, 13.75rem)">
            <x-jds::search-field.group>
                <x-jds::search-field.search-icon />
                <x-jds::search-field.input placeholder="Search..." data-product-search />
                <x-jds::search-field.clear-button />
            </x-jds::search-field.group>
        </x-jds::search-field>
    </div>
    <x-jds::data-grid :columns="$columns" :rows="[]" aria-label="Products" selection-mode="multiple" show-selection-checkboxes sticky-header style="min-width:1012px">
        <x-slot:empty>No products match the current filters.</x-slot:empty>
        <x-slot:footer>
            <span data-total-products>1,000 products</span>
            <span data-total-profit></span>
            <span data-total-sales></span>
        </x-slot:footer>
    </x-jds::data-grid>
    <template data-product-row>
        <table><tbody>
            <x-jds::table.row row-key="sample">
                <x-jds::table.cell class="jds-data-grid__control jds-data-grid__selection">
                    <x-jds::checkbox variant="secondary" slot="selection" aria-label="Select product" />
                </x-jds::table.cell>
                <x-jds::table.cell is-row-header>
                    <span class="demo-catalog-product">
                        <img alt="" width="40" height="40" loading="lazy">
                        <span data-product-name></span>
                    </span>
                </x-jds::table.cell>
                <x-jds::table.cell class="demo-catalog-sku" />
                <x-jds::table.cell />
                <x-jds::table.cell data-align="center" />
                <x-jds::table.cell data-align="end" />
                <x-jds::table.cell data-align="end" style="color:var(--jds-muted)" />
                <x-jds::table.cell />
                <x-jds::table.cell data-align="end" />
            </x-jds::table.row>
        </tbody></table>
    </template>
    @foreach ($stock as $type => [$label, $color, $icon])
        <template data-stock="{{ $type }}">
            <x-jds::chip :color="$color" variant="soft" size="sm">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-linecap="round" aria-hidden="true"><circle cx="8" cy="8" r="6"/><path d="{{ $icon }}"/></svg>
                {{ $label }}
            </x-jds::chip>
        </template>
    @endforeach
    @foreach (range(25, 50) as $rating)
        <template data-product-rating="{{ $rating }}">
            <x-jds::rating :aria-label="($rating / 10).' stars'" size="sm" :value="$rating / 10" is-read-only>
                @foreach (range(1, 5) as $star)<x-jds::rating.item :value="$star" />@endforeach
            </x-jds::rating>
        </template>
    @endforeach
</section>

<script>
    (() => {
        const catalog = document.currentScript.previousElementSibling;
        const table = catalog.querySelector('table');
        const body = table.tBodies[0];
        const scroller = table.parentElement;
        const segment = catalog.querySelector('[data-slot="segment"]');
        const search = catalog.querySelector('[data-product-search]');
        const template = catalog.querySelector('[data-product-row]').content.querySelector('tr');
        const empty = body.querySelector('[data-slot="table-empty"]');
        const selectAll = table.tHead.querySelector('input[type="checkbox"]');
        const templates = (attribute, key) => new Map([...catalog.querySelectorAll(attribute)].map(item => [item.dataset[key], item.content]));
        const statuses = templates('[data-stock]', 'stock');
        const ratings = templates('[data-product-rating]', 'productRating');
        const money = new Intl.NumberFormat('en-US', {style:'currency', currency:'USD', maximumFractionDigits:0});
        const number = new Intl.NumberFormat();
        const brands = ['TechFlow','NovaPeak','ZenCore','PixelForge','CloudNine','ArcWave','PrimeByte','EchoLink','SwiftEdge','NeonPulse'];
        const names = ['Headphones','Keyboard','Monitor','Mouse','Speaker','Webcam','Charger','Hub','Stand','Lamp','Microphone','Router','Cable','Tablet','Controller','Drive','Dock','Chair','Projector','Sensor'];
        const editions = ['Wireless','Portable','Premium','Ultra','Pro','Smart','Compact','Elite','Advanced','Slim','Turbo','Eco','Classic','Deluxe','Mini'];
        const imageCategories = ['dashboard','game','furniture','album','movie','sports','fashion','book'];
        const skuPrefixes = ['AUD','KEY','MON','MSE','SPK','CAM','ACC','NET','FRN','LGT'];

        // The public reference catalog uses deterministic samples so rows remain stable between renders.
        const products = Array.from({length:1000}, (_, index) => {
            const sample = offset => {
                const wave = Math.sin(index * 7 + offset) * 10000;
                return wave - Math.floor(wave);
            };
            const pick = (values, offset) => values[Math.floor(sample(offset) * values.length)];
            const price = Math.round(20 + sample(6) * 2000);
            const inventory = sample(5);
            const status = inventory > .7 ? 'available' : inventory > .25 ? 'low' : 'out';
            const stock = status === 'available' ? 5 + Math.floor(sample(9) * 200)
                : status === 'low' ? 1 + Math.floor(sample(9) * 5) : 0;
            return {
                id:index + 1,
                title:[pick(brands, 3), pick(editions, 1), pick(names, 2)].join(' '),
                image:imageCategories[index % imageCategories.length],
                sku:pick(skuPrefixes, 4) + '-' + Math.floor(1000 + sample(8) * 9000),
                status, stock, price,
                cost:Math.round(price * (.3 + .4 * sample(7))),
                rating:Math.round(25 + 25 * sample(10)),
                sales:5 + Math.floor(sample(11) * 800),
            };
        });
        const overscan = 4;
        const rowHeight = 58;
        let shown = products;
        let filter = 'all';
        let rangeStart = -1;
        let rangeEnd = -1;
        let frame = 0;
        function spacer(height) {
            const row = document.createElement('tr');
            row.setAttribute('aria-hidden', 'true');
            row.className = 'demo-catalog-spacer';
            const cell = row.insertCell();
            cell.colSpan = table.tHead.rows[0].cells.length;
            cell.style.height = height + 'px';
            return row;
        }
        function renderWindow(focusIndex = null, focusColumn = null) {
            frame = 0;
            const start = Math.max(0, Math.floor(scroller.scrollTop / rowHeight) - overscan);
            const end = Math.min(shown.length, start + Math.ceil(scroller.clientHeight / rowHeight) + 2 * overscan);
            if (start === rangeStart && end === rangeEnd && focusIndex === null) return;
            rangeStart = start;
            rangeEnd = end;
            const rowForFocus = document.activeElement?.closest('[data-product-index]');
            const activeIndex = focusIndex ?? (rowForFocus ? Number(rowForFocus.dataset.productIndex) : null);
            const activeColumn = focusColumn ?? document.activeElement?.closest('td,th')?.cellIndex;
            const fragment = document.createDocumentFragment();
            if (start > 0) fragment.append(spacer(start * rowHeight));
            for (let index = start; index < end; index++) {
                const product = shown[index];
                const row = template.cloneNode(true);
                row.dataset.rowKey = product.id;
                row.dataset.productIndex = index;
                row.setAttribute('aria-rowindex', index + 2);
                const image = row.querySelector('img');
                image.src = 'https://img.heroui.chat/image/' + product.image + '?w=80&h=80&u=' + product.id;
                row.querySelector('input[type="checkbox"]').setAttribute('aria-label', 'Select ' + product.title);
                row.querySelector('[data-product-name]').textContent = product.title;
                row.cells[2].textContent = product.sku;
                row.cells[3].append(statuses.get(product.status).cloneNode(true));
                row.cells[4].textContent = product.stock;
                row.cells[5].textContent = money.format(product.price);
                row.cells[6].textContent = money.format(product.cost);
                row.cells[7].append(ratings.get(String(product.rating)).cloneNode(true));
                row.cells[8].textContent = number.format(product.sales);
                fragment.append(row);
            }
            if (end < shown.length) fragment.append(spacer((shown.length - end) * rowHeight));
            if (!shown.length) fragment.append(empty);
            body.replaceChildren(fragment);
            queueMicrotask(syncSelectAll);
            if (activeIndex !== null) {
                const row = body.querySelector('[data-product-index="' + activeIndex + '"]');
                (row?.cells[activeColumn] ?? row ?? table).focus({preventScroll:true});
            }
        }
        function syncSelectAll() {
            const keys = new Set(table.selectedKeys ?? []);
            const count = shown.filter(product => keys.has(String(product.id))).length;
            selectAll.checked = count > 0 && count === shown.length;
            selectAll.indeterminate = count > 0 && count < shown.length;
        }
        function applyFilter() {
            const query = search.value.trim().toLowerCase();
            shown = products.filter(product => (filter === 'all' || product.status === filter)
                && (product.title.toLowerCase().includes(query) || product.sku.toLowerCase().includes(query)));
            rangeStart = -1;
            scroller.scrollTop = 0;
            table.setAttribute('aria-rowcount', shown.length + 1);
            catalog.querySelector('[data-total-products]').textContent = number.format(shown.length) + ' products';
            catalog.querySelector('[data-total-profit]').textContent = 'Profit: ' + money.format(shown.reduce((sum, item) => sum + (item.price - item.cost) * item.sales, 0));
            catalog.querySelector('[data-total-sales]').textContent = 'Sales: ' + number.format(shown.reduce((sum, item) => sum + item.sales, 0));
            if (frame) cancelAnimationFrame(frame);
            renderWindow();
        }
        segment.addEventListener('selectionchange', ({detail}) => {
            filter = detail.selectedKey;
            applyFilter();
        });
        search.addEventListener('input', applyFilter);
        table.addEventListener('change', event => {
            if (event.target !== selectAll || !table.selectedKeys) return;
            event.stopImmediatePropagation();
            const keys = new Set(table.selectedKeys);
            for (const product of shown) {
                if (selectAll.checked) keys.add(String(product.id));
                else keys.delete(String(product.id));
            }
            table.selectedKeys = keys;
            syncSelectAll();
        }, true);
        table.addEventListener('selectionchange', syncSelectAll);
        window.addEventListener('load', syncSelectAll, {once:true});
        scroller.addEventListener('scroll', () => {
            if (!frame) frame = requestAnimationFrame(() => renderWindow());
        }, {passive:true});
        table.addEventListener('keydown', event => {
            const row = event.target.closest('[data-product-index]');
            if (!row || !['ArrowDown','ArrowUp','PageDown','PageUp'].includes(event.key)) return;
            const index = Number(row.dataset.productIndex);
            const page = Math.floor((scroller.clientHeight - table.tHead.offsetHeight) / rowHeight);
            const steps = {ArrowDown:1, ArrowUp:-1, PageDown:page, PageUp:-page};
            const next = Math.min(shown.length - 1, Math.max(0, index + steps[event.key]));
            event.preventDefault();
            event.stopImmediatePropagation();
            const top = next * rowHeight;
            if (top < scroller.scrollTop) scroller.scrollTop = top;
            else if (top + rowHeight > scroller.scrollTop + page * rowHeight) scroller.scrollTop = top - (page - 1) * rowHeight;
            if (frame) cancelAnimationFrame(frame);
            renderWindow(next, event.target.closest('td,th')?.cellIndex);
        }, true);
        new ResizeObserver(() => { rangeStart = -1; renderWindow(); }).observe(scroller);
        applyFilter();
    })();
</script>

