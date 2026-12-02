@aware(['jdsSelect' => null])
@props(['placeholder' => null])
<span {{ $jdsSelect()->valueAttributes($attributes)->merge(['data-placeholder-text' => $placeholder]) }}>
    @if ($slot->isNotEmpty())
        <template data-jds-select-value-template>{{ $slot }}</template>
    @endif
    <span data-jds-select-value-content>{{ $jdsSelect()->valueMarker() }}</span>
</span>
