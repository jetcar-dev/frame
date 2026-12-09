<x-jds::popover>
    <x-jds::button>Click me</x-jds::button>
    <x-jds::popover.content data-custom="foo" style="max-width:256px">
        <x-jds::popover.dialog>
            <x-jds::popover.heading>Popover Title</x-jds::popover.heading>
            <p style="margin:8px 0 0; font-size:14px; line-height:20px; color:var(--jds-muted)">
                This is the popover content. You can put any content here.
            </p>
        </x-jds::popover.dialog>
    </x-jds::popover.content>
</x-jds::popover>
