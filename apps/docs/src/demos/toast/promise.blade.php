<x-jds::toast.provider id="promise-toasts" />
<div id="toast-async-demo" style="display:grid;gap:1.5rem;text-align:center">
    <div>
        <div style="font-size:.875rem;font-weight:500">Promise 사용</div>
        <p style="font-size:.75rem;color:var(--jds-muted);margin:.25rem 0 .75rem">로딩, 성공, 실패 상태가 자동으로 전환됩니다.</p>
        <div style="display:flex;flex-wrap:wrap;gap:.75rem;justify-content:center">
            <x-jds::button size="sm" variant="secondary" data-job="upload">파일 업로드</x-jds::button>
            <x-jds::button size="sm" variant="secondary" data-job="event">이벤트 생성 (실패)</x-jds::button>
            <x-jds::button size="sm" variant="secondary" data-job="save">저장 (임의 결과)</x-jds::button>
            <x-jds::button size="sm" variant="secondary" data-job="user">사용자 조회</x-jds::button>
        </div>
    </div>
    <div>
        <div style="font-size:.875rem;font-weight:500">로딩 상태 직접 제어</div>
        <p style="font-size:.75rem;color:var(--jds-muted);margin:.25rem 0 .75rem">같은 토스트의 내용을 바꿉니다.</p>
        <div style="display:flex;flex-wrap:wrap;gap:.75rem;justify-content:center">
            <x-jds::button size="sm" variant="secondary" data-manual="upload">업로드 로딩</x-jds::button>
            <x-jds::button size="sm" variant="secondary" data-manual="payment">결제 처리</x-jds::button>
            <x-jds::button size="sm" variant="secondary" data-manual="failure">로딩 후 오류</x-jds::button>
        </div>
    </div>
</div>
<script>
    const jobs = {
        upload: ['파일 업로드 중…', 'document.pdf (1024KB) 업로드 완료'],
        event: ['이벤트 생성 중…', null, '네트워크 오류입니다. 다시 시도해 주세요.'],
        save: ['저장 중…', '42개 항목을 저장했습니다', '저장하지 못했습니다.'],
        user: ['사용자 조회 중…', 'John Doe 님, 다시 오신 것을 환영합니다!'],
    };
    const manual = {
        upload: ['파일 업로드 중…', '파일 업로드 완료', 'success', 3000],
        payment: ['결제 처리 중…', '결제 처리 완료', 'success', 2500],
        failure: ['저장 중…', '저장하지 못했습니다', 'danger', 2000],
    };
    document.getElementById('toast-async-demo').addEventListener('click', event => {
        const button = event.target.closest('button');
        if (button?.dataset.job) {
            const {job} = button.dataset;
            const [loading, success, error] = jobs[job];
            const task = new Promise((resolve, reject) => setTimeout(() => {
                if (!success || (job === 'save' && Math.random() <= .5)) reject(new Error(error));
                else resolve(success);
            }, 2000));
            JdsToast.promise(task, {provider: 'promise-toasts', loading, success: result => result, error: cause => cause.message});
        } else if (button?.dataset.manual) {
            const [loading, title, variant, delay] = manual[button.dataset.manual];
            const id = JdsToast(loading, {provider: 'promise-toasts', isLoading: true, timeout: 0});
            setTimeout(() => JdsToast.update(id, title, {isLoading: false, variant, timeout: 4000}), delay);
        }
    });
</script>
