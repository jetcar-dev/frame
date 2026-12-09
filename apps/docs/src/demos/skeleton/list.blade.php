<div style="width: min(100%, 24rem); display: grid; gap: 1rem;">
    @for ($index = 0; $index < 3; $index++)
        <div style="display: flex; align-items: center; gap: .75rem;">
            <x-jds::skeleton style="width: 2.5rem; height: 2.5rem; flex-shrink: 0; border-radius: var(--jds-radius);" />
            <div style="flex: 1; display: grid; gap: .5rem;">
                <x-jds::skeleton style="height: .75rem;" />
                <x-jds::skeleton style="width: 80%; height: .75rem;" />
            </div>
        </div>
    @endfor
</div>
