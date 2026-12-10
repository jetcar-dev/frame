<button type="button" style="position:relative; overflow:hidden; display:flex; align-items:center; gap:.75rem; width:min(100%,28rem); padding:.75rem; border-radius:.75rem; background:var(--jds-surface); color:var(--jds-foreground); box-shadow:var(--jds-surface-shadow); text-align:start">
    <span aria-hidden="true" style="display:grid; place-items:center; width:2rem; height:2rem; border-radius:.5rem; background:var(--jds-surface-tertiary)">◎</span>
    <span style="display:grid; flex:1; font-size:.875rem">
        <strong>프로필</strong>
        <span style="font-size:.75rem; color:var(--jds-muted)">개인 정보를 업데이트합니다.</span>
    </span>
    <span aria-hidden="true">›</span>
    <x-jds::pressable-feedback.highlight />
</button>
