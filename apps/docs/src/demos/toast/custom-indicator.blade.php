<x-jds::toast.provider>
    <template data-toast-icon="star">
        <svg data-slot="toast-default-icon" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round" aria-hidden="true">
            <path d="m8 1.5 2 4.2 4.6.7-3.3 3.2.8 4.6L8 12l-4.1 2.2.8-4.6-3.3-3.2L6 5.7z" />
        </svg>
    </template>
</x-jds::toast.provider>
<x-jds::button size="sm" variant="secondary" data-toast-show="사용자 정의 아이콘"
    :data-toast-options="json_encode(['indicator' => 'star'])">사용자 정의 아이콘</x-jds::button>
