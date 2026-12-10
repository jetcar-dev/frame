<x-jds::reasoning id="thinking" duration="3s" status="streaming" >
    <x-jds::reasoning.trigger />
    <x-jds::reasoning.content><x-jds::reasoning.text id="thinking-text" /></x-jds::reasoning.content>
</x-jds::reasoning>
<script>
(() => {
    const roots = ["thinking"].map(id => document.getElementById(id));
    const words = "The user wants the headline changes in Tailwind CSS v4.0. I will read the release post, then the upgrade guide, and summarize both.".split(/(?<= )/);
    let index = 0, visible = false, timer;
    function play() {
        clearTimeout(timer);
        if (!visible || index === words.length) return;
        const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches || roots[0].closest('[data-reduce-motion="true"]');
        timer = setTimeout(() => {
            index = reduce ? words.length : index + 1;
            roots.forEach(run => run.text = words.slice(0, index).join(''));
            if (index === words.length) roots.forEach(run => run.status = 'complete');
            play();
        }, reduce ? 0 : index === 0 ? 1200 : 80);
    }
    const observer = new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; play(); });
    observer.observe(roots[0]);
})();
</script>