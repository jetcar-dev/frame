import {RootProvider} from 'fumadocs-ui/provider/next';
import type {Metadata} from 'next';
import type {ReactNode} from 'react';
import './global.css';

const sharedCard = {
  description: '제트카 디자인 시스템',
  images: [{url: '/shared_card.png', width: 1200, height: 630, alt: 'Frame'}],
};

export const metadata: Metadata = {
  metadataBase: new URL(process.env.FRAME_DOCS_ORIGIN ?? 'https://frame.jetcar.co.kr'),
  title: {default: 'Frame', template: '%s | Frame'},
  applicationName: 'Frame',
  openGraph: {type: 'website', siteName: 'Frame', locale: 'ko_KR', ...sharedCard},
  twitter: {card: 'summary_large_image', ...sharedCard},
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
