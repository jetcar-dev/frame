@php($sections = ['Overview', 'Installation', 'Quick start', 'Configuration', 'API reference', 'Troubleshooting'])

<div>
    <div style="display: flex; align-items: center; gap: .75rem; margin-bottom: 1.5rem;">
        <x-jds::button id="floating-toc-toggle" size="sm" variant="outline" aria-controls="controlled-floating-toc" aria-expanded="false">Open TOC</x-jds::button>
        <output style="display: inline-block; width: 6rem; font-size: .875rem; color: var(--jds-muted);">State: <strong id="floating-toc-status">closed</strong></output>
    </div>
    <x-jds::floating-toc id="controlled-floating-toc" :is-open="false">
        <x-jds::floating-toc.trigger>
            @foreach ($sections as $index => $label)
                <x-jds::floating-toc.bar :active="$index === 0" />
            @endforeach
        </x-jds::floating-toc.trigger>
        <x-jds::floating-toc.content>
            @foreach ($sections as $index => $label)
                <x-jds::floating-toc.item :active="$index === 0">{{ $label }}</x-jds::floating-toc.item>
            @endforeach
        </x-jds::floating-toc.content>
    </x-jds::floating-toc>
</div>

<script>
    (() => {
        const toc = document.getElementById('controlled-floating-toc');
        const toggle = document.getElementById('floating-toc-toggle');
        const status = document.getElementById('floating-toc-status');
        function setOpen(open) {
            toc.isOpen = open;
            toggle.setAttribute('aria-expanded', String(toc.isOpen));
            toggle.textContent = open ? 'Close TOC' : 'Open TOC';
            status.textContent = open ? 'open' : 'closed';
        }
        toc.addEventListener('openchange', (event) => {
            if (event.target === toc) setOpen(event.detail);
        });
        toggle.addEventListener('click', () => setOpen(!toc.isOpen));
        toc.addEventListener('click', (event) => {
            const item = event.target.closest('[data-slot="floating-toc-item"]:not(:disabled)');
            if (!item) return;
            const items = [...toc.querySelectorAll('[data-slot="floating-toc-item"]')];
            const bars = [...toc.querySelectorAll('[data-slot="floating-toc-bar"]')];
            const selected = items.indexOf(item);
            for (const [index, entry] of items.entries()) {
                if (index === selected) entry.dataset.active = bars[index].dataset.active = 'true';
                else { delete entry.dataset.active; delete bars[index].dataset.active; }
            }
        });
    })();
</script>
