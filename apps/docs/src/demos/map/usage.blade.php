{{-- Reference: https://heroui.pro/docs/react/demos/map-default --}}
@php
    $route = [[-122.39385, 37.79519], [-122.39412, 37.79548], [-122.39462, 37.79601], [-122.39475, 37.79603], [-122.39482, 37.79601], [-122.39483, 37.79588], [-122.39458, 37.79532], [-122.39435, 37.79502], [-122.39416, 37.79484], [-122.39367, 37.7945], [-122.3933, 37.79428], [-122.39325, 37.79425], [-122.39314, 37.79417], [-122.39271, 37.79382], [-122.39259, 37.7937], [-122.39225, 37.79339], [-122.39163, 37.79287], [-122.39134, 37.79255], [-122.39127, 37.79243], [-122.3911, 37.79204], [-122.39078, 37.79137], [-122.39051, 37.79105], [-122.39025, 37.79083], [-122.3899, 37.79056], [-122.38873, 37.78962], [-122.38853, 37.78939], [-122.38826, 37.78894], [-122.38803, 37.78805], [-122.38799, 37.78762], [-122.388, 37.78723], [-122.38802, 37.78699], [-122.38816, 37.78519], [-122.38819, 37.78489], [-122.38821, 37.78463], [-122.3884, 37.78232], [-122.38843, 37.78188], [-122.38846, 37.78135], [-122.38857, 37.78097], [-122.38886, 37.78059], [-122.38954, 37.78003], [-122.38978, 37.77985], [-122.39064, 37.77919], [-122.3908, 37.77907], [-122.39137, 37.77863], [-122.39186, 37.77823], [-122.39181, 37.77807], [-122.39161, 37.77791], [-122.39122, 37.7776], [-122.39107, 37.77749], [-122.39084, 37.77727], [-122.3907, 37.77716], [-122.39049, 37.77702], [-122.3901, 37.77652], [-122.39006, 37.77638], [-122.39003, 37.77614], [-122.38995, 37.77537], [-122.38995, 37.77468], [-122.38995, 37.77451], [-122.38995, 37.77443], [-122.38981, 37.77302], [-122.3898, 37.77286], [-122.38972, 37.77207], [-122.3897, 37.77181], [-122.38963, 37.77116], [-122.3896, 37.77076], [-122.38958, 37.77063], [-122.38945, 37.76919], [-122.38941, 37.76882], [-122.38919, 37.76884], [-122.38873, 37.76886], [-122.38779, 37.76892]];
    $stops = [['kind' => 'start', 'label' => 'Ferry Building', 'latitude' => 37.79519, 'longitude' => -122.39385, 'status' => 'Pickup ready', 'time' => '9:12 AM'], ['kind' => 'stop', 'label' => 'Market Street', 'latitude' => 37.7896, 'longitude' => -122.3887, 'status' => 'Next stop', 'time' => '9:19 AM'], ['kind' => 'finish', 'label' => 'Chase Center', 'latitude' => 37.76892, 'longitude' => -122.38779, 'status' => 'Dropoff', 'time' => '9:27 AM']];
@endphp
<style>
.demo-map { width:100%; }
.demo-map .demo-map-panel { position:absolute; z-index:3; top:.75rem; left:.75rem; width:var(--demo-panel-width,15rem); max-width:calc(100% - 3.75rem); background:var(--jds-overlay); box-shadow:var(--jds-overlay-shadow); }
.demo-map .demo-map-panel .jds-card__content { gap:.5rem; font-size:.75rem; line-height:1rem; }
.demo-map .demo-map-metrics { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:.75rem; color:var(--jds-muted); }
.demo-map .demo-map-metrics strong { display:block; font-size:1rem; line-height:1.5rem; font-weight:700; color:var(--jds-foreground); }
.demo-map .demo-map-row { display:flex; align-items:center; justify-content:space-between; gap:.5rem; font-size:.75rem; line-height:1rem; }
.demo-map .demo-map-row-label { display:flex; align-items:center; gap:.5rem; }
.demo-map .demo-map-swatch { display:inline-block; flex:none; width:.5rem; height:.5rem; border-radius:50%; background:var(--demo-color); }
.demo-map .demo-map-muted { color:var(--jds-muted); }
.demo-map .demo-map-list-button { justify-content:space-between; gap:.5rem; width:100%; height:auto; min-height:0; padding:.25rem .5rem; border-radius:calc(var(--jds-radius) * .75); text-align:left; font-size:.75rem; line-height:1rem; font-weight:500; }
.demo-map .demo-map-list-button[aria-pressed="true"] { background:var(--jds-surface-tertiary); }
.demo-map .demo-map-price { display:block; padding:.25rem .625rem; border:1px solid var(--jds-border); border-radius:999px; background:var(--jds-overlay); color:var(--jds-foreground); font-size:.75rem; line-height:1rem; font-weight:600; box-shadow:0 4px 6px -1px #0002; cursor:pointer; }
.demo-map .jds-map__marker[aria-expanded="true"] .demo-map-price,.demo-map .jds-map__marker[data-highlighted] .demo-map-price { background:var(--jds-foreground); color:var(--jds-background); border-color:var(--jds-foreground); }
.demo-map .demo-map-cluster { display:grid; place-items:center; width:1.5rem; height:1.5rem; border-radius:50%; background:#8b5cf6; color:white; box-shadow:0 0 0 2px white; font-size:.75rem; font-weight:500; }
.demo-map .demo-map-avatar { box-shadow:0 0 0 2px white; }
</style>
<x-jds::map id="route-planner" class="demo-map" aria-label="route planner" :center="[-122.3927, 37.7816]" :zoom="13.25" :pitch="26" >
<x-jds::map.route :coordinates="$route" />
@foreach ($stops as $stop)
<x-jds::map.marker :longitude="$stop['longitude']" :latitude="$stop['latitude']" :label="$loop->first ? 'Start' : $stop['label']" :color="$loop->first ? '#22c55e' : 'accent'" :ring-color="$loop->first ? '#bbf7d0' : null" :open="$loop->index === 1">
 <x-jds::map.popup :title="$stop['label']"><span class="demo-map-muted">{{ $stop['status'] }}</span><span class="demo-map-muted">Arrival {{ $stop['time'] }}</span></x-jds::map.popup>
</x-jds::map.marker>
@endforeach
<x-jds::map.controls :fullscreen="true" :compass="true" :locate="false" />
<x-jds::card class="demo-map-panel" style="--demo-panel-width:230px">
 <x-jds::card.header>
  <x-jds::card.title>Route planner</x-jds::card.title>
  <x-jds::card.description>Mission Bay dispatch</x-jds::card.description>
 </x-jds::card.header>
 <x-jds::card.content><div class="demo-map-metrics"><span><strong>7m</strong>ETA</span><span><strong>3</strong>Stops</span><span><strong>3.7</strong>Km</span></div></x-jds::card.content>
</x-jds::card>
</x-jds::map>
