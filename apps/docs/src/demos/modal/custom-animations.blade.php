<style>
    @media (prefers-reduced-motion: no-preference) {
        .kinematic-motion { --demo-enter-duration: 400ms; --demo-enter-ease: cubic-bezier(.16, 1, .3, 1); --demo-exit-ease: cubic-bezier(.7, 0, .84, 0); }
        .fluid-motion { --demo-enter-duration: 500ms; --demo-enter-ease: cubic-bezier(.25, 1, .5, 1); --demo-exit-ease: cubic-bezier(.5, 0, .75, 0); }

        .jds-overlay:not([data-overlay-reduced]) :is(.kinematic-motion, .fluid-motion)[data-entering] {
            animation-duration: var(--demo-enter-duration);
            animation-timing-function: var(--demo-enter-ease);
        }
        .jds-overlay:not([data-overlay-reduced]) :is(.kinematic-motion, .fluid-motion)[data-exiting] {
            animation-duration: 200ms;
            animation-timing-function: var(--demo-exit-ease);
        }
        .jds-overlay:not([data-overlay-reduced]) .jds-modal__container.kinematic-motion[data-entering] { animation-name: kinematic-modal-enter; }
        .jds-overlay:not([data-overlay-reduced]) .jds-modal__container.kinematic-motion[data-exiting] { animation-name: kinematic-modal-exit; }
        .jds-overlay:not([data-overlay-reduced]) .jds-modal__container.fluid-motion[data-entering] { animation-name: fluid-modal-enter; }
        .jds-overlay:not([data-overlay-reduced]) .jds-modal__container.fluid-motion[data-exiting] { animation-name: fluid-modal-exit; }

        @keyframes kinematic-modal-enter { from { opacity: 0; scale: .95; } to { opacity: 1; scale: 1; } }
        @keyframes kinematic-modal-exit { from { opacity: 1; scale: 1; } to { opacity: 0; scale: .95; } }
        @keyframes fluid-modal-enter { from { opacity: 0; translate: 0 1rem; } to { opacity: 1; translate: 0 0; } }
        @keyframes fluid-modal-exit { from { opacity: 1; translate: 0 0; } to { opacity: 0; translate: 0 .5rem; } }
    }

    @media (min-width: 40rem) {
        .motion-example-dialog { max-width: 360px; }
    }
</style>

<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem;">
    @foreach ([
        ['kinematic-motion', '탄성 확대', 'Kinematic Scale', '작게 나타난 대화상자가 빠르게 확대된 뒤 제 크기에 부드럽게 안착합니다.', 'M10 2l1.8 5.8L18 10l-6.2 2.2L10 18l-1.8-5.8L2 10l6.2-2.2L10 2Z'],
        ['fluid-motion', '슬라이드', 'Fluid Slide', '대화상자가 아래에서 올라오며 자연스럽게 속도를 줄입니다.', 'M4 16h12M10 13V4m-4 4 4-4 4 4'],
    ] as [$class, $label, $name, $description, $path])
        <x-jds::modal>
            <x-jds::button variant="secondary">{{ $label }}</x-jds::button>
            <x-jds::modal.backdrop :class="$class">
                <x-jds::modal.container :class="$class">
                    <x-jds::modal.dialog class="motion-example-dialog">
                        <x-jds::modal.close-trigger />
                        <x-jds::modal.header>
                            <x-jds::modal.icon aria-hidden="true" style="background: var(--jds-default); color: var(--jds-foreground);">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="{{ $path }}" />
                                </svg>
                            </x-jds::modal.icon>
                            <x-jds::modal.heading>{{ $name }}</x-jds::modal.heading>
                        </x-jds::modal.header>
                        <x-jds::modal.body><p>{{ $description }}</p></x-jds::modal.body>
                        <x-jds::modal.footer>
                            <x-jds::button slot="close" variant="tertiary">닫기</x-jds::button>
                            <x-jds::button slot="close">다시 시도</x-jds::button>
                        </x-jds::modal.footer>
                    </x-jds::modal.dialog>
                </x-jds::modal.container>
            </x-jds::modal.backdrop>
        </x-jds::modal>
    @endforeach
</div>
