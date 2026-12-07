<x-jds::toast.provider>
    <template data-toast-icon="team">
        <svg data-slot="toast-default-icon" aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round">
            <circle cx="6" cy="5" r="2.25" /><path d="M2 13v-1.5A2.5 2.5 0 0 1 4.5 9h3A2.5 2.5 0 0 1 10 11.5V13M11 3a2 2 0 0 1 0 4m.5 2a2.5 2.5 0 0 1 2.5 2.5V13" />
        </svg>
    </template>
</x-jds::toast.provider>

<x-jds::button size="sm" variant="secondary" data-toast-show="팀에 초대받았습니다"
    :data-toast-options="json_encode([
        'description' => 'Bob 님이 HeroUI 팀에 초대했습니다.',
        'indicator' => 'team',
        'action' => ['label' => '닫기', 'variant' => 'tertiary', 'dismiss' => true],
    ])">
    토스트 표시
</x-jds::button>
