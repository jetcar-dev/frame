<div style="display:flex;align-items:center;gap:1rem">
    <x-jds::tooltip :delay="0">
        <x-jds::button variant="secondary">마우스를 올려보세요</x-jds::button>
        <x-jds::tooltip.content as="span" data-custom="foo">툴팁입니다</x-jds::tooltip.content>
    </x-jds::tooltip>
    <x-jds::tooltip :delay="0">
        <x-jds::button is-icon-only variant="tertiary" aria-label="추가 정보">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" aria-hidden="true">
                <circle cx="8" cy="8" r="6.2" stroke-width="1.4" />
                <path d="M8 7.5v3.25" stroke-linecap="round" stroke-width="1.5" />
                <circle cx="8" cy="5" r=".8" fill="currentColor" stroke="none" />
            </svg>
        </x-jds::button>
        <x-jds::tooltip.content as="span" data-custom="foo">추가 정보</x-jds::tooltip.content>
    </x-jds::tooltip>
</div>
