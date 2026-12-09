<div style="display:flex;align-items:center;flex-wrap:wrap;gap:1.5rem">
    <x-jds::loader variant="sparkle">
        <x-jds::loader.indicator />
        <x-jds::loader.label><span class="loader-shimmer">생각 중</span></x-jds::loader.label>
    </x-jds::loader>
    <x-jds::loader color="current">
        <x-jds::loader.indicator viewBox="0 0 24 24">
            <path fill="currentColor" d="M12 2 14.8 9.2 22 12l-7.2 2.8L12 22l-2.8-7.2L2 12l7.2-2.8z" />
        </x-jds::loader.indicator>
        <x-jds::loader.label>사용자 정의 모양</x-jds::loader.label>
    </x-jds::loader>
</div>
<style>
    .loader-shimmer {
        background:linear-gradient(100deg,var(--jds-muted) 34%,var(--jds-foreground) 50%,var(--jds-muted) 66%);
        background-size:240% 100%;
        background-clip:text;
        color:transparent;
        animation:loader-label-shimmer 1.8s linear infinite;
    }
    @keyframes loader-label-shimmer { from { background-position:120% 0; } to { background-position:-120% 0; } }
    @media (prefers-reduced-motion:reduce) {
        .loader-shimmer { animation:none; background:none; color:inherit; }
    }
</style>
