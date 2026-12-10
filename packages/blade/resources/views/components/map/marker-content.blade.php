@if (isset($content) && $content->isNotEmpty())
    {{ $content }}
@else
    <span class="jds-map__marker-dot" data-slot="map-marker-dot" aria-hidden="true"></span>
@endif
@if ($label !== null)
    <span class="jds-map__marker-label" data-slot="map-marker-label" @if($slot->isNotEmpty()) aria-hidden="true" @endif>{{ $label }}</span>
@endif
