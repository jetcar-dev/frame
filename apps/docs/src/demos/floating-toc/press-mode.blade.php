@php($sections = [
        ['Design principles', 1], ['Composability', 2], ['Accessibility first', 2],
        ['Getting started', 1], ['Installation', 2], ['Project setup', 2],
        ['Core components', 1], ['Layout primitives', 2], ['Interactive elements', 2], ['Buttons & actions', 3], ['Form controls', 3],
        ['Data display', 2], ['Tables', 3], ['Charts', 3],
        ['Theming', 1], ['Color tokens', 2], ['Dark mode', 2], ['Advanced patterns', 1], ['Changelog', 1],
    ])

<x-jds::floating-toc placement="left" trigger-mode="press">
    <x-jds::floating-toc.trigger>
        @foreach ($sections as $index => [$label, $level])
            <x-jds::floating-toc.bar :active="$index === 0" :level="$level" />
        @endforeach
    </x-jds::floating-toc.trigger>
    <x-jds::floating-toc.content>
        <span style="display: block; margin-bottom: .25rem; padding: .25rem .75rem; color: var(--jds-muted); font-size: .625rem; font-weight: 600; line-height: 1.5; letter-spacing: .05em;">Contents</span>
        @foreach ($sections as $index => [$label, $level])
            <x-jds::floating-toc.item :active="$index === 0" :level="$level">{{ $label }}</x-jds::floating-toc.item>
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
