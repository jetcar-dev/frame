@props(['title' => null, 'closeLabel' => '닫기'])
<div {{ $attributes->class('jds-map__popup')->merge(['data-close-label' => $closeLabel]) }} data-slot="map-popup">
    @if ($title !== null)<strong class="jds-map__popup-title">{{ $title }}</strong>@endif
    {{ $slot }}
    <x-jds::close-button class="jds-map__popup-close" data-slot="map-popup-close" :aria-label="$closeLabel" />
</div>
