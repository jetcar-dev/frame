<x-jds::cell-select id="icon-library" name="icon-library" default-value="solar" variant="default" style="width: min(100%, 15.75rem);">
    <x-jds::cell-select.trigger>
        <x-jds::cell-select.label>Icons</x-jds::cell-select.label>
        <x-jds::cell-select.value>
            <span style="display: inline-flex; align-items: center; gap: .375rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="M14.3601 4.07866L15.2869 3.15178C16.8226 1.61607 19.3125 1.61607 20.8482 3.15178C22.3839 4.68748 22.3839 7.17735 20.8482 8.71306L19.9213 9.63993M14.3601 4.07866C14.3601 4.07866 14.4759 6.04828 16.2138 7.78618C17.9517 9.52407 19.9213 9.63993 19.9213 9.63993M19.9213 9.63993L11.4001 18.1612C10.8229 18.7383 10.5344 19.0269 10.2162 19.2751C9.84082 19.5679 9.43469 19.8189 9.00498 20.0237C8.6407 20.1973 8.25352 20.3263 7.47918 20.5844L4.19792 21.6782L3.39584 21.9456C3.01478 22.0726 2.59466 21.9734 2.31063 21.6894C2.0266 21.4053 1.92743 20.9852 2.05445 20.6042L2.32181 19.8021L3.41556 16.5208C3.67368 15.7465 3.80273 15.3593 3.97634 14.995C4.18114 14.5653 4.43213 14.1592 4.7249 13.7838C4.97308 13.4656 5.26166 13.1771 5.83882 12.5999L14.3601 4.07866M4.19792 21.6782L2.32181 19.8021"/></svg>
                <span data-select-text></span>
            </span>
        </x-jds::cell-select.value>
        <x-jds::cell-select.indicator></x-jds::cell-select.indicator>
    </x-jds::cell-select.trigger>
    <x-jds::cell-select.popover>
        <x-jds::list-box>
            <x-jds::list-box.item value="solar" text-value="Solar">
                Solar
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="heroicons" text-value="Heroicons">
                Heroicons
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
            <x-jds::list-box.item value="lucide" text-value="Lucide">
                Lucide
                <x-jds::list-box.item-indicator />
            </x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::cell-select.popover>
</x-jds::cell-select>
