{{-- Reference: https://heroui.pro/docs/react/demos/map-fleet-dispatch --}}
@php
    $route = [[-122.3476, 47.6205], [-122.34763, 47.61974], [-122.34762, 47.61926], [-122.34762, 47.61858], [-122.3462, 47.61857], [-122.34566, 47.61857], [-122.34516, 47.61857], [-122.34404, 47.61856], [-122.34341, 47.61856], [-122.34263, 47.61856], [-122.34216, 47.61855], [-122.34146, 47.61851], [-122.34109, 47.61836], [-122.34054, 47.61806], [-122.33983, 47.61765], [-122.33889, 47.6171], [-122.33831, 47.61676], [-122.33806, 47.61637], [-122.33796, 47.61585], [-122.33785, 47.6153], [-122.33745, 47.61506], [-122.33628, 47.61436], [-122.3356, 47.61389], [-122.33512, 47.61351], [-122.33378, 47.61207], [-122.33323, 47.61167], [-122.33235, 47.61204], [-122.33208, 47.61198], [-122.33121, 47.61097], [-122.32998, 47.60955], [-122.32972, 47.6093], [-122.3289, 47.6084], [-122.32839, 47.60786], [-122.32788, 47.60731], [-122.32717, 47.60653], [-122.32626, 47.60691], [-122.32597, 47.60703], [-122.32505, 47.60741], [-122.32555, 47.60811], [-122.32461, 47.60857], [-122.32396, 47.60884], [-122.32226, 47.60957], [-122.32115, 47.61003], [-122.32081, 47.61012], [-122.32081, 47.61092], [-122.32082, 47.61126], [-122.32081, 47.61191], [-122.32081, 47.61271], [-122.32082, 47.61306], [-122.32083, 47.61385], [-122.32078, 47.61409], [-122.31958, 47.61409], [-122.31948, 47.61493], [-122.31941, 47.61523], [-122.31829, 47.61527], [-122.31751, 47.61528], [-122.31685, 47.61527], [-122.31687, 47.61637], [-122.31688, 47.61711], [-122.31689, 47.61767], [-122.31692, 47.61987], [-122.31692, 47.62095], [-122.31678, 47.62146], [-122.31675, 47.62307], [-122.31675, 47.62427], [-122.31561, 47.62427], [-122.31464, 47.62426], [-122.3141, 47.62426]];
    $units = [['color' => '#4285f4', 'driver' => 'Maya', 'eta' => '6 min', 'latitude' => 47.6205, 'longitude' => -122.3477, 'status' => 'En route', 'unit' => 'Bike 14'], ['color' => '#22c55e', 'driver' => 'Noah', 'eta' => 'Ready', 'latitude' => 47.6112, 'longitude' => -122.3314, 'status' => 'At pickup', 'unit' => 'Van 03'], ['color' => '#f97316', 'driver' => 'Iris', 'eta' => '11 min', 'latitude' => 47.624, 'longitude' => -122.3141, 'status' => 'Rerouting', 'unit' => 'Bike 22']];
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
<x-jds::map id="fleet-map" class="demo-map" aria-label="fleet map" :center="[-122.342, 47.628]" :zoom="13" :pitch="32" >
<x-jds::map.route :coordinates="$route" color="#4285f4" :width="4" :opacity="0.78" />
@foreach ($units as $unit)
<x-jds::map.marker :longitude="$unit['longitude']" :latitude="$unit['latitude']" :label="$unit['unit']" :color="$unit['color']" :open="$loop->first"><x-jds::map.popup :title="$unit['unit']"><span class="demo-map-muted">{{ $unit['driver'] }}</span><span class="demo-map-muted">{{ $unit['status'] }} · {{ $unit['eta'] }}</span></x-jds::map.popup></x-jds::map.marker>
@endforeach
<x-jds::map.controls :fullscreen="true" :compass="true" :locate="false" />
<x-jds::card class="demo-map-panel" style="--demo-panel-width:230px">
 <x-jds::card.header>
  <x-jds::card.title>Fleet dispatch</x-jds::card.title>
  <x-jds::card.description>Seattle central zone</x-jds::card.description>
 </x-jds::card.header>
 <x-jds::card.content><div class="demo-map-metrics"><span><strong>18</strong>Active</span><span><strong>92%</strong>SLA</span><span><strong>4</strong>Holds</span></div></x-jds::card.content>
</x-jds::card>
</x-jds::map>
