<div style="display:flex;width:100%;flex-direction:column;gap:16px">
    <x-jds::button id="stop-thinking" size="sm" variant="secondary" style="align-self:flex-start">Stop</x-jds::button>
    <p style="margin:0;font-size:14px;line-height:20px;font-weight:500">What are the headline changes in Tailwind CSS v4.0?</p>
    <div style="display:flex;flex-direction:column;gap:8px">
        <x-jds::reasoning id="sdk-thinking" duration="2s" status="streaming" hidden >
    <x-jds::reasoning.trigger />
    <x-jds::reasoning.content><x-jds::reasoning.text id="sdk-thinking-text" /></x-jds::reasoning.content>
</x-jds::reasoning>
        <p id="sdk-answer" style="margin:0;font-size:14px;line-height:20px"></p>
    </div>
</div>
<script>
(() => {
    const run = document.getElementById('sdk-thinking');
    const stop = document.getElementById('stop-thinking');
    const thought = "The user wants the headline changes in Tailwind CSS v4.0. The release post covers the new engine and CSS-first configuration, so I will summarize both.".split(/(?<= )/);
    const answer = 'Tailwind CSS v4.0 ships a faster engine, CSS-first configuration with @theme, and automatic content detection.'.split(/(?<= )/);
    let index = 0, timer, ended = false;
    stop.onclick = () => { run.duration = Math.max(1, Math.round((1600 + index * 80) / 1000)) + 's'; ended = true; clearTimeout(timer); if (run.status === 'streaming') run.status = 'stopped'; stop.disabled = true; };
    const tick = () => {
        if (ended) return;
        index++;
        run.hidden = false;
        run.duration = Math.max(1, Math.round((1600 + Math.min(index, thought.length) * 80) / 1000)) + 's';
        if (index <= thought.length) run.text = thought.slice(0,index).join('');
        else { run.status = 'complete'; document.getElementById('sdk-answer').textContent = answer.slice(0,index-thought.length).join(''); }
        if (index < thought.length + answer.length) timer = setTimeout(tick,80);
        else stop.disabled = true;
    };
    const observer = new IntersectionObserver(([entry]) => { if(entry.isIntersecting) { observer.disconnect(); timer = setTimeout(() => { run.hidden = false; timer = setTimeout(tick,1200); },400); } });
    observer.observe(run);
})();
</script>