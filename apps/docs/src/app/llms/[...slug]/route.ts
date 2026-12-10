import {markdownResponse, renderMarkdown} from '@/lib/markdown';
import {source} from '@/lib/source';

export const dynamic = 'force-static';
export const dynamicParams = false;

export function generateStaticParams() {
  return source.getPages().map(page => ({
    slug: [...page.slugs.slice(0, -1), (page.slugs.at(-1) ?? 'index') + '.md'],
  }));
}

export async function GET(_request: Request, {params}: {params: Promise<{slug: string[]}>}) {
  const {slug} = await params;
  if (!slug.at(-1)?.endsWith('.md')) return new Response('Not found', {status: 404});
  const path = [...slug.slice(0, -1), slug.at(-1)!.slice(0, -3)];
  const page = source.getPage(path.length === 1 && path[0] === 'index' ? [] : path);
  if (!page) return new Response('Not found', {status: 404});
  return markdownResponse(await renderMarkdown(page));
}
