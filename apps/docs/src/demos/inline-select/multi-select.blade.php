<x-jds::inline-select aria-label="Notifications" name="notifications[]" selection-mode="multiple" :default-value="['email', 'push']">
    <x-jds::inline-select.trigger>
        <x-jds::inline-select.value />
        <x-jds::inline-select.indicator />
    </x-jds::inline-select.trigger>
    <x-jds::inline-select.popover style="width:192px; min-width:0;">
        <x-jds::list-box>
            <x-jds::list-box.item value="email">Email<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="whatsapp">WhatsApp<x-jds::list-box.item-indicator /></x-jds::list-box.item>
            <x-jds::list-box.item value="push">Push Notification<x-jds::list-box.item-indicator /></x-jds::list-box.item>
        </x-jds::list-box>
    </x-jds::inline-select.popover>
</x-jds::inline-select>
