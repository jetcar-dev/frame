<div style="width: min(100%, 36rem); display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1rem;">
    @for ($index = 0; $index < 3; $index++)
        <x-jds::skeleton style="height: 6rem; border-radius: calc(var(--jds-radius) * 1.5);" />
    @endfor
</div>
