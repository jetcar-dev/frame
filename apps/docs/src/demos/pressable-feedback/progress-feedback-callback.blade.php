<div id="progress-feedback-demo" style="display:grid; gap:.75rem">
    <x-jds::pressable-feedback class="jds-button jds-button--outline jds-button--md" style="border-radius:calc(var(--jds-radius) + 4px); justify-content:center">
        진행 시작
        <x-jds::pressable-feedback.progress-feedback style="background:var(--jds-accent); color:var(--jds-accent-foreground)">진행 시작</x-jds::pressable-feedback.progress-feedback>
    </x-jds::pressable-feedback>
    <p aria-live="polite" style="font-size:.75rem; color:var(--jds-muted)">완료 횟수: <output>0</output></p>
</div>
<script>
    const demo = document.getElementById('progress-feedback-demo');
    const output = demo.querySelector('output');
    demo.addEventListener('progresscomplete', () => { output.value = Number(output.value) + 1; });
    demo.addEventListener('progressreset', () => { demo.dataset.feedback = 'idle'; });
</script>
