<x-jds::toast.provider id="notification-queue" :max-visible-toasts="2" aria-label="일반 알림" />
<x-jds::toast.provider id="error-queue" placement="bottom start" :max-visible-toasts="3" aria-label="오류 알림" />
<x-jds::toast.provider id="success-queue" placement="bottom end" :max-visible-toasts="1" aria-label="성공 알림" />
<div style="display:flex;flex-wrap:wrap;justify-content:center;gap:1rem">
    <x-jds::button size="sm" variant="secondary" data-toast-show="새 알림"
        :data-toast-options="json_encode(['provider' => 'notification-queue', 'description' => '새 메시지가 있습니다.'])">일반 알림 추가 (최대 2개)</x-jds::button>
    <x-jds::button size="sm" variant="danger-soft" data-toast-show="오류가 발생했습니다"
        :data-toast-options="json_encode(['provider' => 'error-queue', 'variant' => 'danger', 'description' => '변경 사항을 저장하지 못했습니다.'])">오류 알림 추가 (최대 3개)</x-jds::button>
    <x-jds::button size="sm" variant="secondary" style="color:var(--jds-success-soft-foreground)" data-toast-show="성공했습니다"
        :data-toast-options="json_encode(['provider' => 'success-queue', 'variant' => 'success', 'description' => '작업을 완료했습니다.'])">성공 알림 추가 (최대 1개)</x-jds::button>
</div>
