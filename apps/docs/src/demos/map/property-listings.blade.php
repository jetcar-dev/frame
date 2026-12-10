{{-- Reference: https://heroui.pro/docs/react/demos/map-property-listings --}}
@php
    $homes = [['baths' => 2, 'beds' => 3, 'id' => 'noe-valley', 'latitude' => 37.7502, 'longitude' => -122.4337, 'name' => 'Noe Valley Victorian', 'neighborhood' => 'Noe Valley', 'price' => '$1.28m', 'sqft' => '1,850'], ['baths' => 1, 'beds' => 2, 'id' => 'mission-loft', 'latitude' => 37.7599, 'longitude' => -122.4148, 'name' => 'Mission District loft', 'neighborhood' => 'Mission', 'price' => '$895k', 'sqft' => '1,120'], ['baths' => 2, 'beds' => 2, 'id' => 'hayes-valley', 'latitude' => 37.7759, 'longitude' => -122.4245, 'name' => 'Hayes Valley condo', 'neighborhood' => 'Hayes Valley', 'price' => '$1.05m', 'sqft' => '1,340'], ['baths' => 3, 'beds' => 4, 'id' => 'marina-view', 'latitude' => 37.8021, 'longitude' => -122.4382, 'name' => 'Marina view home', 'neighborhood' => 'Marina', 'price' => '$2.4m', 'sqft' => '2,600'], ['baths' => 1, 'beds' => 1, 'id' => 'soma-studio', 'latitude' => 37.7785, 'longitude' => -122.395, 'name' => 'SoMa studio', 'neighborhood' => 'SoMa', 'price' => '$650k', 'sqft' => '780'], ['baths' => 2, 'beds' => 3, 'id' => 'inner-sunset', 'latitude' => 37.7644, 'longitude' => -122.4692, 'name' => 'Inner Sunset flat', 'neighborhood' => 'Inner Sunset', 'price' => '$1.12m', 'sqft' => '1,540']];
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
<x-jds::map id="property-map" class="demo-map" aria-label="property map" :center="[-122.431, 37.773]" :zoom="12" :pitch="0" >
@foreach ($homes as $home)
<x-jds::map.marker :id="$home['id']" :longitude="$home['longitude']" :latitude="$home['latitude']" :open="$loop->index === 1" :popup-offset="22" :aria-label="$home['name']">
 <x-slot:content><span class="demo-map-price">{{ $home['price'] }}</span></x-slot:content>
 <x-jds::map.popup :title="$home['name']"><span class="demo-map-muted">{{ $home['neighborhood'] }}</span><span class="demo-map-muted">{{ $home['beds'] }} bd · {{ $home['baths'] }} ba · {{ $home['sqft'] }} sqft</span><strong>{{ $home['price'] }}</strong></x-jds::map.popup>
</x-jds::map.marker>
@endforeach
<x-jds::map.controls :fullscreen="false" :compass="false" :locate="false" />
<x-jds::card class="demo-map-panel" style="--demo-panel-width:250px">
 <x-jds::card.header>
  <x-jds::card.title>For sale</x-jds::card.title>
  <x-jds::card.description>6 homes in San Francisco</x-jds::card.description>
 </x-jds::card.header>
 <x-jds::card.content>@foreach ($homes as $home)
<x-jds::button variant="ghost" class="demo-map-list-button" :data-home="$home['id']" :aria-pressed="$loop->index === 1 ? 'true' : 'false'" style="padding-block:.375rem"><span><span style="display:block">{{ $home['name'] }}</span><span class="demo-map-muted" style="display:block">{{ $home['beds'] }} bd · {{ $home['baths'] }} ba</span></span><strong>{{ $home['price'] }}</strong></x-jds::button>
@endforeach</x-jds::card.content>
</x-jds::card>
</x-jds::map>
<script type="module">
const map=document.getElementById('property-map');
map.addEventListener('click',e=>{let row=e.target.closest('[data-home]');if(!row)return;map.openMarker(row.dataset.home);for(const b of map.querySelectorAll('[data-home]'))b.setAttribute('aria-pressed',String(b===row));});
for(const button of map.querySelectorAll('[data-home]')){button.addEventListener('mouseenter',()=>document.getElementById(button.dataset.home)?.setAttribute('data-highlighted',''));button.addEventListener('mouseleave',()=>document.getElementById(button.dataset.home)?.removeAttribute('data-highlighted'));}
</script>