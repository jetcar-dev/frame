@aware(['jdsToolbar' => null])
@php
    $orientation = $resolvedOrientation($jdsToolbar?->__invoke()->orientation);
    $element = $tag($orientation);
    $separatorAttributes = $attributes
        ->except($isDecorative ? ['role', 'aria-hidden', 'aria-orientation'] : ['role', 'aria-orientation'])
        ->class($classes($orientation))
        ->merge(['data-slot' => 'separator', 'data-orientation' => $orientation]);
@endphp

<{{ $element }}
    @if ($isDecorative) role="presentation" aria-hidden="true"
    @else role="separator" @if ($orientation === 'vertical') aria-orientation="vertical" @endif
    @endif
    {{ $separatorAttributes }}
>@if ($element !== 'hr')</{{ $element }}>@endif
