<div style="display:grid; gap:.75rem">
    <p style="font-size:.75rem; color:var(--jds-muted)">자동 초기화를 끄면 완료된 오버레이가 제자리에 남습니다.</p>
    <div style="display:flex; flex-wrap:wrap; gap:.5rem; align-items:center">
        <x-jds::button variant="outline" style="position:relative; overflow:hidden">
            Delete
            <x-jds::pressable-feedback.progress-feedback :auto-reset="false" style="background:var(--jds-danger); color:var(--jds-danger-foreground)">Delete</x-jds::pressable-feedback.progress-feedback>
        </x-jds::button>
        <x-jds::button variant="outline" style="position:relative; overflow:hidden">
            Submit
            <x-jds::pressable-feedback.progress-feedback :auto-reset="false" style="background:var(--jds-accent); color:var(--jds-accent-foreground)">Submit</x-jds::pressable-feedback.progress-feedback>
        </x-jds::button>
    </div>
</div>
