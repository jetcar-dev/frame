@php
    $render = fn ($source, $row) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render($source, $row));
    $columns = [
        ['id'=>'name', 'header'=>'Feature', 'isRowHeader'=>true, 'minWidth'=>260,
            'cell'=>fn ($row) => $render('<div class="demo-feature-title"><span data-feature-title>{{ $name }}</span>
                <x-jds::button size="sm" variant="ghost" is-icon-only aria-label="Edit title" data-feature-edit><svg width="12" height="12" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M11.423 1A3.577 3.577 0 0 1 15 4.577c0 .27-.108.53-.3.722l-.528.529-1.971 1.971-5.059 5.059a3 3 0 0 1-1.533.82l-2.638.528a1 1 0 0 1-1.177-1.177l.528-2.638a3 3 0 0 1 .82-1.533l5.059-5.059 2.5-2.5c.191-.191.451-.299.722-.299m-2.31 4.009-4.91 4.91a1.5 1.5 0 0 0-.41.766l-.38 1.903 1.902-.38a1.5 1.5 0 0 0 .767-.41l4.91-4.91a2.08 2.08 0 0 0-1.88-1.88m3.098.658a3.6 3.6 0 0 0-1.878-1.879l1.28-1.28c.995.09 1.788.884 1.878 1.88z" clip-rule="evenodd"/></svg></x-jds::button>
                <div class="demo-feature-editor" hidden><x-jds::input :value="$name" aria-label="Edit title" data-feature-name />
                    <x-jds::button size="sm" variant="ghost" is-icon-only aria-label="Save" data-feature-save><svg width="12" height="12" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m3 8 3 3 7-7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></x-jds::button>
                    <x-jds::button size="sm" variant="ghost" is-icon-only aria-label="Cancel" data-feature-cancel><svg width="12" height="12" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 4 8 8M12 4l-8 8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></x-jds::button>
                </div></div>', $row)],
        ['id'=>'priority', 'header'=>'Priority', 'minWidth'=>150,
            'cell'=>fn ($row) => $render('<x-jds::inline-select :default-value="$priority" aria-label="Priority" data-feature-priority>
                <x-jds::inline-select.trigger><x-jds::inline-select.value><x-jds::chip variant="soft" size="sm" :color="$color"><x-jds::chip.label data-select-text>{{ $priority }}</x-jds::chip.label></x-jds::chip></x-jds::inline-select.value><x-jds::inline-select.indicator /></x-jds::inline-select.trigger>
                <x-jds::inline-select.popover><x-jds::list-box>
                    @foreach (["High"=>"danger", "Medium"=>"warning", "Low"=>"default"] as $option=>$optionColor)<x-jds::list-box.item :value="$option"><x-jds::chip variant="soft" size="sm" :color="$optionColor"><x-jds::chip.label>{{ $option }}</x-jds::chip.label></x-jds::chip><x-jds::list-box.item-indicator /></x-jds::list-box.item>@endforeach
                </x-jds::list-box></x-jds::inline-select.popover>
            </x-jds::inline-select>', $row + ['color'=>['High'=>'danger','Medium'=>'warning','Low'=>'default'][$row['priority']]])],
        ['id'=>'points', 'header'=>'Story Points', 'minWidth'=>120, 'align'=>'center',
            'cell'=>fn ($row) => $render('<x-jds::number-stepper size="sm" :default-value="$points" :min-value="1" :max-value="21" aria-label="{{ $name }} Story Points" data-feature-points />', $row)],
        ['id'=>'enabled','header'=>'Enabled','minWidth'=>100,'align'=>'center',
            'cell'=>fn ($row) => $render('<x-jds::switch :checked="$enabled" aria-label="{{ $name }} Enabled" data-feature-enabled />', $row)],
    ];
    $rows = array_map(fn ($row, $id) => array_combine(['name','priority','points','enabled'], $row) + ['id'=>$id], [
        ['Dark mode','High',8,true],['CSV export','Medium',3,true],['Keyboard shortcuts','Low',5,false],
        ['Two-factor auth','High',13,true],['Bulk import','Medium',8,false],['Audit log','High',5,true],
        ['Webhooks','Low',3,false],['Custom branding','Medium',8,true],
    ], range(1, 8));
@endphp
<style>
    .demo-features { display:grid; gap:.75rem; width:100%; max-width:48rem; min-width:0; }
    .demo-features h3,.demo-features p { margin:0; }
    .demo-features p { margin-block-start:.25rem; color:var(--jds-muted); font-size:.875rem; }
    .demo-features h3 { font-size:1.25rem; font-weight:700; line-height:1.75rem; }
    .demo-feature-title,.demo-feature-editor { display:flex; align-items:center; gap:.375rem; }
    .demo-feature-title > [data-feature-title] { font-size:.875rem; font-weight:500; }
    .demo-feature-title > [data-feature-edit] { opacity:0; }
    .demo-feature-title:is(:hover,:focus-within) > [data-feature-edit] { opacity:1; }
    .demo-feature-editor { gap:.25rem; }
    .demo-feature-editor[hidden],.demo-feature-title > [hidden] { display:none; }
    .demo-feature-editor .jds-input { width:180px; height:1.75rem; min-height:1.75rem; font-size:.875rem; }
    .demo-features output { display:flex; gap:1rem; color:var(--jds-muted); font-size:.875rem; line-height:1.25rem; }
</style>
<section id="feature-flags" class="demo-features" aria-labelledby="feature-flags-title">
    <header>
        <h3 id="feature-flags-title">Feature Flags</h3>
        <p>Edit titles, change priorities, adjust story points, and toggle features inline.</p>
    </header>
    <x-jds::data-grid :columns="$columns" :rows="$rows" aria-labelledby="feature-flags-title" style="min-width:630px" />
    <output><span data-feature-count>5 of 8 enabled</span><span data-feature-total>Total effort: 53 pts</span></output>
</section>
<script type="module">
    const features = document.getElementById('feature-flags');
    const priorityColors = {High:'danger', Medium:'warning', Low:'default'};
    function summarize() {
        const switches = [...features.querySelectorAll('[data-feature-enabled]')];
        const selected = switches.filter(item => item.querySelector('input').checked).length;
        const points = [...features.querySelectorAll('[data-feature-points]')].reduce((sum, stepper) => sum + Number(stepper.querySelector('input').value), 0);
        features.querySelector('[data-feature-count]').textContent = `${selected} of ${switches.length} enabled`;
        features.querySelector('[data-feature-total]').textContent = `Total effort: ${points} pts`;
        for (const select of features.querySelectorAll('[data-feature-priority]')) {
            const chip = select.querySelector('[data-jds-select-value-content] .jds-chip');
            if (!chip) continue;
            chip.classList.remove('jds-chip--danger', 'jds-chip--warning', 'jds-chip--default');
            chip.classList.add(`jds-chip--${priorityColors[select.value]}`);
        }
    }
    function finishEditing(group, save) {
        const input = group.querySelector('input');
        const title = group.querySelector('[data-feature-title]');
        if (save && input.value.trim()) title.textContent = input.value.trim();
        input.value = title.textContent;
        group.querySelector('.demo-feature-editor').hidden = true;
        title.hidden = false;
        const edit = group.querySelector('[data-feature-edit]');
        edit.hidden = false;
        edit.focus();
    }
    features.addEventListener('click', event => {
        const group = event.target.closest('.demo-feature-title');
        if (!group) return;
        if (event.target.closest('[data-feature-edit]')) {
            group.querySelector('[data-feature-title]').hidden = true;
            group.querySelector('[data-feature-edit]').hidden = true;
            group.querySelector('.demo-feature-editor').hidden = false;
            group.querySelector('input').focus();
        } else if (event.target.closest('[data-feature-save]')) finishEditing(group, true);
        else if (event.target.closest('[data-feature-cancel]')) finishEditing(group, false);
    });
    features.addEventListener('keydown', event => {
        if (!event.target.matches('[data-feature-name]') || !['Enter', 'Escape'].includes(event.key)) return;
        event.preventDefault();
        event.stopPropagation();
        finishEditing(event.target.closest('.demo-feature-title'), event.key === 'Enter');
    });
    features.addEventListener('change', summarize);
    features.addEventListener('input', summarize);
    if (document.readyState === 'complete') summarize();
    else window.addEventListener('load', summarize, {once:true});
</script>
