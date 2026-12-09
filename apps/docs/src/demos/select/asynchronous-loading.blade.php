<x-jds::select id="async-select" placeholder="Select a Pokemon" style="width: min(100%, 16rem);">
    <x-jds::label>Pick a Pokemon</x-jds::label>
    <x-jds::select.trigger>
        <x-jds::select.value />
        <x-jds::select.indicator />
    </x-jds::select.trigger>
    <x-jds::select.popover>
        <x-jds::list-box>
            <div class="pokemon-loading" data-load-more>
                <div role="status" hidden>
                    <x-jds::spinner size="sm" aria-hidden="true" />
                    <span>Loading more...</span>
                </div>
            </div>
        </x-jds::list-box>
    </x-jds::select.popover>
</x-jds::select>

<template id="pokemon-option">
    <x-jds::list-box.item value="pokemon">
        <span data-option-name></span>
        <x-jds::list-box.item-indicator />
    </x-jds::list-box.item>
</template>

<style>
    .pokemon-loading [role="status"]:not([hidden]) {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .5rem;
        color: var(--jds-muted);
        font-size: .875rem;
    }
</style>

<script>
    const select = document.getElementById('async-select');
    const more = select.querySelector('[data-load-more]');
    const status = more.querySelector('[role="status"]');
    const popover = select.querySelector('[data-slot="select-popover"]');
    const optionTemplate = document.getElementById('pokemon-option');
    const pages = [
        ['bulbasaur', 'ivysaur', 'venusaur', 'charmander', 'charmeleon', 'charizard', 'squirtle', 'wartortle', 'blastoise', 'caterpie'],
        ['metapod', 'butterfree', 'weedle', 'kakuna', 'beedrill', 'pidgey', 'pidgeotto', 'pidgeot', 'rattata', 'raticate'],
    ];
    let nextPage = 0;

    const observer = new IntersectionObserver(([entry]) => {
        if (!entry.isIntersecting || !select.isOpen || !status.hidden || nextPage >= pages.length) return;
        status.hidden = false;
        status.closest('[role="listbox"]').setAttribute('aria-busy', 'true');

        setTimeout(() => {
            const options = pages[nextPage++].map(name => {
                const item = optionTemplate.content.firstElementChild.cloneNode(true);
                item.dataset.key = name;
                item.dataset.textValue = name;
                item.querySelector('[data-option-name]').textContent = name;
                return item;
            });
            const list = more.closest('[role="listbox"]');
            more.before(...options);
            list.removeAttribute('aria-busy');
            status.hidden = true;
            if (nextPage === pages.length) {
                observer.disconnect();
                more.remove();
            }
        }, 350);
    }, {root: popover});

    select.addEventListener('openchange', () => {
        if (select.isOpen && nextPage < pages.length) observer.observe(more);
        else observer.unobserve(more);
    });
</script>
