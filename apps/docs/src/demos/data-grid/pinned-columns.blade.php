@php
    $render = fn ($source, $row) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render($source, $row));
    $categoryColors = [
        'Airlines'=>'#06b6d4', 'Automation'=>'#14b8a6', 'B2B'=>'#8b5cf6', 'B2C'=>'#f97316', 'Broadcasting'=>'#ef4444',
        'Consumer Dis…'=>'#ec4899', 'Consumer Ele…'=>'#ec4899', 'E-commerce'=>'#10b981', 'Enterprise'=>'#3b82f6',
        'Finance'=>'#0ea5e9', 'Financial Se…'=>'#0ea5e9', 'Food'=>'#eab308',
        'Information …'=>'#6b7280', 'Internet'=>'#f43f5e', 'Marketplace'=>'#f59e0b', 'SaaS'=>'#6366f1',
    ];
    $companyGroups = ['all' => 'All Companies', 'us' => 'US Companies', 'europe' => 'UK & European Co.'];
    $columns = [
        ['id'=>'company','header'=>'Company','width'=>132,'isRowHeader'=>true,'pinned'=>'start','allowsSorting'=>true,
            'cell'=>fn ($row) => $render('<span class="demo-company-name" data-company-group="{{ $group }}">
                <span class="demo-company-dot" style="--demo-company-dot:{{ $color }}" aria-hidden="true"></span>{{ $company }}
            </span>', $row)],
        ['id'=>'categories','header'=>'Categories','width'=>249,'cell'=>fn ($row) => $render(
            '<span class="demo-company-categories">
                @foreach (explode("|", $categories) as $tag)
                    @if (isset($colors[$tag]))
                        <span class="demo-company-category" style="--demo-tag-color:{{ $colors[$tag] }}">{{ $tag }}</span>
                    @else
                        <span class="demo-company-extra">{{ $tag }}</span>
                    @endif
                @endforeach
            </span>', $row + ['colors'=>$categoryColors])],
        ['id'=>'profile','header'=>'LinkedIn','width'=>163,'cell'=>fn ($row) => $render(
            '<span class="demo-company-profile"><svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" aria-hidden="true"><path d="m5 7 2-2M4 8.5l-1 1a1.7 1.7 0 0 1-2.4-2.4L3 4.7a1.7 1.7 0 0 1 2.4 0m2.6-1.2 1-1a1.7 1.7 0 0 1 2.4 2.4L9 7.3a1.7 1.7 0 0 1-2.4 0"/></svg>{{ $profile }}</span>', $row)],
        ['id'=>'interacted','header'=>'Last interaction','width'=>137,'cellClass'=>'demo-company-muted'],
        ['id'=>'strength','header'=>'Connection strength','width'=>152,'cell'=>fn ($row) => $render(
            '<span class="demo-company-strength" data-strength="{{ $strength }}"><span aria-hidden="true"></span>{{ $strength }}</span>', $row)],
        ['id'=>'followers','header'=>'Twitter followers','width'=>129,'allowsSorting'=>true,'cellClass'=>'demo-company-followers',
            'cell'=>fn ($row) => number_format($row['followers'])],
        ['id'=>'twitter','header'=>'Twitter','width'=>98,'cellClass'=>'demo-company-twitter'],
    ];
    $rows = array_map(fn ($row, $index) => array_combine(
        ['company','categories','profile','interacted','strength','followers','twitter','color','group'], $row,
    ) + ['id'=>$index], [
        ['LVMH','B2C|Consumer Dis…|E-commerce','lvmh','No contact','No communication',198135,'LVMH','#f59e0b','us'],
        ['Disney','B2C|E-commerce','disney-music-group','No contact','No communication',10140332,'Disney','#10b981','us'],
        ['PayPal','B2C|Finance|Financial Se…|+1','paypal','No contact','No communication',969425,'PayPal','#3b82f6','us'],
        ['United Airlines','Airlines|B2C|E-commerce|+1','united-airlines','No contact','No communication',1174209,'united','#0ea5e9','us'],
        ['Apple','B2C|Consumer Ele…|E-commerce','apple','No contact','No communication',9119742,'Apple','#1f2937','us'],
        ['Microsoft','B2B|Enterprise|Information …|+1','microsoft','No contact','No communication',12814907,'Microsoft','#ef4444','us'],
        ['Airbnb','B2C|Internet|Marketplace','airbnb','No contact','No communication',883549,'Airbnb','#f43f5e','us'],
        ['sweetgreen','B2C|E-commerce|Food|+1','sweetgreen','about 2 hours ago','Very strong',3200,'sweetgreen','#22c55e','us'],
        ['OpenPhone','B2B|B2C|SaaS|+2','openphone','2 days ago','Weak',8400,'OpenPhone','#6366f1','us'],
        ['Intercom','B2B|B2C|E-commerce|+1','intercom','No contact','No communication',42427,'intercom','#2563eb','europe'],
        ['Attio','Automation|B2B|Enterprise|+1','attio','about 3 hours ago','Very weak',1340,'attio','#a855f7','europe'],
        ['Opera','B2B|B2C|Information …|+2','opera-software','14 days ago','Very weak',63000,'opera','#dc2626','europe'],
        ['Google','B2B|B2C|Broadcasting|+1','google','9 days ago','Weak',28946065,'Google','#3b82f6','us'],
    ], range(1, 13));
@endphp

<style>
    .demo-companies { display:grid; width:100%; min-width:0; gap:.75rem; }
    .demo-companies h3 { margin:0; font-size:1rem; font-weight:600; }
    .demo-companies-header,.demo-companies-toolbar,.demo-companies-heading,.demo-company-name,
    .demo-company-categories,.demo-company-profile,.demo-company-strength { display:flex; align-items:center; gap:.5rem; }
    .demo-companies-header { justify-content:space-between; flex-wrap:wrap; }
    .demo-companies-heading { gap:.75rem; }
    .demo-companies-header .jds-button { height:1.625rem; min-height:1.625rem; padding-inline:.5rem; }
    .demo-companies-toolbar { flex-wrap:wrap; }
    .demo-companies-toolbar .jds-separator { height:1rem; align-self:center; }
    .demo-companies-toolbar .jds-search-field { width:11.625rem; max-width:100%; }
    .demo-companies-toolbar .jds-search-field__group { height:1.875rem; }
    .demo-companies-toolbar .jds-search-field__input { font-size:.75rem; }
    .demo-company-name { font-weight:500; }
    .demo-company-dot { flex:none; width:.5rem; height:.5rem; border-radius:50%; background:var(--demo-company-dot, var(--jds-success)); }
    .demo-company-categories,.demo-company-profile { gap:.25rem; }
    .demo-company-category { padding:.125rem .25rem; border-radius:.25rem; background:color-mix(in oklab, var(--demo-tag-color) 16%, var(--jds-surface)); color:color-mix(in oklab, var(--demo-tag-color) 74%, var(--jds-foreground)); font-size:.6875rem; line-height:1; font-weight:500; }
    .demo-company-muted,.demo-company-extra,.demo-company-profile,.demo-company-strength { color:var(--jds-muted); }
    .demo-company-strength { gap:.375rem; }
    .demo-company-strength > span { flex:none; width:.375rem; height:.375rem; border-radius:50%; background:currentColor; }
    .demo-company-strength[data-strength="Very strong"] { color:var(--jds-success); }
    .demo-company-strength[data-strength="Weak"] { color:var(--jds-warning); }
    .demo-company-strength[data-strength="Very weak"] { color:var(--jds-danger); }
    .demo-company-followers { font-variant-numeric:tabular-nums; }
    .demo-company-twitter { color:var(--jds-accent); }
    .demo-companies .jds-data-grid { --jds-data-grid-scroll-height:34.625rem; }
    .demo-companies .jds-checkbox { --jds-checkbox-size:.8125rem; --jds-checkbox-checkmark-size:.5rem; }
    .demo-companies .jds-table__column { padding-block:.5rem; font-size:.75rem; white-space:nowrap; }
    .demo-companies .jds-table__cell { height:2.5rem; padding-block:.375rem; font-size:.75rem; white-space:nowrap; }
    .demo-companies .jds-data-grid__footer { font-size:.75rem; }
</style>
<section class="demo-companies" aria-labelledby="companies-title">
    <header class="demo-companies-header">
        <div class="demo-companies-heading">
            <h3 id="companies-title">Companies</h3>
            <x-jds::dropdown>
                <x-jds::button variant="ghost" size="sm">
                    <span class="demo-company-dot" aria-hidden="true"></span><span data-company-view>All Companies</span>
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-linecap="round" aria-hidden="true"><path d="m3.5 4.5 2.5 2.5 2.5-2.5"/></svg>
                </x-jds::button>
                <x-jds::dropdown.popover>
                    <x-jds::dropdown.menu data-company-groups selection-mode="single" :default-selected-keys="['all']">
                        @foreach ($companyGroups as $group => $name)
                            <x-jds::dropdown.item :id="$group"><x-jds::label>{{ $name }}</x-jds::label><x-jds::dropdown.item-indicator /></x-jds::dropdown.item>
                        @endforeach
                    </x-jds::dropdown.menu>
                </x-jds::dropdown.popover>
            </x-jds::dropdown>
        </div>
        <div class="demo-companies-toolbar">
            <x-jds::button variant="ghost" size="sm" data-company-sort>
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" aria-hidden="true"><path d="M2 5h2m4 0h6M2 11h6m4 0h2"/><circle cx="6" cy="5" r="2"/><circle cx="10" cy="11" r="2"/></svg>
                Sort
            </x-jds::button>
            <x-jds::button variant="ghost" size="sm" aria-pressed="false" data-company-filter>
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round" aria-hidden="true"><path d="M3 4c0-2 10-2 10 0s-10 2-10 0Zm0 0c0 3 2.2 4 3.5 5v3l3 1V9C10.8 8 13 7 13 4"/></svg>
                Filter
            </x-jds::button>
            <x-jds::separator orientation="vertical" />
            <x-jds::search-field>
                <x-jds::search-field.group>
                    <x-jds::search-field.search-icon />
                    <x-jds::search-field.input aria-label="Search companies" placeholder="Search..." />
                    <x-jds::search-field.clear-button />
                </x-jds::search-field.group>
            </x-jds::search-field>
        </div>
    </header>
    <x-jds::data-grid id="company-grid" :columns="$columns" :rows="$rows" selection-mode="multiple"
        show-selection-checkboxes sticky-header aria-labelledby="companies-title" style="min-width:1100px">
        <x-slot:footer><span data-company-count>{{ count($rows) }} count</span></x-slot:footer>
    </x-jds::data-grid>
</section>
<script>
    (() => {
        const demo = document.currentScript.previousElementSibling;
        const grid = demo.querySelector('table');
        const filter = demo.querySelector('[data-company-filter]');
        const search = demo.querySelector('input[type="search"]');
        const groups = demo.querySelector('[data-company-groups]');
        const groupLabel = demo.querySelector('[data-company-view]');
        let selectedGroup = 'all';
        const updateRows = () => {
            const onlyContacted = filter.getAttribute('aria-pressed') === 'true';
            const query = search.value.trim().toLowerCase();
            grid.tBodies[0].querySelectorAll('[data-row-key]').forEach(row => {
                const company = row.querySelector('[data-company-group]');
                const matchesGroup = selectedGroup === 'all' || company.dataset.companyGroup === selectedGroup;
                const matchesContact = !onlyContacted || row.cells[4].textContent.trim() !== 'No contact';
                const matchesSearch = [company, row.cells[2], row.cells[3], row.cells[7]].some(
                    cell => cell.textContent.toLowerCase().includes(query),
                );
                row.hidden = !matchesGroup || !matchesContact || !matchesSearch;
            });
            demo.querySelector('[data-company-count]').textContent =
                grid.tBodies[0].querySelectorAll('[data-row-key]:not([hidden])').length + ' count';
        };
        search.addEventListener('input', updateRows);
        groups.addEventListener('selectionchange', event => {
            selectedGroup = event.detail.selectedKeys[0] ?? 'all';
            groupLabel.textContent = groups.querySelector(`[id="${selectedGroup}"] label`)?.textContent
                ?? groupLabel.textContent;
            updateRows();
        });
        filter.addEventListener('click', () => {
            filter.setAttribute('aria-pressed', filter.getAttribute('aria-pressed') !== 'true');
            updateRows();
        });
        demo.querySelector('[data-company-sort]').addEventListener('click', () => {
            grid.sortDescriptor = {column: 'followers', direction: grid.sortDescriptor?.direction === 'descending' ? 'ascending' : 'descending'};
        });
    })();
</script>

