<x-jds::toast.provider is-expanded aria-label="펼쳐진 알림" />
<x-jds::button id="show-toast-stack" size="sm" variant="secondary">토스트 3개 표시</x-jds::button>
<script>
    document.getElementById('show-toast-stack').addEventListener('click', () => {
        JdsToast('간단한 메시지');
        setTimeout(() => JdsToast.success('작업이 완료되었습니다'), 400);
        setTimeout(() => JdsToast.info('새 업데이트가 있습니다'), 800);
    });
</script>
