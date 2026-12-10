@aware(['jdsReasoning' => null])
@props(['level' => 3])
@php($root = $jdsReasoning())
@php($level = max(1, min(6, (int) $level)))
<h{{ $level }} class="jds-reasoning__heading" data-slot="reasoning-heading">
    <button {{ $root->triggerAttributes($attributes, $root->expanded()) }}>
        @if($slot->hasActualContent())
            {{ $slot }}
        @else
            <x-jds::reasoning.loader />
            <x-jds::reasoning.label />
            <x-jds::reasoning.indicator />
        @endif
    </button>
</h{{ $level }}>
