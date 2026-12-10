{{-- Reference: https://heroui.pro/docs/react/demos/map-heatmap --}}
@php
    $centers=[[-73.9855,40.758,1],[-74,40.723,.9],[-73.9815,40.7265,.75],[-73.9571,40.7081,.7],[-73.9707,40.7549,.8],[-73.9465,40.8116,.55]];
    $random=fn($n)=>sin($n)*10000-floor(sin($n)*10000);
    $features=[];
    foreach($centers as $index=>[$longitude,$latitude,$intensity]) {
        for($i=0;$i<36;$i++) {
            $seed=$index*100+$i;$angle=$random($seed)*M_PI*2;$radius=.016*$random($seed+.5);
            $features[]=['type'=>'Feature','geometry'=>['type'=>'Point','coordinates'=>[$longitude+cos($angle)*$radius,$latitude+sin($angle)*$radius*.75]],'properties'=>['weight'=>.3+.7*$random($seed+.25)*$intensity]];
        }
    }
    $points=['type'=>'FeatureCollection','features'=>$features];
    $paint = ['heatmap-color' => ['interpolate', ['linear'], ['heatmap-density'], 0, 'rgba(66, 133, 244, 0)', 0.25, 'rgba(66, 133, 244, 0.4)', 0.5, 'rgba(34, 197, 94, 0.55)', 0.75, 'rgba(249, 115, 22, 0.7)', 1, 'rgba(239, 68, 68, 0.85)'], 'heatmap-intensity' => 0.9, 'heatmap-opacity' => 0.8, 'heatmap-radius' => ['interpolate', ['linear'], ['zoom'], 10, 18, 14, 40], 'heatmap-weight' => ['get', 'weight']];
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
<x-jds::map id="heat-map" class="demo-map" aria-label="heat map" :center="[-73.975, 40.752]" :zoom="11.4" :pitch="0" >
<x-jds::map.layer :source="['type'=>'geojson','data'=>$points]" :layers="[['id'=>'heat','type'=>'heatmap','paint'=>$paint]]" /><x-jds::map.controls :fullscreen="false" :compass="false" :locate="false" />
<x-jds::card class="demo-map-panel" style="--demo-panel-width:240px">
 <x-jds::card.header>
  <x-jds::card.title>Pickup demand</x-jds::card.title>
  <x-jds::card.description>New York · last hour</x-jds::card.description>
 </x-jds::card.header>
 <x-jds::card.content><div style="height:.5rem;border-radius:999px;background:linear-gradient(to right,rgba(66,133,244,.4),rgba(34,197,94,.55),rgba(249,115,22,.7),rgba(239,68,68,.85))"></div><div class="demo-map-row demo-map-muted"><span>Low</span><span>High</span></div></x-jds::card.content>
</x-jds::card>
</x-jds::map>
