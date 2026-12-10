{{-- Reference: https://heroui.pro/docs/react/demos/map-flight-paths --}}
@php
    $airports = [['code' => 'SFO', 'latitude' => 37.6213, 'longitude' => -122.379, 'name' => 'San Francisco'], ['code' => 'JFK', 'latitude' => 40.6413, 'longitude' => -73.7781, 'name' => 'New York'], ['code' => 'LHR', 'latitude' => 51.47, 'longitude' => -0.4543, 'name' => 'London'], ['code' => 'CDG', 'latitude' => 49.0097, 'longitude' => 2.5479, 'name' => 'Paris'], ['code' => 'DXB', 'latitude' => 25.2532, 'longitude' => 55.3657, 'name' => 'Dubai'], ['code' => 'SIN', 'latitude' => 1.3644, 'longitude' => 103.9915, 'name' => 'Singapore'], ['code' => 'HND', 'latitude' => 35.5494, 'longitude' => 139.7798, 'name' => 'Tokyo'], ['code' => 'SYD', 'latitude' => -33.9399, 'longitude' => 151.1753, 'name' => 'Sydney']];
    $routes = [['SFO','HND','#4285f4','82%',2.5],['HND','SIN','#4285f4','76%',2.5],['JFK','LHR','#22c55e','91%',2.5],['CDG','DXB','#22c55e','68%',2.5],['DXB','SYD','#f97316','94%',3.5],['LHR','SFO','#8b5cf6','73%',2.5]];
    $byCode = array_column($airports, null, 'code');
    $paths = [];
    foreach ($routes as [$from,$to,$color,$load,$width]) {
        $a = [$byCode[$from]['longitude'],$byCode[$from]['latitude']];
        $b = [$byCode[$to]['longitude'],$byCode[$to]['latitude']];
        $dx=$b[0]-$a[0]; $dy=$b[1]-$a[1];
        $control=[($a[0]+$b[0])/2-$dy*.34,($a[1]+$b[1])/2+$dx*.34];
        $coordinates=[];
        for ($i=0;$i<=64;$i++) {
            $t=$i/64; $r=1-$t;
            $coordinates[]=[$r*$r*$a[0]+2*$r*$t*$control[0]+$t*$t*$b[0],$r*$r*$a[1]+2*$r*$t*$control[1]+$t*$t*$b[1]];
        }
        $paths[]=['coordinates'=>$coordinates,'color'=>$color,'width'=>$width,'route'=>$from.' → '.$to,'load'=>$load];
    }
    $features=array_map(fn($path,$index)=>['type'=>'Feature','id'=>$index,'geometry'=>['type'=>'LineString','coordinates'=>$path['coordinates']],'properties'=>['color'=>$path['color'],'width'=>$path['width']]],$paths,array_keys($paths));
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
<x-jds::map id="flight-map" class="demo-map" aria-label="flight map" :center="[24, 28]" :zoom="1.9" :pitch="0" projection="globe">
<x-jds::map.layer source-id="flight-routes" :source="['type'=>'geojson','data'=>['type'=>'FeatureCollection','features'=>$features]]" :layers="[['id'=>'lines','type'=>'line','layout'=>['line-cap'=>'round','line-join'=>'round'],'paint'=>['line-color'=>['get','color'],'line-opacity'=>['case',['boolean',['feature-state','hover'],false],1,0.74],'line-width'=>['case',['boolean',['feature-state','hover'],false],5,['get','width']]]],['id'=>'hit','type'=>'line','paint'=>['line-color'=>'rgba(0,0,0,0)','line-width'=>18]]]" />
@foreach ($airports as $airport)<x-jds::map.marker :longitude="$airport['longitude']" :latitude="$airport['latitude']" :label="$airport['code']" :aria-label="$airport['name']" />@endforeach
<x-jds::map.controls :fullscreen="false" :compass="true" :locate="false" />
<x-jds::card class="demo-map-panel" style="--demo-panel-width:260px">
 <x-jds::card.header>
  <x-jds::card.title>Flight operations</x-jds::card.title>
  <x-jds::card.description>Long-haul capacity desk</x-jds::card.description>
 </x-jds::card.header>
 <x-jds::card.content><div class="demo-map-metrics"><span><strong>6</strong>Routes</span><span><strong>1.1k</strong>Seats</span><span><strong>94%</strong>Peak</span></div><div style="display:grid;gap:.25rem">@foreach (array_slice($paths,0,3) as $path)<div class="demo-map-row"><span class="demo-map-row-label"><span style="display:inline-block;width:.75rem;height:2px;background:{{ $path['color'] }}"></span>{{ $path['route'] }}</span><span class="demo-map-muted">{{ $path['load'] }}</span></div>@endforeach</div></x-jds::card.content>
</x-jds::card>
</x-jds::map>
<script type="module">
const map=document.getElementById('flight-map');
if(await map.whenReady()){
 const engine=map.engine;let hovered=null;
 const clear=()=>{if(hovered!==null&&engine.getSource('flight-routes'))engine.setFeatureState({source:'flight-routes',id:hovered},{hover:false});hovered=null;engine.getCanvas().style.cursor='';};
 engine.on('mousemove','flight-routes-hit',e=>{const id=e.features[0]?.id;if(id===hovered)return;clear();if(id!==undefined){hovered=id;engine.setFeatureState({source:'flight-routes',id},{hover:true});engine.getCanvas().style.cursor='pointer';}});
 engine.on('mouseleave','flight-routes-hit',clear);
}
</script>