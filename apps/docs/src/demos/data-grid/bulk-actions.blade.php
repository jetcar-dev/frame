@php
    $render = fn ($source, $data) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render($source, $data));
    $columns = [
        ['id'=>'employee','header'=>'Employee','isRowHeader'=>true,
            'cell'=>fn ($row) => $render('<span class="demo-staff-person">
                <x-jds::avatar size="sm"><x-jds::avatar.fallback>{{ $initials }}</x-jds::avatar.fallback></x-jds::avatar>
                <span><strong>{{ $employee }}</strong><small>{{ $email }}</small></span>
            </span>', $row)],
        ['id'=>'department','header'=>'Department'],['id'=>'status','header'=>'Status',
            'cell'=>fn ($row) => $render('<x-jds::chip :color="$color" size="sm" variant="soft">{{ $status }}</x-jds::chip>',
                $row + ['color'=>['Active'=>'success','Pending'=>'warning','Inactive'=>'default'][$row['status']]])],
        ['id'=>'joined','header'=>'Joined'],
    ];
    $rows = array_map(static function ($data, $id) {
        [$employee, $department, $status, $joined] = $data;
        $email = strtolower(str_replace([" ","'"], [".",""], $employee)).'@company.com';
        $initials = implode('', array_map(fn ($word) => $word[0], explode(' ', $employee)));
        return compact('id','employee','department','status','joined','email','initials');
    }, [
        ['Amara Okafor','Support','Pending','Jun 27, 2024'], ['Elena Rodriguez','HR','Active','Jan 28, 2024'],
        ["James O'Brien",'Finance','Active','Apr 14, 2024'], ['Luca Bianchi','Engineering','Active','Jul 25, 2024'],
        ['Marcus Chen','Design','Pending','Feb 3, 2024'], ['Priya Patel','HR','Active','Mar 4, 2024'],
        ['Yuki Tanaka','Product','Inactive','May 8, 2024'],
    ], range(1, 7));
@endphp

<style>
    .demo-staff { position:relative; width:100%; max-width:64rem; min-width:0; }
    .demo-staff-person { display:flex; align-items:center; gap:.75rem; white-space:nowrap; }
    .demo-staff-person > span:last-child { display:grid; }
    .demo-staff-person strong { font-weight:500; }
    .demo-staff-person small { color:var(--jds-muted); font-size:.75rem; line-height:1rem; }
    .demo-staff [data-slot="action-bar"] { position:absolute; inset-block-end:1rem; }
</style>
<div class="demo-staff">
    <x-jds::data-grid id="staff-grid" :columns="$columns" :rows="$rows" selection-mode="multiple"
        show-selection-checkboxes aria-label="Employees" style="min-width:580px" />
    <x-jds::action-bar id="staff-actions" for="staff-grid" aria-label="Employee bulk actions">
        <x-jds::action-bar.prefix><x-jds::action-bar.selection-count /></x-jds::action-bar.prefix>
        <x-jds::action-bar.content>
            <x-jds::button variant="ghost" size="sm" data-staff-copy>Copy email</x-jds::button>
            <x-jds::button variant="danger-soft" size="sm" data-staff-remove>Remove</x-jds::button>
        </x-jds::action-bar.content>
        <x-jds::action-bar.suffix><x-jds::action-bar.close-button aria-label="선택 해제" /></x-jds::action-bar.suffix>
    </x-jds::action-bar>
</div>
<script>
    (() => {
        const demo = document.currentScript.previousElementSibling;
        const grid = demo.querySelector('table');
        const selected = () => [...grid.querySelectorAll('[data-row-key]')].filter(row => grid.selectedKeys.includes(row.dataset.rowKey));
        demo.querySelector('[data-staff-copy]').addEventListener('click', () => {
            navigator.clipboard.writeText(selected().map(row => row.querySelector('small').textContent).join(', '));
        });
        demo.querySelector('[data-staff-remove]').addEventListener('click', () => {
            selected().forEach(row => row.remove());
            grid.selectedKeys = [];
        });
    })();
</script>

