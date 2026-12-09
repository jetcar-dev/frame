<x-jds::toast.provider id="callback-toasts" />
<div id="toast-callback-demo" style="display:grid;gap:1.5rem;width:min(100%,42rem)">
    <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:1rem">
        <x-jds::button size="sm" variant="secondary" data-demo-toast="0">사용자 지정 시간 (3초)</x-jds::button>
        <x-jds::button size="sm" variant="secondary" data-demo-toast="1">사용자 지정 시간 (10초)</x-jds::button>
        <x-jds::button size="sm" variant="secondary" data-demo-toast="2">닫힘 콜백</x-jds::button>
        <x-jds::button size="sm" variant="secondary" data-demo-toast="3">계속 표시</x-jds::button>
    </div>
    <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem">
            <span style="font-size:.875rem;font-weight:500">닫힘 기록</span>
            <x-jds::button size="sm" variant="tertiary" data-clear-history hidden>비우기</x-jds::button>
        </div>
        <div data-history aria-live="polite" style="min-height:120px;border:1px solid var(--jds-border);background:var(--jds-surface);border-radius:var(--jds-radius);padding:1rem;font-size:.875rem">
            아직 닫힌 토스트가 없습니다.
        </div>
    </div>
</div>
<style>#toast-callback-demo [hidden] { display: none; }</style>
<script>
    const demo = document.getElementById('toast-callback-demo');
    const historyBox = demo.querySelector('[data-history]');
    const clearButton = demo.querySelector('[data-clear-history]');
    const notices = [
        ['파일을 저장했습니다', 3000], ['변경 사항을 저장했습니다', 10000],
        ['이벤트를 생성했습니다', 4000], ['중요 알림', 0],
    ];
    let records = [];
    function renderHistory() {
        historyBox.replaceChildren(...records.map(text => {
            const row = document.createElement('div');
            row.textContent = text;
            return row;
        }));
        if (!records.length) historyBox.textContent = '아직 닫힌 토스트가 없습니다.';
        clearButton.hidden = !records.length;
    }
    clearButton.addEventListener('click', () => { records = []; renderHistory(); });
    demo.addEventListener('click', event => {
        const button = event.target.closest('[data-demo-toast]');
        if (!button) return;
        const index = Number(button.dataset.demoToast);
        const [title, timeout] = notices[index];
        JdsToast(title, {
            provider: 'callback-toasts', timeout, variant: index === 2 ? 'success' : 'default',
            description: index === 3 ? '직접 닫을 때까지 표시합니다.' : '',
            onClose: ({reason}) => {
                records = [title + ' · ' + (reason === 'timeout' ? '자동 종료' : '닫힘') + ' (' + new Date().toLocaleTimeString() + ')', ...records].slice(0, 5);
                renderHistory();
            },
        });
    });
</script>
