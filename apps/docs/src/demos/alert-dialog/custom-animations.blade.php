{{-- Sparkles and Arrow Up From Line icons from Gravity UI Icons 2.23.1. See NOTICE. --}}
@php
    $examples = [
        ['scale', 'Kinematic Scale', 'The panel grows from 95% of its size with spring-like easing and shrinks as it fades out.'],
        ['slide', 'Fluid Slide', 'The panel slides up from below and fades in. It moves slightly down as it fades out.'],
    ];
@endphp

<div style="display:flex; flex-wrap:wrap; gap:16px">
    @foreach ($examples as [$motion, $name, $description])
        <x-jds::alert-dialog>
            <x-jds::button variant="secondary">{{ $name }}</x-jds::button>
            <x-jds::alert-dialog.backdrop class="demo-alert-animation demo-alert-animation-{{ $motion }}">
                <x-jds::alert-dialog.container class="demo-alert-animated-container">
                    <x-jds::alert-dialog.dialog class="demo-alert-width">
                        <x-jds::alert-dialog.close-trigger />
                        <x-jds::alert-dialog.header>
                            <x-jds::alert-dialog.icon status="accent">
                                @if ($motion === 'scale')
                                    <svg viewBox="0 0 16 16" width="20" height="20" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M13 10a.75.75 0 0 1 .725.556 2.37 2.37 0 0 0 1.72 1.72.75.75 0 0 1 0 1.449 2.37 2.37 0 0 0-1.72 1.72.75.75 0 0 1-1.45 0 2.37 2.37 0 0 0-1.72-1.72.75.75 0 0 1 0-1.45 2.37 2.37 0 0 0 1.72-1.72l.043-.117A.75.75 0 0 1 13 10M7 0a1.5 1.5 0 0 1 1.48 1.253c.242 1.455.696 2.364 1.3 2.968.603.603 1.512 1.057 2.967 1.3a1.5 1.5 0 0 1 0 2.958c-1.455.243-2.364.697-2.968 1.3-.603.604-1.057 1.513-1.3 2.968a1.5 1.5 0 0 1-2.958 0c-.243-1.455-.697-2.364-1.3-2.968-.604-.603-1.513-1.057-2.968-1.3a1.5 1.5 0 0 1 0-2.958c1.455-.243 2.364-.697 2.968-1.3.603-.604 1.057-1.513 1.3-2.968l.028-.133A1.5 1.5 0 0 1 7 0m0 1.5C6.45 4.8 4.8 6.45 1.5 7c3.3.55 4.95 2.2 5.5 5.5.55-3.3 2.2-4.95 5.5-5.5C9.2 6.45 7.55 4.8 7 1.5" /></svg>
                                @else
                                    <svg viewBox="0 0 16 16" width="20" height="20" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M7.47 1.22a.75.75 0 0 1 1.06 0l2.5 2.5a.75.75 0 1 1-1.06 1.06L8.75 3.56v7.69a.75.75 0 0 1-1.5 0V3.56L6.03 4.78a.75.75 0 0 1-1.06-1.06zM1.75 13.5a.75.75 0 0 0 0 1.5h12.5a.75.75 0 0 0 0-1.5z" /></svg>
                                @endif
                            </x-jds::alert-dialog.icon>
                            <x-jds::alert-dialog.heading>{{ $name }} Animation</x-jds::alert-dialog.heading>
                        </x-jds::alert-dialog.header>
                        <x-jds::alert-dialog.body>
                            <p style="margin-top:4px">{{ $description }}</p>
                        </x-jds::alert-dialog.body>
                        <x-jds::alert-dialog.footer>
                            <x-jds::button slot="close" variant="tertiary">Close</x-jds::button>
                            <x-jds::button slot="close">Try Again</x-jds::button>
                        </x-jds::alert-dialog.footer>
                    </x-jds::alert-dialog.dialog>
                </x-jds::alert-dialog.container>
            </x-jds::alert-dialog.backdrop>
        </x-jds::alert-dialog>
    @endforeach
</div>

<style>
    @media (min-width: 40rem) {
        .demo-alert-width { max-width: 400px; }
    }
    .demo-alert-animation-scale {
        --demo-alert-enter: demo-alert-scale-in;
        --demo-alert-exit: demo-alert-scale-out;
        --demo-alert-duration: 400ms;
        --demo-alert-in-ease: cubic-bezier(.16, 1, .3, 1);
        --demo-alert-out-ease: cubic-bezier(.7, 0, .84, 0);
    }
    .demo-alert-animation-slide {
        --demo-alert-enter: demo-alert-slide-in;
        --demo-alert-exit: demo-alert-slide-out;
        --demo-alert-duration: 500ms;
        --demo-alert-in-ease: cubic-bezier(.25, 1, .5, 1);
        --demo-alert-out-ease: cubic-bezier(.5, 0, .75, 0);
    }
    @media (prefers-reduced-motion: no-preference) {
        .demo-alert-animation:not([data-overlay-reduced] *)[data-entering] {
            animation: demo-alert-fade-in var(--demo-alert-duration) var(--demo-alert-in-ease);
        }
        .demo-alert-animation:not([data-overlay-reduced] *)[data-exiting] {
            animation: demo-alert-fade-out 200ms var(--demo-alert-out-ease);
        }
        .demo-alert-animation:not([data-overlay-reduced] *) .demo-alert-animated-container[data-entering] {
            animation: var(--demo-alert-enter) var(--demo-alert-duration) var(--demo-alert-in-ease) both;
        }
        .demo-alert-animation:not([data-overlay-reduced] *) .demo-alert-animated-container[data-exiting] {
            animation: var(--demo-alert-exit) 200ms var(--demo-alert-out-ease) both;
        }
    }
    @keyframes demo-alert-fade-in { from { opacity: 0; } }
    @keyframes demo-alert-fade-out { to { opacity: 0; } }
    @keyframes demo-alert-scale-in { from { opacity: 0; scale: .95; } }
    @keyframes demo-alert-scale-out { to { opacity: 0; scale: .95; } }
    @keyframes demo-alert-slide-in { from { opacity: 0; translate: 0 16px; } }
    @keyframes demo-alert-slide-out { to { opacity: 0; translate: 0 8px; } }
</style>
