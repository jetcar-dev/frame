<div style="display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 1rem;">
    @foreach (['command' => 'K', 'shift' => 'P', 'ctrl' => 'C', 'option' => 'D'] as $modifier => $key)
        <x-jds::kbd>
            <x-jds::kbd.abbr :key-value="$modifier" />
            <x-jds::kbd.content>{{ $key }}</x-jds::kbd.content>
        </x-jds::kbd>
    @endforeach
</div>
