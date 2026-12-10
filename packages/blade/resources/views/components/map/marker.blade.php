@props(['longitude', 'latitude', 'color' => 'accent', 'open' => false, 'draggable' => false, 'popupPlacement' => null, 'label' => null, 'ringColor' => null, 'popupOffset' => 18, 'tooltip' => null])
@php
    $markerStyle = '';
    if (is_string($color) && preg_match('/^#[0-9a-fA-F]{3,8}$/D', $color)) $markerStyle .= '--jds-map-marker-color:'.$color.';';
    if (is_string($ringColor) && preg_match('/^#[0-9a-fA-F]{3,8}$/D', $ringColor)) $markerStyle .= '--jds-map-marker-ring:'.$ringColor.';';
@endphp
<template data-popup-offset="{{ (float) $popupOffset }}" data-jds-map-marker data-longitude="{{ $longitude }}" data-latitude="{{ $latitude }}" @if($open) data-open @endif @if($draggable) data-draggable @endif @if(in_array($popupPlacement, ['top','right','bottom','left'], true)) data-popup-placement="{{ $popupPlacement }}" @endif>
    <div {{ $attributes->class(['jds-map__marker', 'jds-map__marker--'.(in_array($color, ['accent','success','warning','danger','default'], true) ? $color : 'accent')])->merge(['aria-label' => $label, 'style' => $markerStyle ?: null]) }} data-slot="map-marker">
        @if ($tooltip !== null)
            <x-jds::tooltip :delay="0" :close-delay="0">
                <span data-slot="tooltip-trigger" class="jds-map__marker-content" @if($slot->isEmpty()) tabindex="0" @endif>
                    @include('jds::components.map.marker-content')
                </span>
                <x-jds::tooltip.content>{{ $tooltip }}</x-jds::tooltip.content>
            </x-jds::tooltip>
        @else
            @include('jds::components.map.marker-content')
        @endif
        @if ($slot->isNotEmpty())
            <template data-jds-map-marker-popup>{{ $slot }}</template>
        @endif
    </div>
</template>
