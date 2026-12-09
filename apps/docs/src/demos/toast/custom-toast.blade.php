<x-jds::toast.provider id="custom-toasts">
    <template id="custom-toast">
        <x-jds::toast class="custom-toast">
            <x-jds::toast.content>
                <div class="custom-toast__row">
                    <x-jds::toast.indicator />
                    <div><x-jds::toast.title /><x-jds::toast.description /></div>
                </div>
            </x-jds::toast.content>
            <x-jds::toast.close-button />
        </x-jds::toast>
    </template>
</x-jds::toast.provider>
<x-jds::button size="sm" variant="secondary" data-toast-show="사용자 정의 레이아웃"
    :data-toast-options="json_encode(['provider' => 'custom-toasts', 'template' => 'custom-toast', 'description' => 'Blade 하위 요소를 조합한 토스트입니다.'])">
    사용자 정의 토스트
</x-jds::button>
<style>
    .jds-toast.custom-toast { border: 1px solid var(--jds-border); border-radius: calc(var(--jds-radius) * 1.5); }
    .custom-toast__row { display: flex; align-items: center; gap: .5rem; padding-inline-end: 1.5rem; }
    .custom-toast__row :is(.jds-toast__indicator, .jds-toast__title) { color: var(--jds-accent-soft-foreground); }
    .jds-toast.custom-toast:not([data-exiting]) .jds-toast__close-button {
        inset-inline-end: .5rem; top: 50%; translate: 0 -50%; border: 0;
        background: transparent; opacity: 1; pointer-events: auto;
    }
    .custom-toast [data-slot="close-button-icon"] { width: 1rem; height: 1rem; }
</style>
