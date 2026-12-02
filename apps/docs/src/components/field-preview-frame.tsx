'use client';

import {useEffect, useLayoutEffect, useRef, useState, type ComponentPropsWithoutRef} from 'react';

function sendOverlayViewport(frame: HTMLIFrameElement) {
  frame.contentWindow?.postMessage({
    type: 'jds:overlay-preview-ready', width: frame.clientWidth, height: frame.clientHeight,
  }, '*');
}

export function FieldPreviewFrame({
  onPreviewMessage,
  fullscreenOverlay = false,
  style,
  ...props
}: ComponentPropsWithoutRef<'iframe'> & {fullscreenOverlay?: boolean; onPreviewMessage?: (data: unknown) => void}) {
  const frame = useRef<HTMLIFrameElement>(null);
  const [height, setHeight] = useState<number>();
  const [active, setActive] = useState(false);

  useEffect(() => {
    function receiveMessage(event: MessageEvent) {
      const element = frame.current;
      if (!element || event.source !== element.contentWindow) return;
      if (fullscreenOverlay && event.data?.type === 'jds:overlay-preview') {
        if (event.data.open !== true) {
          setActive(false);
        } else if (element.hasAttribute('data-overlay-preview-active')) {
          sendOverlayViewport(element);
        } else {
          const {left, top} = element.getBoundingClientRect();
          element.contentWindow?.postMessage({
            type: 'jds:overlay-preview-anchor', left, top, width: element.clientWidth, height: element.clientHeight,
          }, '*');
        }
        return;
      }
      if (fullscreenOverlay && event.data?.type === 'jds:overlay-preview-anchored') {
        setActive(true);
        return;
      }
      if (event.data?.type !== 'jds:field-preview-height') {
        onPreviewMessage?.(event.data);
        return;
      }
      if (fullscreenOverlay && element.hasAttribute('data-overlay-preview-active')) return;
      const nextHeight = event.data.height;
      if (Number.isInteger(nextHeight) && nextHeight >= 220 && nextHeight <= 1800) setHeight(nextHeight);
    }

    window.addEventListener('message', receiveMessage);
    const target = frame.current?.contentWindow;
    target?.postMessage({type: 'jds:field-preview-measure'}, '*');
    if (fullscreenOverlay) target?.postMessage({type: 'jds:overlay-preview-sync'}, '*');
    return () => window.removeEventListener('message', receiveMessage);
  }, [fullscreenOverlay, onPreviewMessage]);

  useLayoutEffect(() => {
    const element = frame.current;
    if (!fullscreenOverlay || !element) return;
    if (!active) {
      element.contentWindow?.postMessage({
        type: 'jds:overlay-preview-inline', width: element.clientWidth, height: element.clientHeight,
      }, '*');
      element.contentWindow?.postMessage({type: 'jds:field-preview-measure'}, '*');
      return;
    }
    const root = document.documentElement;
    root.toggleAttribute('data-jds-preview-overlay-gutter',
      window.innerWidth > root.clientWidth && getComputedStyle(root).scrollbarGutter === 'auto');
    root.setAttribute('data-jds-preview-overlay', '');
    // Keep the same iframe document while promoting it above the docs layout.
    element.showPopover?.();
    const observer = new ResizeObserver(() => sendOverlayViewport(element));
    observer.observe(element);
    sendOverlayViewport(element);
    return () => {
      observer.disconnect();
      if (element.hidePopover && element.matches(':popover-open')) element.hidePopover();
      root.removeAttribute('data-jds-preview-overlay');
      root.removeAttribute('data-jds-preview-overlay-gutter');
    };
  }, [active, fullscreenOverlay]);

  const preview = (
    <iframe
      {...props}
      ref={frame}
      popover={fullscreenOverlay ? 'manual' : undefined}
      style={fullscreenOverlay ? undefined : height ? {...style, height} : style}
      data-overlay-preview-active={active || undefined}
    />
  );
  if (!fullscreenOverlay) return preview;
  return <div className="jds-overlay-preview" style={height ? {...style, height} : style}>{preview}</div>;
}
