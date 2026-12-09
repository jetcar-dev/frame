(() => {
    const selector = '[data-jds-skeleton-auto]';
    const variants = ['shimmer', 'pulse', 'none'];
    const root = document.documentElement;
    let animation;

    function applyAnimation(skeleton) {
        for (const variant of variants) {
            skeleton.classList.toggle('jds-skeleton--' + variant, variant === animation);
        }
    }

    function syncTheme() {
        const configured = getComputedStyle(root).getPropertyValue('--jds-skeleton-animation').trim();
        const next = variants.includes(configured) ? configured : 'shimmer';
        if (next === animation) return;

        animation = next;
        root.querySelectorAll(selector).forEach(applyAnimation);
    }

    syncTheme();
    matchMedia('(prefers-color-scheme: dark)').addEventListener('change', syncTheme);
    new MutationObserver(syncTheme).observe(root, {
        attributes: true,
        attributeFilter: ['class', 'data-jds-theme', 'style'],
    });
    new MutationObserver(records => {
        for (const {addedNodes} of records) {
            for (const node of addedNodes) {
                if (!(node instanceof Element)) continue;
                if (node.matches(selector)) applyAnimation(node);
                node.querySelectorAll(selector).forEach(applyAnimation);
            }
        }
    }).observe(root, {childList: true, subtree: true});
})();
