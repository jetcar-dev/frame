<div style="display:flex;flex-direction:column;gap:2rem;width:420px;max-width:100%;font-size:.875rem;line-height:1.25rem">
    <div style="display:flex;align-items:center;gap:.75rem;color:var(--jds-muted)">
        <span>Dots</span><x-jds::chat-loader.dots />
    </div>
    <div style="display:flex;align-items:center;gap:.75rem;color:var(--jds-muted)">
        <span>Pulse</span><x-jds::chat-loader.pulse />
    </div>
    <div style="display:flex;align-items:center;gap:.75rem;color:var(--jds-muted)">
        <span>Spinner</span><x-jds::chat-loader.spinner />
    </div>
    <x-jds::chat-loader.skeleton label="응답을 불러오는 중" />
</div>
