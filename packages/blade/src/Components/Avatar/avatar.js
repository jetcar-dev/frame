(() => {
    const imageSelector = 'img.jds-avatar__image';

    function syncImage(image) {
        image.toggleAttribute('data-avatar-loaded', image.complete && image.naturalWidth > 0);
    }

    for (const event of ['load', 'error']) {
        document.addEventListener(event, ({target}) => {
            if (target instanceof HTMLImageElement && target.matches(imageSelector)) {
                syncImage(target);
            }
        }, true);
    }

    function syncImages(element) {
        if (element.matches(imageSelector)) {
            syncImage(element);
        }
        element.querySelectorAll(imageSelector).forEach(syncImage);
    }

    // Handle cached images, dynamically inserted avatars, and source changes.
    syncImages(document.documentElement);
    new MutationObserver((records) => {
        for (const {type, target, addedNodes} of records) {
            if (type === 'attributes') {
                if (target.matches(imageSelector)) {
                    syncImage(target);
                } else if (target instanceof HTMLSourceElement) {
                    target.closest('picture')?.querySelectorAll(imageSelector).forEach(syncImage);
                }
            } else {
                if (target instanceof HTMLPictureElement) {
                    target.querySelectorAll(imageSelector).forEach(syncImage);
                }
                for (const node of addedNodes) {
                    if (node instanceof Element) {
                        syncImages(node);
                    }
                }
            }
        }
    }).observe(document.documentElement, {
        subtree: true,
        childList: true,
        attributes: true,
        attributeFilter: ['src', 'srcset', 'sizes', 'media', 'type'],
    });
})();
