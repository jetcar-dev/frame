import {RootProvider} from 'fumadocs-ui/provider/next';
import type {Metadata} from 'next';
import type {ReactNode} from 'react';
import './global.css';

export const metadata: Metadata = {
  title: {default: 'JET Design System', template: '%s | JET Design System'},
  applicationName: 'JET Design System',
  icons: {icon: {url: '/jet-logo.svg', type: 'image/svg+xml', sizes: 'any'}},
};

export default function Layout({children}: {children: ReactNode}) {
  return (
    <html lang="ko" suppressHydrationWarning>
      <body className="flex min-h-screen flex-col">
        <RootProvider>{children}</RootProvider>
      </body>
    </html>
  );
}
