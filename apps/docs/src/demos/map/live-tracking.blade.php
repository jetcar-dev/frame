{{-- Reference: https://heroui.pro/docs/react/demos/map-live-tracking --}}
@php
    $route = [[-122.3937, 37.7955], [-122.3963, 37.7935], [-122.4008, 37.79], [-122.4055, 37.7862], [-122.4102, 37.7825], [-122.4148, 37.7788], [-122.4195, 37.7751], [-122.4216, 37.7724], [-122.4213, 37.7692], [-122.4211, 37.7659], [-122.4208, 37.7626], [-122.4206, 37.7593], [-122.4204, 37.7561]];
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
<x-jds::map id="tracking-map" class="demo-map" aria-label="tracking map" :center="[-122.4085, 37.776]" :zoom="13.1" :pitch="30" >
<x-jds::map.route :coordinates="$route" color="#94a3b8" :width="3" :opacity="0.6" :dash-array="[1.5,1.5]" :outline-width="0" />
<x-jds::map.layer source-id="courier-route" :source="['type'=>'geojson','data'=>['type'=>'LineString','coordinates'=>[$route[0],$route[0]]]]" :layers="[['id'=>'line','type'=>'line','layout'=>['line-cap'=>'round','line-join'=>'round'],'paint'=>['line-color'=>'#4285f4','line-width'=>4,'line-opacity'=>0.9]]]" />
<x-jds::map.marker id="courier" :longitude="$route[0][0]" :latitude="$route[0][1]" label="Courier" color="#4285f4" />
<x-jds::map.marker :longitude="$route[count($route)-1][0]" :latitude="$route[count($route)-1][1]" label="Drop-off" color="#22c55e" />
<x-jds::map.controls :fullscreen="false" :compass="true" :locate="false" />
<x-jds::card class="demo-map-panel" style="--demo-panel-width:250px">
<x-jds::card.header style="flex-direction:row;align-items:center;gap:.75rem"><x-jds::avatar size="sm"><x-jds::avatar.image src="https://heroui-assets.nyc3.cdn.digitaloceanspaces.com/avatars/green.jpg" alt="Noah the courier"/><x-jds::avatar.fallback>NO</x-jds::avatar.fallback></x-jds::avatar><div><x-jds::card.title>Noah is on the way</x-jds::card.title><x-jds::card.description>Order #4128 · 2 items</x-jds::card.description></div></x-jds::card.header>
<x-jds::card.content><div class="demo-map-row"><span class="demo-map-muted">Estimated arrival</span><strong id="courier-eta">9 min</strong></div><x-jds::progress-bar id="courier-progress" aria-label="Delivery progress" :value="0" style="--progress-bar-height:6px" ><x-jds::progress-bar.track><x-jds::progress-bar.fill /></x-jds::progress-bar.track></x-jds::progress-bar></x-jds::card.content>
</x-jds::card></x-jds::map>
<script type="module">
const map=document.getElementById('tracking-map'), route=@json($route);
if(await map.whenReady()){
 const lengths=route.slice(1).map((p,i)=>Math.hypot(p[0]-route[i][0],p[1]-route[i][1])),total=lengths.reduce((a,b)=>a+b,0),start=performance.now();
 const reduced=matchMedia('(prefers-reduced-motion:reduce)');
 const tick=now=>{if(!map.isConnected)return;const progress=reduced.matches?0:((now-start)%45000)/45000;let distance=progress*total,index=0;while(index<lengths.length-1&&distance>lengths[index])distance-=lengths[index++];const t=lengths[index]?distance/lengths[index]:0,a=route[index],b=route[index+1],point=[a[0]+(b[0]-a[0])*t,a[1]+(b[1]-a[1])*t];map.setMarkerPosition('courier',point);map.engine.getSource('courier-route')?.setData({type:'LineString',coordinates:[...route.slice(0,index+1),point]});document.getElementById('courier-eta').textContent=`${Math.max(1,Math.ceil((1-progress)*9))} min`;const bar=document.getElementById('courier-progress');bar.setAttribute('aria-valuenow',Math.round(progress*100));bar.style.setProperty('--progress-bar-percentage',`${progress*100}%`);if(!reduced.matches)requestAnimationFrame(tick);};requestAnimationFrame(tick);
}
</script>