<x-jds::context-menu id="controlled-context-menu" :open="false" style="width: min(100%, 20rem);">
    <p id="context-menu-state" role="status" style="margin: 0 0 1rem; color: var(--jds-muted); font-size: .875rem; line-height: 1.25rem;">Menu is closed</p>

    <x-jds::context-menu.trigger tabindex="0" style="display: grid; place-items: center; box-sizing: border-box; width: 100%; height: 12rem; padding: 1rem; border: 1px dashed var(--jds-border); border-radius: calc(var(--jds-radius) * 1.5); color: var(--jds-muted); font-size: .875rem; text-align: center; user-select: none;">
        Right-click here (controlled)
    </x-jds::context-menu.trigger>
    <x-jds::context-menu.popover>
        <x-jds::context-menu.menu aria-label="메뉴 동작">
            <x-jds::context-menu.item id="one">
                <x-jds::label>Action 1</x-jds::label>
            </x-jds::context-menu.item>
            <x-jds::context-menu.item id="two">
                <x-jds::label>Action 2</x-jds::label>
            </x-jds::context-menu.item>
            <x-jds::context-menu.item id="three">
                <x-jds::label>Action 3</x-jds::label>
            </x-jds::context-menu.item>
        </x-jds::context-menu.menu>
    </x-jds::context-menu.popover>
</x-jds::context-menu>

<script>
    (() => {
        const menu = document.getElementById('controlled-context-menu');
        const status = document.getElementById('context-menu-state');

        menu.addEventListener('openchange', ({detail}) => {
            menu.isOpen = detail.isOpen;
            status.textContent = menu.isOpen ? 'Menu is open' : 'Menu is closed';
        });
    })();
</script>
