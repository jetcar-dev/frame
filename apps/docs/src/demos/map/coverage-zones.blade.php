{{-- Reference: https://heroui.pro/docs/react/demos/map-coverage-zones --}}
@php
    $zones = ['features' => [['geometry' => ['coordinates' => [[[-97.764, 30.295], [-97.735, 30.3], [-97.723, 30.276], [-97.752, 30.267], [-97.773, 30.277], [-97.764, 30.295]]], 'type' => 'Polygon'], 'properties' => ['fill' => '#4285f4', 'name' => 'North same-day', 'stroke' => '#2563eb', 'volume' => '84% covered'], 'type' => 'Feature'], ['geometry' => ['coordinates' => [[[-97.752, 30.267], [-97.723, 30.276], [-97.714, 30.247], [-97.744, 30.238], [-97.769, 30.25], [-97.752, 30.267]]], 'type' => 'Polygon'], 'properties' => ['fill' => '#22c55e', 'name' => 'Core express', 'stroke' => '#16a34a', 'volume' => '96% covered'], 'type' => 'Feature'], ['geometry' => ['coordinates' => [[[-97.769, 30.25], [-97.744, 30.238], [-97.734, 30.212], [-97.771, 30.207], [-97.792, 30.226], [-97.769, 30.25]]], 'type' => 'Polygon'], 'properties' => ['fill' => '#f97316', 'name' => 'South scheduled', 'stroke' => '#ea580c', 'volume' => '71% covered'], 'type' => 'Feature']], 'type' => 'FeatureCollection'];
    $centers = [['color' => '#4285f4', 'latitude' => 30.284, 'longitude' => -97.748, 'name' => 'North same-day', 'volume' => '84%'], ['color' => '#22c55e', 'latitude' => 30.255, 'longitude' => -97.738, 'name' => 'Core express', 'volume' => '96%'], ['color' => '#f97316', 'latitude' => 30.225, 'longitude' => -97.766, 'name' => 'South scheduled', 'volume' => '71%']];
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
<x-jds::map id="coverage-map" class="demo-map" aria-label="coverage map" :center="[-97.748, 30.254]" :zoom="10.9" :pitch="18" >
<x-jds::map.layer :source="['type'=>'geojson','data'=>$zones]" :layers="[['id'=>'fill','type'=>'fill','paint'=>['fill-color'=>['get','fill'],'fill-opacity'=>0.18]],['id'=>'outline','type'=>'line','paint'=>['line-color'=>['get','stroke'],'line-opacity'=>0.9,'line-width'=>2]]]" />
@foreach ($centers as $zone)
<x-jds::map.marker :longitude="$zone['longitude']" :latitude="$zone['latitude']" :color="$zone['color']" :label="$zone['volume']" :aria-label="$zone['name'].' '.$zone['volume'].' covered'" />
@endforeach
<x-jds::map.controls :fullscreen="false" :compass="true" :locate="false" />
<x-jds::card class="demo-map-panel" style="--demo-panel-width:240px">
 <x-jds::card.header>
  <x-jds::card.title>Coverage zones</x-jds::card.title>
  <x-jds::card.description>Austin delivery capacity</x-jds::card.description>
 </x-jds::card.header>
 <x-jds::card.content>@foreach ($centers as $zone)<div class="demo-map-row"><span class="demo-map-row-label"><span class="demo-map-swatch" style="--demo-color:{{ $zone['color'] }}"></span>{{ $zone['name'] }}</span><span class="demo-map-muted">{{ $zone['volume'] }}</span></div>@endforeach</x-jds::card.content>
</x-jds::card>
</x-jds::map>
