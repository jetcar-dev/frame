<div {{ $rootAttributes() }}>
    {{ $fieldContent($slot) }}
    <select {{ $nativeAttributes() }}>
        @if ($selectionMode === 'single')
            <option value=""></option>
        @endif
        @foreach ($options() as $item)
            <option value="{{ $item['value'] }}" @selected($item['selected']) @disabled($item['disabled'])>{{ $item['text'] }}</option>
        @endforeach
    </select>
</div>
