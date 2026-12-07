<x-jds::toast.provider />
<div style="display:flex;flex-wrap:wrap;justify-content:center;gap:1rem">
    @foreach ([
        ['default', '기본', '간단한 메시지'],
        ['success', '성공', '작업이 완료되었습니다'],
        ['accent', '정보', '새 업데이트가 있습니다'],
        ['warning', '주의', '설정을 확인해 주세요'],
        ['danger', '오류', '문제가 발생했습니다'],
    ] as [$variant, $label, $title])
        <x-jds::button size="sm" variant="secondary" :data-toast-show="$title"
            :data-toast-options="json_encode(['variant' => $variant])">{{ $label }}</x-jds::button>
    @endforeach
</div>
