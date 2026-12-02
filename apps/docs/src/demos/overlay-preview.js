(() => {
  const pendingOverlays = new Map();
  const anchorStyle = document.head.appendChild(document.createElement('style'));
  let overlayViewport;
  let inlineViewport;
  let prepareRetry;
  let prepareTimeout;
  let inline = false;
  function syncOverlayPreview() {
    const open = pendingOverlays.size > 0 || Boolean(document.querySelector('dialog[data-overlay-shell][open]'));
    if (!open) {
      overlayViewport = undefined;
      inline = false;
    }
    if (!pendingOverlays.size) {
      clearInterval(prepareRetry);
      clearTimeout(prepareTimeout);
      prepareRetry = prepareTimeout = undefined;
    }
    window.parent.postMessage({type: 'jds:overlay-preview', open: open && !inline}, '*');
  }
  function resumeOverlays() {
    if (!pendingOverlays.size || !overlayViewport
      || innerWidth !== overlayViewport.width || innerHeight !== overlayViewport.height) return;
    resumePending();
  }

  function releaseAnchor() {
    if (!inlineViewport || innerWidth !== inlineViewport.width || innerHeight !== inlineViewport.height) return;
    anchorStyle.textContent = '';
    inlineViewport = undefined;
  }

  function resumePending() {
    const resumes = [...pendingOverlays.values()];
    pendingOverlays.clear();
    for (const resume of resumes) resume();
    syncOverlayPreview();
  }
  document.addEventListener('jds:overlay-before-open', (event) => {
    if (document.querySelector('dialog[data-overlay-shell][open]')) return;
    event.preventDefault();
    pendingOverlays.set(event.target, event.detail.resume);
    // The first message can arrive before the documentation page hydrates.
    prepareRetry ??= setInterval(syncOverlayPreview, 250);
    // A broken or unavailable host must not prevent the example from opening.
    prepareTimeout ??= setTimeout(() => {
      inline = true;
      anchorStyle.textContent = '';
      resumePending();
    }, 3000);
    syncOverlayPreview();
  });
  for (const kind of ['drawer', 'modal', 'alert-dialog', 'sheet']) {
    document.addEventListener('jds:' + kind + '-visibility', syncOverlayPreview);
    document.addEventListener('jds:' + kind + '-settled', (event) => {
      if (!event.detail.open) pendingOverlays.delete(event.target);
      syncOverlayPreview();
    });
  }
  window.addEventListener('resize', () => {
    releaseAnchor();
    resumeOverlays();
  });
  window.addEventListener('message', (event) => {
    if (event.source !== window.parent) return;
    if (event.data?.type === 'jds:overlay-preview-sync') syncOverlayPreview();
    if (event.data?.type === 'jds:overlay-preview-inline') {
      inlineViewport = event.data;
      releaseAnchor();
    }
    if (event.data?.type === 'jds:overlay-preview-anchor' && pendingOverlays.size) {
      const {left, top, width, height} = event.data;
      if (![left, top, width, height].every(Number.isFinite)) return;
      inlineViewport = undefined;
      // Pin the stage until the iframe returns to its inline size.
      anchorStyle.textContent = '@media not ((width: ' + width + 'px) and (height: ' + height + 'px)) {'
        + 'html {overflow:hidden;overscroll-behavior:none;}'
        + 'body {position:fixed;left:' + left + 'px;top:' + top + 'px;width:' + width
        + 'px;height:' + height + 'px;min-height:0;overflow:clip;}}';
      window.parent.postMessage({type: 'jds:overlay-preview-anchored'}, '*');
    }
    if (event.data?.type === 'jds:overlay-preview-ready') {
      overlayViewport = event.data;
      resumeOverlays();
    }
  });
})();
