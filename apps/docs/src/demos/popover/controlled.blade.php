<x-jds::popover id="controlled-popover" :is-open="false">
    <x-jds::button variant="secondary">Controlled Popover</x-jds::button>
    <x-jds::popover.content>
        <x-jds::popover.dialog>
            <x-jds::popover.heading>Controlled Popover</x-jds::popover.heading>
            <x-jds::button slot="close" variant="tertiary" size="sm">Close</x-jds::button>
        </x-jds::popover.dialog>
    </x-jds::popover.content>
</x-jds::popover>

<script>
    const popover = document.getElementById('controlled-popover');
    popover.addEventListener('openchange', event => {
        if (event.target === popover) popover.isOpen = event.detail;
    });
</script>
