@props(['coordinates', 'color' => '#4285f4', 'width' => 3, 'outlineColor' => '#ffffff', 'outlineWidth' => 2, 'opacity' => 1, 'dashArray' => null])
@php($route = compact('coordinates', 'color', 'width', 'outlineColor', 'outlineWidth', 'opacity', 'dashArray'))
<script type="application/json" data-jds-map-route>@json($route)</script>
