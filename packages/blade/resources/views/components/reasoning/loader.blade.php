@aware(['jdsReasoning' => null])
@props(['variant' => 'grid', 'size' => 'sm'])
@php($size = in_array($size, ['sm', 'md', 'lg'], true) ? $size : 'sm')
<span {{ $attributes->class(['jds-reasoning__loader', 'jds-reasoning__loader--'.$size])->merge(['data-slot' => 'reasoning-loader', 'aria-hidden' => 'true', 'hidden' => $jdsReasoning?->__invoke()->status !== 'streaming']) }}>
    @if($slot->hasActualContent())
        {{ $slot }}
    @elseif($variant === 'grid')
        <svg class="jds-reasoning__grid" aria-hidden="true" focusable="false" viewBox="0 0 16 16" fill="currentColor">
            @for($row = 0; $row < 3; $row++)
                @for($column = 0; $column < 3; $column++)
                    <rect x="{{ $column * 6 }}" y="{{ $row * 6 }}" width="4" height="4" style="--_index:{{ $row + $column }}" />
                @endfor
            @endfor
        </svg>
    @else
        <x-jds::loader :$variant :$size aria-hidden="true" />
    @endif
</span>
