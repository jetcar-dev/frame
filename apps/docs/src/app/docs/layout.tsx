import {DocsLayout} from 'fumadocs-ui/layouts/notebook';
import type {ReactNode} from 'react';
import {BladePreviewSettings} from '@/components/blade-preview-settings';
import {source} from '@/lib/source';

export default function Layout({children}: {children: ReactNode}) {
  return (
    <DocsLayout
      tree={source.getPageTree()}
      nav={{
        title: (
          <>
            <span className="docs-brand-mark" aria-hidden="true" />
            <span className="docs-brand-wordmark" role="img" aria-label="Frame" />
          </>
        ),
        url: '/docs',
        mode: 'top',
      }}
      sidebar={{collapsible: false}}
    >
      <BladePreviewSettings />
      {children}
    </DocsLayout>
  );
}
