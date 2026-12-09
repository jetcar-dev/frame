<form id="attachment-form" enctype="multipart/form-data" style="width: min(100%, 30rem);">
    <x-jds::drop-zone id="form-attachments" name="attachments[]" multiple required accept=".pdf,image/*" :max-size="5242880"
        label="첨부 파일" description="이미지·PDF, 파일당 최대 5 MB. 파일을 하나 이상 선택하세요." button-label="파일 선택" />
    <div style="display: flex; gap: .5rem; margin-top: 1rem;">
        <x-jds::button type="submit" size="sm">제출 값 확인</x-jds::button>
        <x-jds::button type="reset" variant="secondary" size="sm">초기화</x-jds::button>
    </div>
    <p id="form-result" role="status" style="font-size: .875rem;"></p>
</form>
<script>
    const form = document.getElementById('attachment-form');
    const output = document.getElementById('form-result');
    form.onsubmit = event => {
        event.preventDefault();
        const data = new FormData(form);
        output.textContent = data.getAll('attachments[]').map(file => `${file.name} (${file.size} bytes)`).join(', ');
    };
    form.onreset = () => { output.textContent = ''; };
</script>
