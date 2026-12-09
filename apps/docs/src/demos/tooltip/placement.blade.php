<div class="tooltip-placement-demo">
    @foreach (['', 'top', '', 'left', 'label', 'right', '', 'bottom', ''] as $placement)
        @if ($placement === 'label')
            <span>버튼에 올려보세요</span>
        @elseif ($placement === '')
            <div></div>
        @else
            <x-jds::tooltip :delay="0">
                <x-jds::button variant="tertiary" style="width:100%">{{ ucfirst($placement) }}</x-jds::button>
                <x-jds::tooltip.content :$placement show-arrow>
                    <x-jds::tooltip.arrow />
                    {{ ucfirst($placement) }} 방향
                </x-jds::tooltip.content>
            </x-jds::tooltip>
        @endif
    @endforeach
</div>
<style>
    .tooltip-placement-demo {
        display: grid;
        width: min(100%, 21rem);
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: center;
        gap: 1rem;
        text-align: center;
    }
    .tooltip-placement-demo > span:not([data-slot]) { font-size: .875rem; color: var(--jds-muted); }
</style>
