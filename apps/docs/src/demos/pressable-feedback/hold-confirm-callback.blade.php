<div id="hold-confirm-demo" style="display:grid; gap:.75rem">
    <x-jds::pressable-feedback class="jds-button jds-button--outline jds-button--md" style="border-radius:calc(var(--jds-radius) + 4px); justify-content:center">
        길게 눌러 확인
        <x-jds::pressable-feedback.hold-confirm style="background:var(--jds-danger); color:var(--jds-danger-foreground)">길게 눌러 확인</x-jds::pressable-feedback.hold-confirm>
    </x-jds::pressable-feedback>
    <p aria-live="polite" style="font-size:.75rem; color:var(--jds-muted)">완료 횟수: <output>0</output></p>
</div>
<script>
    const demo = document.getElementById('hold-confirm-demo');
    const output = demo.querySelector('output');
    demo.addEventListener('holdconfirm', () => { output.value = Number(output.value) + 1; });
</script>
