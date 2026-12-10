@php($sections = [
    ['Design principles', 1], ['Composability', 2], ['Accessibility first', 2],
    ['Getting started', 1], ['Installation', 2], ['Project setup', 2],
    ['Core components', 1], ['Layout primitives', 2], ['Interactive elements', 2], ['Buttons & actions', 3], ['Form controls', 3],
    ['Data display', 2], ['Tables', 3], ['Charts', 3],
    ['Theming', 1], ['Color tokens', 2], ['Dark mode', 2], ['Advanced patterns', 1], ['Changelog', 1],
])

<style>
    .press-page-toc h3[data-active] { color: var(--jds-accent); }
</style>
<x-jds::card id="press-page-toc" variant="outline" class="press-page-toc"
    style="width: min(100%, 40rem); height: 32.5rem; padding: 0; border-radius: .75rem; overflow: hidden;">
    <article aria-label="Frame 가이드" tabindex="0"
        style="box-sizing: border-box; height: 100%; overflow: auto; overscroll-behavior: contain; padding: 2rem 2rem 2rem 4rem;">
        @foreach ($sections as $index => [$title, $level])
            @continue($level !== 1)
            <section style="margin-bottom: {{ $loop->last ? '0' : '2.5rem' }};">
                <h3 data-section="{{ $index }}" @if ($index === 6) data-active @endif
                    style="margin: 0; font-size: 1rem; font-weight: 600;">{{ $title }}</h3>
                <p style="margin: .5rem 0 0; font-size: .875rem; line-height: 1.625; color: var(--jds-muted);">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
            </section>
        @endforeach
    </article>
    <x-jds::floating-toc placement="left" trigger-mode="press"
        style="position: absolute; inset-inline-start: .75rem; top: 50%; transform: translateY(-50%);">
        <x-jds::floating-toc.trigger>
            @foreach ($sections as $index => [$title, $level])
                <x-jds::floating-toc.bar :active="$index === 6" :level="$level" />
            @endforeach
        </x-jds::floating-toc.trigger>
        <x-jds::floating-toc.content>
            <span style="display: block; margin-bottom: .25rem; padding: .25rem .75rem; color: var(--jds-muted); font-size: .625rem; font-weight: 600; line-height: 1.5; letter-spacing: .05em;">Contents</span>
            @foreach ($sections as $index => [$title, $level])
                <x-jds::floating-toc.item :active="$index === 6" :level="$level">{{ $title }}</x-jds::floating-toc.item>
            @endforeach
        </x-jds::floating-toc.content>
    </x-jds::floating-toc>
</x-jds::card>
<script>
    (() => {
        const page = document.getElementById('press-page-toc');
        const items = [...page.querySelectorAll('[data-slot="floating-toc-item"]')];
        const bars = [...page.querySelectorAll('[data-slot="floating-toc-bar"]')];
        page.addEventListener('click', event => {
            const selected = items.indexOf(event.target.closest('[data-slot="floating-toc-item"]'));
            if (selected < 0) return;
            for (const [index, item] of items.entries()) {
                if (index === selected) item.dataset.active = bars[index].dataset.active = 'true';
                else {
                    delete item.dataset.active;
                    delete bars[index].dataset.active;
                }
            }
            page.querySelectorAll('[data-section]').forEach(heading => {
                heading.toggleAttribute('data-active', Number(heading.dataset.section) === selected);
            });
        });
    })();
</script>
