@php
    $chapters = ['Introduction', 'Architecture', 'Components', 'State Management', 'Routing', 'Data Fetching',
        'Authentication', 'Authorization', 'Testing', 'Performance', 'Deployment', 'Monitoring', 'Error Handling',
        'Logging', 'Caching', 'Security', 'Accessibility', 'Internationalization', 'Theming', 'Animation'];
    $entries = collect($chapters)->flatMap(function ($chapter, $index) {
        $items = [[$chapter, 1, $index]];
        foreach (range(1, 2 + $index % 3) as $part) {
            $items[] = [$chapter.' — Part '.$part, 2, $index];
            if ($part % 2 === 1) {
                $items[] = ['Implementation details', 3, $index];
            }
        }
        return $items;
    });
@endphp

<x-jds::floating-toc id="virtualized-floating-toc" trigger-mode="press">
    <x-jds::floating-toc.trigger aria-label="112개 항목 목차">
        @foreach ($chapters as $index => $chapter)
            <x-jds::floating-toc.bar :active="$index === 0" />
        @endforeach
    </x-jds::floating-toc.trigger>
    <x-jds::floating-toc.content aria-label="긴 문서 목차" style="width: 18rem; padding: 0;">
        <span style="display: block; padding: .625rem .75rem .25rem; color: var(--jds-muted); font-size: .625rem; font-weight: 600; line-height: 1.5; letter-spacing: .05em;">Contents ({{ $entries->count() }} items)</span>
        <div role="listbox" aria-label="섹션 선택" tabindex="0" data-virtual-scroll
            style="position: relative; box-sizing: border-box; height: min(20rem, 70vh); padding-inline: .375rem; overflow: auto; overscroll-behavior: contain; scrollbar-width: var(--jds-scrollbar-width); scrollbar-color: var(--jds-scrollbar-color);">
            <div data-virtual-rows style="position: relative; height: {{ $entries->count() * 32 }}px;"></div>
        </div>
        <template data-virtual-template>
            @foreach ($entries as $index => [$label, $level, $chapter])
                <x-jds::floating-toc.item role="option" tabindex="-1" :level="$level"
                    :id="'virtualized-section-'.$index" :aria-posinset="$index + 1" :aria-setsize="$entries->count()"
                    :data-chapter="$chapter" :data-index="$index"
                    style="position: absolute; top: {{ $index * 32 }}px; height: 32px;">{{ $label }}</x-jds::floating-toc.item>
            @endforeach
        </template>
    </x-jds::floating-toc.content>
</x-jds::floating-toc>

<script>
    (() => {
        const toc = document.getElementById('virtualized-floating-toc');
        const scroll = toc.querySelector('[data-virtual-scroll]');
        const rows = toc.querySelector('[data-virtual-rows]');
        const options = [...toc.querySelector('[data-virtual-template]').content.children];
        const bars = [...toc.querySelectorAll('[data-slot="floating-toc-bar"]')];
        const rowHeight = 32;
        let selected = 0, focused = 0;
        function draw() {
            const start = Math.max(0, Math.floor(scroll.scrollTop / rowHeight) - 2);
            const end = Math.min(options.length, Math.ceil((scroll.scrollTop + scroll.clientHeight) / rowHeight) + 2);
            const keyboardFocus = scroll.matches(':focus-visible');
            const visible = options.slice(start, end).map((template) => {
                const row = template.cloneNode(true);
                const active = Number(row.dataset.index) === selected;
                row.setAttribute('aria-selected', String(active));
                if (active) row.dataset.active = 'true';
                if (keyboardFocus && Number(row.dataset.index) === focused) {
                    row.dataset.focused = row.dataset.focusVisible = 'true';
                }
                return row;
            });
            rows.replaceChildren(...visible);
            if (focused >= start && focused < end) scroll.setAttribute('aria-activedescendant', options[focused].id);
            else scroll.removeAttribute('aria-activedescendant');
        }
        function choose(index) {
            selected = focused = index;
            for (const [number, bar] of bars.entries()) {
                if (number === Number(options[index].dataset.chapter)) bar.dataset.active = 'true';
                else delete bar.dataset.active;
            }
            draw();
        }
        scroll.addEventListener('scroll', draw);
        scroll.addEventListener('focus', draw);
        scroll.addEventListener('blur', draw);
        new ResizeObserver(draw).observe(scroll);
        rows.addEventListener('pointerdown', (event) => {
            if (event.pointerType === 'mouse' && event.target.closest('[role="option"]')) event.preventDefault();
        });
        rows.addEventListener('click', (event) => {
            const row = event.target.closest('[role="option"]');
            if (row) { choose(Number(row.dataset.index)); scroll.focus({preventScroll: true}); }
        });
        scroll.addEventListener('keydown', (event) => {
            switch (event.key) {
                case 'ArrowUp': focused = Math.max(0, focused - 1); break;
                case 'ArrowDown': focused = Math.min(options.length - 1, focused + 1); break;
                case 'Home': focused = 0; break;
                case 'End': focused = options.length - 1; break;
                case ' ':
                case 'Enter': event.preventDefault(); choose(focused); return;
                default: return;
            }
            event.preventDefault();
            const y = focused * rowHeight;
            if (y < scroll.scrollTop) scroll.scrollTop = y;
            else if (y + rowHeight > scroll.scrollTop + scroll.clientHeight) scroll.scrollTop = y + rowHeight - scroll.clientHeight;
            draw();
        });
    })();
</script>
