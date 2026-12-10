@props([
    'center' => [0, 0], 'zoom' => 2, 'minZoom' => 0, 'maxZoom' => 20,
    'pitch' => 0, 'bearing' => 0, 'projection' => 'mercator',
    'mapStyle' => null, 'lightStyle' => 'https://tiles.openfreemap.org/styles/positron',
    'darkStyle' => 'https://tiles.openfreemap.org/styles/dark', 'scrollZoom' => false,
    'engine' => null, 'engineCss' => null, 'errorMessage' => '지도를 불러오지 못했습니다.',
    'loadingMessage' => '지도를 불러오는 중입니다.',
])
@php($config = ['center' => $center, 'zoom' => $zoom, 'minZoom' => $minZoom, 'maxZoom' => $maxZoom, 'pitch' => $pitch, 'bearing' => $bearing, 'projection' => $projection, 'style' => $mapStyle, 'light' => $lightStyle, 'dark' => $darkStyle, 'scrollZoom' => (bool) $scrollZoom, 'engine' => $engine, 'engineCss' => $engineCss, 'error' => $errorMessage])

<div {{ $attributes->class('jds-map')->merge(['role' => 'region', 'aria-label' => '지도']) }} data-slot="map">
    <div class="jds-map__viewport"><div class="jds-map__canvas" data-slot="map-canvas"></div></div>
    <div class="jds-map__status" data-slot="map-status" role="status">{{ $loadingMessage }}</div>
    <script type="application/json" data-jds-map-config>@json($config)</script>
    {{ $slot }}
</div>
