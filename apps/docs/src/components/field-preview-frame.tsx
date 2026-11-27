'use client';

import {useEffect, useRef, useState, type ComponentPropsWithoutRef} from 'react';

export function FieldPreviewFrame({
  onPreviewMessage,
  ...props
}: ComponentPropsWithoutRef<'iframe'> & {onPreviewMessage?: (data: unknown) => void}) {
  const frame = useRef<HTMLIFrameElement>(null);
  const [height, setHeight] = useState<number>();

  useEffect(() => {
    function receiveMessage(event: MessageEvent) {
      if (event.source !== frame.current?.contentWindow) return;
      if (event.data?.type !== 'jds:field-preview-height') {
        onPreviewMessage?.(event.data);
        return;
      }
      const nextHeight = event.data.height;
      if (Number.isInteger(nextHeight) && nextHeight >= 220 && nextHeight <= 1800) setHeight(nextHeight);
    }

    window.addEventListener('message', receiveMessage);
    frame.current?.contentWindow?.postMessage({type: 'jds:field-preview-measure'}, '*');
    return () => window.removeEventListener('message', receiveMessage);
  }, [onPreviewMessage]);

  return <iframe {...props} ref={frame} style={height ? {height} : undefined} />;
}
