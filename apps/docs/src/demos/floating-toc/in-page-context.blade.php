@php($sections = [
    ['Introduction', 'Read this guide to get started with the Frame component library, set up your application, and work through more advanced patterns.'],
    ['Getting Started', 'Install the package with Composer and add components to a Blade view. Frame connects the styles and browser modules when the page renders.'],
    ['API Reference', 'Look up the props, slots, and browser events available for each component. Arrange the parts to suit the screen you are building.'],
    ['Examples', 'Try the examples for forms, data displays, and navigation. Copy the Blade markup into your project when you find a pattern that fits.'],
    ['FAQ', 'Review answers about switching themes, using the keyboard, and integrating the library into an existing Laravel application.'],
])

<style>
    .page-toc:has([data-target="outline-intro-0"][data-active]) #outline-intro-0,
    .page-toc:has([data-target="outline-intro-1"][data-active]) #outline-intro-1,
    .page-toc:has([data-target="outline-intro-2"][data-active]) #outline-intro-2,
    .page-toc:has([data-target="outline-intro-3"][data-active]) #outline-intro-3,
    .page-toc:has([data-target="outline-intro-4"][data-active]) #outline-intro-4 {
        color: var(--jds-accent);
    }
</style>
<x-jds::card variant="outline" class="page-toc" style="width: min(100%, 40rem); height: 26.25rem; padding: 0; border-radius: .75rem; overflow: hidden;">
    <article id="in-page-context-scroller" aria-label="Frame 가이드" tabindex="0"
        style="box-sizing: border-box; height: 100%; overflow: auto; overscroll-behavior: contain; padding: 2rem 4rem 2rem 2rem; scroll-padding-top: 2rem;">
        @foreach ($sections as $index => [$title, $description])
            <section style="{{ $loop->last ? 'min-height: 22.25rem' : 'margin-bottom: 2.5rem' }};">
                <h3 id="outline-intro-{{ $index }}" tabindex="-1" style="margin: 0; font-size: 1rem; font-weight: 600;">{{ $title }}</h3>
                <p style="margin: .5rem 0 0; font-size: .875rem; line-height: 1.625; color: var(--jds-muted);">{{ $description }}</p>
            </section>
        @endforeach
    </article>
    <x-jds::floating-toc scroll-container="in-page-context-scroller"
        style="position: absolute; inset-inline-end: .75rem; top: 50%; transform: translateY(-50%);">
        <x-jds::floating-toc.trigger>
            @foreach ($sections as $index => [$title])
                <x-jds::floating-toc.bar :active="$index === 0" :target="'outline-intro-'.$index" />
            @endforeach
        </x-jds::floating-toc.trigger>
        <x-jds::floating-toc.content>
            @foreach ($sections as $index => [$title])
                <x-jds::floating-toc.item :active="$index === 0" :href="'#outline-intro-'.$index">{{ $title }}</x-jds::floating-toc.item>
            @endforeach
        </x-jds::floating-toc.content>
    </x-jds::floating-toc>
</x-jds::card>
