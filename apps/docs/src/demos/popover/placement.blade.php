<div class="popover-placements">
    <x-jds::popover class="popover-placements__top">
        <x-jds::button variant="tertiary" full-width>Top</x-jds::button>
        <x-jds::popover.content placement="top">
            <x-jds::popover.arrow />
            <x-jds::popover.dialog>
                <p style="margin:0">Top placement</p>
            </x-jds::popover.dialog>
        </x-jds::popover.content>
    </x-jds::popover>
    <x-jds::popover class="popover-placements__left">
        <x-jds::button variant="tertiary" full-width>Left</x-jds::button>
        <x-jds::popover.content placement="left">
            <x-jds::popover.arrow />
            <x-jds::popover.dialog>
                <p style="margin:0">Left placement</p>
            </x-jds::popover.dialog>
        </x-jds::popover.content>
    </x-jds::popover>
    <span class="popover-placements__hint">Click buttons</span>
    <x-jds::popover class="popover-placements__right">
        <x-jds::button variant="tertiary" full-width>Right</x-jds::button>
        <x-jds::popover.content placement="right">
            <x-jds::popover.arrow />
            <x-jds::popover.dialog>
                <p style="margin:0">Right placement</p>
            </x-jds::popover.dialog>
        </x-jds::popover.content>
    </x-jds::popover>
    <x-jds::popover class="popover-placements__bottom">
        <x-jds::button variant="tertiary" full-width>Bottom</x-jds::button>
        <x-jds::popover.content placement="bottom">
            <x-jds::popover.arrow />
            <x-jds::popover.dialog>
                <p style="margin:0">Bottom placement</p>
            </x-jds::popover.dialog>
        </x-jds::popover.content>
    </x-jds::popover>
</div>

<style>
    .popover-placements {
        display: grid;
        grid-template-areas: ". top ." "left hint right" ". bottom .";
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: center;
        gap: 16px;
    }

    .popover-placements__top { grid-area: top; }
    .popover-placements__left { grid-area: left; }
    .popover-placements__right { grid-area: right; }
    .popover-placements__bottom { grid-area: bottom; }
    .popover-placements__hint {
        grid-area: hint;
        color: var(--jds-muted);
        font-size: 14px;
        text-align: center;
    }

    @media (width < 40rem) {
        .popover-placements {
            grid-template-areas: "top" "left" "right" "bottom";
            grid-template-columns: minmax(0, 1fr);
            justify-items: center;
            width: min(100%, 16rem);
            gap: 8px;
        }

        .popover-placements__left { justify-self: end; }
        .popover-placements__right { justify-self: start; }
        .popover-placements__hint { display: none; }
    }
</style>
