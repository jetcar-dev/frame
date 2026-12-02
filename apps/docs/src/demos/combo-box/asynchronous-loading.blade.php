<x-jds::combo-box style="width: min(100%, 16rem);" id="character-search" data-manual-filter allows-empty-collection>
    <x-jds::label>Pick a Character</x-jds::label>
    <x-jds::combo-box.input-group>
        <x-jds::input placeholder="Star Wars characters..." />
        <x-jds::combo-box.trigger />
    </x-jds::combo-box.input-group>
    <x-jds::combo-box.popover>
        <x-jds::list-box></x-jds::list-box>
        <x-jds::combo-box.empty-state>No results found</x-jds::combo-box.empty-state>
    </x-jds::combo-box.popover>
</x-jds::combo-box>

<template id="character-option">
    <x-jds::list-box.item value="character">
        <span data-option-name></span>
        <x-jds::list-box.item-indicator />
    </x-jds::list-box.item>
</template>

<script>
    const combo = document.getElementById('character-search');
    const list = combo.querySelector('[role="listbox"]');
    const optionTemplate = document.getElementById('character-option');
    const names = [
        'Luke Skywalker', 'C-3PO', 'R2-D2', 'Darth Vader', 'Leia Organa',
        'Owen Lars', 'Beru Whitesun Lars', 'R5-D4', 'Biggs Darklighter', 'Obi-Wan Kenobi',
    ];
    let timer;

    function loadOptions(query) {
        clearTimeout(timer);
        list.setAttribute('aria-busy', 'true');
        timer = setTimeout(() => {
            const options = names.filter(name => name.toLowerCase().includes(query.toLowerCase())).map(name => {
                const option = optionTemplate.content.firstElementChild.cloneNode(true);
                option.dataset.key = name;
                option.dataset.textValue = name;
                option.querySelector('[data-option-name]').textContent = name;
                return option;
            });
            list.replaceChildren(...options);
            list.removeAttribute('aria-busy');
        }, 200);
    }

    combo.addEventListener('filterchange', event => loadOptions(event.detail));
    loadOptions('');
</script>
