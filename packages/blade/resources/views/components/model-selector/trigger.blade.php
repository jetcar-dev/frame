@aware(['jdsModelSelector' => null])
@props(['size' => 'md', 'variant' => 'ghost'])
@php
    $selector = $jdsModelSelector();
    $current = $selector->current;
    $label = $attributes->get('aria-label', $selector->label());
    $button = $attributes->except('aria-label')->class('jds-model-selector__trigger')->merge([
        'data-slot' => 'model-selector-trigger',
        'aria-label' => $current ? $label.', '.$current['name'] : $label,
        'data-model-label' => $label,
        'aria-haspopup' => 'dialog',
        'aria-expanded' => 'false',
    ]);
@endphp

<x-jds::button :attributes="$button" :$size :$variant :is-disabled="$selector->isUnavailable()">
    @if ($slot->hasActualContent())
        {{ $slot }}
    @else
        <span class="jds-model-selector__trigger-icon" data-model-trigger-icon aria-hidden="true" @if(empty($current['icon'])) hidden @endif>
            @include('jds::components.model-selector.icon-markup', ['icon' => $current['icon'] ?? null])
        </span>
        <span class="jds-model-selector__trigger-name" data-model-trigger-name>{{ $current['shortName'] ?? $label }}</span>
        <svg class="jds-model-selector__trigger-indicator" aria-hidden="true" viewBox="0 0 16 16" fill="currentColor">
            <path fill-rule="evenodd" d="M2.97 5.47a.75.75 0 0 1 1.06 0L8 9.44l3.97-3.97a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 0 1 0-1.06" clip-rule="evenodd"/>
        </svg>
    @endif
</x-jds::button>
