import {RootProvider} from 'fumadocs-ui/provider/next';
import type {Metadata} from 'next';
import type {ReactNode} from 'react';
import './global.css';

export const metadata: Metadata = {
  title: {default: 'Frame', template: '%s | Frame'},
  applicationName: 'Frame',
  icons: {icon: {url: '/jet-logo.svg', type: 'image/svg+xml', sizes: 'any'}},
};

export default function Layout({children}: {children: ReactNode}) {
  return (
    <html lang="ko" suppressHydrationWarning>
      <body className="flex min-h-screen flex-col">
        <RootProvider search={{options: {type: 'static'}}}>{children}</RootProvider>
      </body>
    </html>
  );
}
