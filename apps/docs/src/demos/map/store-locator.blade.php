{{-- Reference: https://heroui.pro/docs/react/demos/map-store-locator --}}
@php
    $stores = [['address' => 'NW 13th Ave', 'color' => '#4285f4', 'distance' => '0.8 mi', 'latitude' => 45.5265, 'longitude' => -122.6842, 'name' => 'Pearl pickup', 'orders' => '31 ready', 'status' => 'Open'], ['address' => 'SW 3rd Ave', 'color' => '#22c55e', 'distance' => '1.6 mi', 'latitude' => 45.5181, 'longitude' => -122.6765, 'name' => 'Downtown desk', 'orders' => '18 ready', 'status' => 'Open'], ['address' => 'SE Hawthorne', 'color' => '#f97316', 'distance' => '2.4 mi', 'latitude' => 45.5128, 'longitude' => -122.6538, 'name' => 'Hawthorne hub', 'orders' => 'Queue full', 'status' => 'Busy'], ['address' => 'NE Alberta', 'color' => '#8b5cf6', 'distance' => '3.1 mi', 'latitude' => 45.5591, 'longitude' => -122.6467, 'name' => 'Alberta counter', 'orders' => '9 ready', 'status' => 'Open']];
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
<x-jds::map id="store-map" class="demo-map" aria-label="store map" :center="[-122.678, 45.538]" :zoom="12.25" :pitch="18" >
@foreach ($stores as $store)
<x-jds::map.marker :id="'store-'.$loop->index" :longitude="$store['longitude']" :latitude="$store['latitude']" :label="$store['name']" :color="$store['color']" :open="$loop->first">
 <x-jds::map.popup :title="$store['name']"><span class="demo-map-muted">{{ $store['address'] }}</span><span class="demo-map-muted">{{ $store['status'] }} · {{ $store['orders'] }}</span></x-jds::map.popup>
</x-jds::map.marker>
@endforeach
<x-jds::map.controls :fullscreen="false" :compass="false" :locate="true" />
<x-jds::card class="demo-map-panel" style="--demo-panel-width:240px">
 <x-jds::card.header>
  <x-jds::card.title>Pickup network</x-jds::card.title>
  <x-jds::card.description>4 locations near Portland</x-jds::card.description>
 </x-jds::card.header>
 <x-jds::card.content>@foreach (array_slice($stores, 0, 3) as $index => $store)
<x-jds::button variant="ghost" class="demo-map-list-button" :data-store="'store-'.$index"><span class="demo-map-row-label"><span class="demo-map-swatch" style="--demo-color:{{ $store['color'] }}"></span>{{ $store['name'] }}</span><span class="demo-map-muted">{{ $store['distance'] }}</span></x-jds::button>
@endforeach</x-jds::card.content>
</x-jds::card>
</x-jds::map>
<script type="module">
 const map=document.getElementById('store-map');
 map.addEventListener('click',event=>{const button=event.target.closest('[data-store]');if(button)map.openMarker(button.dataset.store);});
</script>