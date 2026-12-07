<div style="display:flex;align-items:center;gap:1rem">
    <x-jds::tooltip :delay="0">
        <x-jds::button variant="secondary">화살표</x-jds::button>
        <x-jds::tooltip.content show-arrow>
            <x-jds::tooltip.arrow />
            화살표가 있는 툴팁
        </x-jds::tooltip.content>
    </x-jds::tooltip>
    <x-jds::tooltip :delay="0">
        <x-jds::button>간격 변경</x-jds::button>
        <x-jds::tooltip.content show-arrow :offset="12">
            <x-jds::tooltip.arrow />
            트리거와의 간격을 조절합니다
        </x-jds::tooltip.content>
    </x-jds::tooltip>
</div>
