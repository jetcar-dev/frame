'use client';

import {useEffect} from 'react';
import {previewLargeViewport, previewMediumViewport, previewSmallViewport} from '@/lib/preview-breakpoints';

export function BladePreviewSettings() {
  useEffect(() => {
    const root = document.documentElement;
    const smallViewport = matchMedia(previewSmallViewport);
    const mediumViewport = matchMedia(previewMediumViewport);
    const largeViewport = matchMedia(previewLargeViewport);

    function syncPreview(frame: HTMLIFrameElement) {
      frame.contentWindow?.postMessage({
        type: 'jds:blade-preview-settings',
        theme: root.classList.contains('dark') ? 'dark' : 'light',
        smallViewport: smallViewport.matches,
        mediumViewport: mediumViewport.matches,
        largeViewport: largeViewport.matches,
      }, '*');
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
    syncPreviews();

    return () => {
      observer.disconnect();
      smallViewport.removeEventListener('change', syncPreviews);
      mediumViewport.removeEventListener('change', syncPreviews);
      largeViewport.removeEventListener('change', syncPreviews);
      document.removeEventListener('load', syncLoadedPreview, true);
      window.removeEventListener('message', syncReadyPreview);
    };
  }, []);

  return null;
}
