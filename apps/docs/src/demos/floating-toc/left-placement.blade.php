@php($sections = ['Overview', 'Installation', 'Quick start', 'Configuration', 'API reference', 'Troubleshooting'])

<x-jds::floating-toc placement="left">
    <x-jds::floating-toc.trigger>
        @foreach ($sections as $index => $label)
            <x-jds::floating-toc.bar :active="$index === 0" />
        @endforeach
    </x-jds::floating-toc.trigger>
    <x-jds::floating-toc.content placement="right">
        @foreach ($sections as $index => $label)
            <x-jds::floating-toc.item :active="$index === 0">{{ $label }}</x-jds::floating-toc.item>
        @endforeach
    </x-jds::floating-toc.content>
</x-jds::floating-toc>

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
