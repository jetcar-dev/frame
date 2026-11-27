'use client';

import {lazy, Suspense, useCallback, useState, type ComponentPropsWithoutRef, type ReactNode} from 'react';
import {CodeBlock, Pre} from 'fumadocs-ui/components/codeblock';
import {FieldPreviewFrame} from '@/components/field-preview-frame';

const HighlightedCodeBlock = lazy(() =>
  import('fumadocs-ui/components/dynamic-codeblock').then(({DynamicCodeBlock}) => ({default: DynamicCodeBlock})),
);
const codeBlockProps = {
  'data-line-numbers': true,
  className: 'jds-demo-code-block',
  viewportProps: {'aria-label': 'Blade 코드'},
} as const;

export function ProgressExample({
  frame,
  source,
  initialCode,
  codeId,
}: {
  frame: ComponentPropsWithoutRef<'iframe'>;
  source: string;
  initialCode: ReactNode;
  codeId: string;
}) {
  const [liveSource, setLiveSource] = useState(source);

  const receiveOptions = useCallback((data: unknown) => {
    if (typeof data !== 'object' || data === null) return;
    const {type, value, size, color, isIndeterminate} = data as Record<string, unknown>;
    if (type !== 'jds:progress-options'
        || typeof value !== 'number' || !Number.isInteger(value) || value < 0 || value > 100
        || typeof size !== 'string' || !['sm', 'md', 'lg'].includes(size)
        || typeof color !== 'string' || !['accent', 'default', 'success', 'warning', 'danger'].includes(color)
        || typeof isIndeterminate !== 'boolean') return;

    const overrides = [
      size === 'md' ? '' : ` size="${size}"`,
      color === 'accent' ? '' : ` color="${color}"`,
      isIndeterminate ? ' is-indeterminate' : '',
    ].join('');

    setLiveSource(source.replace(/^<x-jds::(?:meter|progress-bar|progress-circle)\b[^>]*>/, tag =>
      tag.replace(/\bvalue="\d+"/, `value="${value}"`).replace(/>$/, `${overrides}>`),
    ));
  }, [source]);

  return (
    <>
      <FieldPreviewFrame {...frame} onPreviewMessage={receiveOptions} />
      <div className="jds-demo-code" id={codeId}>
        {liveSource === source ? <CodeBlock {...codeBlockProps}>{initialCode}</CodeBlock> : (
          <Suspense fallback={<CodeBlock {...codeBlockProps}><Pre><code>{liveSource}</code></Pre></CodeBlock>}>
            <HighlightedCodeBlock
              lang="blade"
              code={liveSource}
              codeblock={codeBlockProps}
            />
          </Suspense>
        )}
      </div>
    </>
  );
}
