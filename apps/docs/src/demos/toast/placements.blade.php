@php($placements = ['top start', 'top', 'top end', 'bottom start', 'bottom', 'bottom end'])
<div id="toast-placement-demo" style="display:flex;flex-wrap:wrap;justify-content:center;gap:.5rem;max-width:20rem">
    @foreach ($placements as $placement)
        @php($id = 'toast-'.str_replace(' ', '-', $placement))
        <x-jds::toast.provider :id="$id" :placement="$placement" :aria-label="'알림: '.$placement" />
        <x-jds::button size="sm" variant="secondary" :data-toast-placement="$placement">{{ $placement }}</x-jds::button>
    @endforeach
</div>
<script>
    document.getElementById('toast-placement-demo').addEventListener('click', event => {
        const button = event.target.closest('[data-toast-placement]');
        if (!button) return;

        JdsToast('이벤트가 생성되었습니다', {
            placement: button.dataset.toastPlacement,
            description: '새 이벤트를 일정에 추가했습니다.',
        });
    });
</script>
