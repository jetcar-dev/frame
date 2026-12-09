@php
    $variants = [
        ['default', 'tertiary', '기본 토스트', '팀에 초대받았습니다', 'Bob 님이 Frame 팀에 초대했습니다.', '닫기', 'tertiary'],
        ['accent', 'secondary', '강조 토스트', '크레딧이 2개 남았습니다', '크레딧을 더 받으려면 유료 요금제를 이용하세요.', '업그레이드', 'primary'],
        ['success', 'tertiary', '성공 토스트', '요금제가 업그레이드되었습니다', '팀 채팅을 계속 사용할 수 있습니다.', '결제 관리', 'primary'],
        ['warning', 'tertiary', '주의 토스트', '남은 크레딧이 없습니다', '계속하려면 유료 요금제로 업그레이드하세요.', '업그레이드', 'primary'],
        ['danger', 'danger-soft', '오류 토스트', '저장 공간이 가득 찼습니다', '파일을 삭제해 공간을 확보하세요. 긴 설명의 줄바꿈도 확인할 수 있습니다.', '삭제', 'danger'],
    ];
@endphp
<x-jds::toast.provider id="variant-toasts">
    <template data-toast-icon="team">
        <svg data-slot="toast-default-icon" aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round">
            <circle cx="6" cy="5" r="2.25" /><path d="M2 13v-1.5A2.5 2.5 0 0 1 4.5 9h3A2.5 2.5 0 0 1 10 11.5V13M11 3a2 2 0 0 1 0 4m.5 2a2.5 2.5 0 0 1 2.5 2.5V13" />
        </svg>
    </template>
    <template data-toast-icon="drive">
        <svg data-slot="toast-default-icon" aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 8.5 4 3h8l2 5.5m-12 0h12v4.25H2zM5 10.65h.1m2.15 0h.1" />
        </svg>
    </template>
</x-jds::toast.provider>
<div class="toast-variant-example">
    @foreach ($variants as [$variant, $buttonVariant, $label, $title, $description, $action, $actionVariant])
        <x-jds::button size="sm" :variant="$buttonVariant" :data-kind="$variant" :data-toast-show="$title"
            :data-toast-options="json_encode([
                'provider' => 'variant-toasts', 'variant' => $variant, 'description' => $description,
                'action' => ['label' => $action, 'variant' => $actionVariant, 'dismiss' => true],
                ...match ($variant) { 'default' => ['indicator' => 'team'], 'danger' => ['indicator' => 'drive'], default => [] },
            ])">{{ $label }}</x-jds::button>
    @endforeach
</div>
<style>
    .toast-variant-example { display: flex; flex-wrap: wrap; justify-content: center; gap: 1rem; }
    .toast-variant-example [data-kind="success"] { color: var(--jds-success-soft-foreground); }
    .toast-variant-example [data-kind="warning"] { color: var(--jds-warning-soft-foreground); }
    #variant-toasts .jds-toast--success .jds-toast__action { background: var(--jds-success); color: var(--jds-success-foreground); }
    #variant-toasts .jds-toast--warning .jds-toast__action { background: var(--jds-warning); color: var(--jds-warning-foreground); }
</style>
