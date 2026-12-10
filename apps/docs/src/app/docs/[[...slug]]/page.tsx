import {DocsBody, DocsDescription, DocsPage, DocsTitle} from 'fumadocs-ui/layouts/notebook/page';
import {notFound} from 'next/navigation';
import {source} from '@/lib/source';
import {getMDXComponents} from '@/mdx-components';
import {getComponentsCatalog} from '@/lib/components-catalog';

type Props = {params: Promise<{slug?: string[]}>};

export const dynamicParams = false;

export function generateStaticParams() {
  return source.generateParams();
}

export async function generateMetadata({params}: Props) {
  const page = source.getPage((await params).slug);
  if (!page) notFound();
  return {title: page.data.title, description: page.data.description};
}

export default async function Page({params}: Props) {
  const page = source.getPage((await params).slug);
  if (!page) notFound();

  const Body = page.data.body;
  const toc = page.path === 'components.mdx'
    ? (await getComponentsCatalog()).map(category => ({depth: 2, title: category.title, url: `#${category.id}`}))
    : page.data.toc;
  return (
    <DocsPage toc={toc}>
      <DocsTitle>{page.data.title}</DocsTitle>
      <DocsDescription>{page.data.description}</DocsDescription>
      <DocsBody><Body components={getMDXComponents()} /></DocsBody>
    </DocsPage>
  );
}
