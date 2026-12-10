@php
    $sections = ['Overview', 'Installation', 'Quick start', 'Configuration', 'API reference', 'Troubleshooting'];
    $delays = [['Instant', 0, 0], ['Default (200/300)', 200, 300], ['Slow (600/500)', 600, 500]];
@endphp
<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: .75rem clamp(.75rem, 5vw, 3rem);">
    @foreach ($delays as [$label, $open, $close])
        <div style="display: grid; justify-items: center; gap: .75rem; color: var(--jds-muted); font-size: .75rem;">
            <span>{{ $label }}</span>
            <x-jds::floating-toc :open-delay="$open" :close-delay="$close">
                <x-jds::floating-toc.trigger :aria-label="$label.' 목차'">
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
    @endforeach
</div>

<script>
    document.currentScript.previousElementSibling.addEventListener('click', (event) => {
        const item = event.target.closest('[data-slot="floating-toc-item"]:not(:disabled)');
        if (!item) return;
        const toc = item.closest('[data-slot="floating-toc"]');
        const items = [...toc.querySelectorAll('[data-slot="floating-toc-item"]')];
        const bars = [...toc.querySelectorAll('[data-slot="floating-toc-bar"]')];
        const selected = items.indexOf(item);
        for (const [index, entry] of items.entries()) {
            if (index === selected) entry.dataset.active = bars[index].dataset.active = 'true';
            else { delete entry.dataset.active; delete bars[index].dataset.active; }
        }
    });
</script>
