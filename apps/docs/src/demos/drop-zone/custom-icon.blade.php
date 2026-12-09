<x-jds::drop-zone id="profile-photo" :show-files="false" accept="image/png,image/jpeg" :max-size="2097152" style="width: min(100%, 26.25rem);">
    <x-jds::drop-zone.area>
        <x-jds::drop-zone.icon><x-jds::drop-zone.glyph name="image" /></x-jds::drop-zone.icon>
        <x-jds::drop-zone.label>Set your profile photo</x-jds::drop-zone.label>
        <x-jds::drop-zone.description>PNG or JPG under 2 MB. Best at 400 x 400 px.</x-jds::drop-zone.description>
        <x-jds::drop-zone.trigger>Pick Image</x-jds::drop-zone.trigger>
    </x-jds::drop-zone.area>
</x-jds::drop-zone>
