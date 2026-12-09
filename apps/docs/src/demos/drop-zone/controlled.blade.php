<div style="width: min(100%, 30rem);">
    <x-jds::drop-zone id="attachments" name="attachments[]" multiple accept="image/*,.pdf" :max-size="10485760"
        label="파일을 끌어다 놓으세요" description="이미지·PDF, 파일당 최대 10 MB" button-label="파일 선택" />
    <p id="attachment-status" role="status" style="margin: 1rem 0; font-size: .875rem;">선택한 파일이 없습니다.</p>
    <div style="display: flex; flex-wrap: wrap; gap: .5rem;">
        <x-jds::button id="half-upload" size="sm" variant="secondary">진행률 50%</x-jds::button>
        <x-jds::button id="finish-upload" size="sm" variant="secondary">완료</x-jds::button>
        <x-jds::button id="fail-upload" size="sm" variant="danger-soft">실패</x-jds::button>
        <x-jds::button id="clear-attachments" size="sm" variant="tertiary">비우기</x-jds::button>
    </div>
</div>
<script>
    const attachments = document.getElementById('attachments');
    const result = document.getElementById('attachment-status');

    attachments.onchange = () => {
        result.textContent = [...attachments.files].map(file => file.name).join(', ') || '선택한 파일이 없습니다.';
    };

    document.getElementById('half-upload').onclick = () => {
        attachments.items.forEach(item => { item.status = 'uploading'; item.progress = 50; });
    };
    document.getElementById('finish-upload').onclick = () => {
        attachments.items.forEach(item => { item.status = 'complete'; });
    };
    document.getElementById('fail-upload').onclick = () => {
        attachments.items.forEach(item => { item.error = '연결을 확인해 주세요.'; item.status = 'failed'; });
    };
    attachments.onretry = event => {
        event.detail.item.status = 'uploading';
        event.detail.item.progress = 0;
    };
    document.getElementById('clear-attachments').onclick = () => {
        attachments.value = '';
        result.textContent = '선택한 파일을 비웠습니다.';
    };
</script>
