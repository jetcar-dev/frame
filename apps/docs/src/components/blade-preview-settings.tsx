'use client';

import {useEffect} from 'react';
import {previewLargeViewport, previewMediumViewport, previewSmallViewport} from '@/lib/preview-breakpoints';

const popoverPreview = 'iframe.jds-demo-stage[data-example^="popover."]';

function syncPopoverViewport(frame: HTMLIFrameElement) {
  const rect = frame.getBoundingClientRect();
  const viewport = window.visualViewport;
  const viewportLeft = viewport?.offsetLeft ?? 0;
  const viewportTop = viewport?.offsetTop ?? 0;
  const top = Math.max(viewportTop, document.querySelector('#nd-subnav')?.getBoundingClientRect().bottom ?? 0,
    document.querySelector('[data-toc-popover]')?.getBoundingClientRect().bottom ?? 0) - rect.top;
  const left = viewportLeft - rect.left;
  const right = viewportLeft + (viewport?.width ?? document.documentElement.clientWidth) - rect.left;
  const bottom = viewportTop + (viewport?.height ?? window.innerHeight) - rect.top;
  frame.contentWindow?.postMessage({
    type: 'jds:popover-preview-viewport',
    bounds: {left: Math.max(0, left), top: Math.max(0, top), right: Math.min(rect.width, right), bottom: Math.min(rect.height, bottom)},
  }, '*');
}

export function BladePreviewSettings() {
  useEffect(() => {
    const root = document.documentElement;
    const smallViewport = matchMedia(previewSmallViewport);
    const mediumViewport = matchMedia(previewMediumViewport);
    const largeViewport = matchMedia(previewLargeViewport);
    let viewportUpdate = 0;

    function syncPreview(frame: HTMLIFrameElement) {
      frame.contentWindow?.postMessage({
        type: 'jds:blade-preview-settings',
        theme: root.classList.contains('dark') ? 'dark' : 'light',
        smallViewport: smallViewport.matches,
        mediumViewport: mediumViewport.matches,
        largeViewport: largeViewport.matches,
      }, '*');
      if (frame.matches(popoverPreview)) syncPopoverViewport(frame);
    }

    function queuePopoverViewportUpdate() {
      viewportUpdate ||= requestAnimationFrame(() => {
        viewportUpdate = 0;
        document.querySelectorAll<HTMLIFrameElement>(popoverPreview).forEach(syncPopoverViewport);
      });
    }

    function syncPreviews() {
      document.querySelectorAll<HTMLIFrameElement>('iframe.jds-demo-stage').forEach(syncPreview);
    }

    function syncLoadedPreview(event: Event) {
      if (event.target instanceof HTMLIFrameElement && event.target.classList.contains('jds-demo-stage')) {
        syncPreview(event.target);
      }
    }

    function syncReadyPreview(event: MessageEvent) {
      if (event.data?.type !== 'jds:blade-preview-settings-request' || !event.source) return;
      for (const frame of document.querySelectorAll<HTMLIFrameElement>('iframe.jds-demo-stage')) {
        if (event.source !== frame.contentWindow) continue;
        syncPreview(frame);
        break;
      }
    }

    const observer = new MutationObserver(syncPreviews);
    observer.observe(root, {attributes: true, attributeFilter: ['class']});
    smallViewport.addEventListener('change', syncPreviews);
    mediumViewport.addEventListener('change', syncPreviews);
    largeViewport.addEventListener('change', syncPreviews);
    document.addEventListener('load', syncLoadedPreview, true);
    window.addEventListener('message', syncReadyPreview);
    window.addEventListener('scroll', queuePopoverViewportUpdate, {capture: true, passive: true});
    window.addEventListener('resize', queuePopoverViewportUpdate);
    window.visualViewport?.addEventListener('resize', queuePopoverViewportUpdate);
    window.visualViewport?.addEventListener('scroll', queuePopoverViewportUpdate);
    syncPreviews();

    return () => {
      observer.disconnect();
      smallViewport.removeEventListener('change', syncPreviews);
      mediumViewport.removeEventListener('change', syncPreviews);
      largeViewport.removeEventListener('change', syncPreviews);
      document.removeEventListener('load', syncLoadedPreview, true);
      window.removeEventListener('message', syncReadyPreview);
      window.removeEventListener('scroll', queuePopoverViewportUpdate, true);
      window.removeEventListener('resize', queuePopoverViewportUpdate);
      window.visualViewport?.removeEventListener('resize', queuePopoverViewportUpdate);
      window.visualViewport?.removeEventListener('scroll', queuePopoverViewportUpdate);
      cancelAnimationFrame(viewportUpdate);
    };
  }, []);

  return null;
}
