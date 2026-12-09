<div style="display:flex;align-items:center;gap:1.5rem">
    <x-jds::tooltip :delay="0">
        <x-jds::tooltip.trigger aria-label="Jane Doe의 아바타">
            <x-jds::avatar size="sm">
                <x-jds::avatar.image src="/images/avatar/portrait-2.webp" alt="Jane Doe" />
                <x-jds::avatar.fallback>JD</x-jds::avatar.fallback>
            </x-jds::avatar>
        </x-jds::tooltip.trigger>
        <x-jds::tooltip.content show-arrow>
            <x-jds::tooltip.arrow />
            <div style="padding-block:.25rem"><strong>Jane Doe</strong><p style="color:var(--jds-muted)">jane@example.com</p></div>
        </x-jds::tooltip.content>
    </x-jds::tooltip>
    <x-jds::tooltip :delay="0">
        <x-jds::tooltip.trigger aria-label="접속 상태">
            <x-jds::chip color="success">
                <svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true"><circle cx="6" cy="6" r="5" fill="currentColor"/><path d="m3.7 6 1.55 1.6 2.9-3.05" fill="none" stroke="var(--jds-surface)" stroke-linecap="round"/></svg>
                <x-jds::chip.label>온라인</x-jds::chip.label>
            </x-jds::chip>
        </x-jds::tooltip.trigger>
        <x-jds::tooltip.content>
            <div style="display:flex;gap:.375rem;align-items:center"><span aria-hidden="true" style="width:.5rem;height:.5rem;background:var(--jds-success);border-radius:50%"></span> Jane 님이 접속 중입니다</div>
        </x-jds::tooltip.content>
    </x-jds::tooltip>
    <x-jds::tooltip :delay="0">
        <x-jds::tooltip.trigger aria-label="도움말" style="display:grid;place-items:center;border-radius:50%;padding:.5rem;background:var(--jds-accent-soft);color:var(--jds-accent-soft-foreground)">
            <svg viewBox="0 0 16 16" width="16" height="16" fill="none" stroke="currentColor" aria-hidden="true">
                <circle cx="8" cy="8" r="6.2" stroke-width="1.4"/><path d="M6.3 6.2a1.7 1.7 0 0 1 3.4 0c0 1.25-1.7 1.25-1.7 2.5m0 1.65v.15" stroke-linecap="round" stroke-width="1.4"/>
            </svg>
        </x-jds::tooltip.trigger>
        <x-jds::tooltip.content show-arrow>
            <x-jds::tooltip.arrow />
            <div style="padding:.375rem .25rem"><strong>도움말</strong><p style="font-size:.875rem;color:var(--jds-muted)">이 기능에 관한 자세한 정보를 표시합니다.</p></div>
        </x-jds::tooltip.content>
    </x-jds::tooltip>
</div>
