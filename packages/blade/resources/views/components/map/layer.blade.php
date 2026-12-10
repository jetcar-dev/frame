@props(['source', 'layers', 'sourceId' => null])
@php($layer = compact('source', 'layers', 'sourceId'))
<script type="application/json" data-jds-map-layer>@json($layer)</script>
