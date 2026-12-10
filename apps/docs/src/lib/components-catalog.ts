import 'server-only';
import {cache} from 'react';
import {readFile} from 'node:fs/promises';
import {resolve} from 'node:path';
import categories from '@/lib/component-categories.json';
import {source} from '@/lib/source';

export type CatalogItem = {slug: string; title: string; description: string; href: string};
export type CatalogCategory = {id: string; title: string; items: CatalogItem[]};

// The sidebar and gallery share the same registered component list and categories.
export const getComponentsCatalog = cache(async (): Promise<CatalogCategory[]> => {
  const meta: {pages: string[]} = JSON.parse(await readFile(resolve(process.cwd(), 'content/docs/meta.json'), 'utf8'));
  const groups = new Map(categories.map(category => [category.title, {...category, items: [] as CatalogItem[]}]));
  let current: CatalogCategory | undefined;
  for (const entry of meta.pages) {
    if (entry.startsWith('---')) current = groups.get(entry.replaceAll('---', ''));
    else if (entry.startsWith('components/') && current) {
      const slug = entry.slice('components/'.length);
      const page = source.getPage(['components', slug]);
      if (!page) throw new Error(`컴포넌트 문서가 없습니다: ${slug}`);
      current.items.push({slug, title: page.data.title, description: page.data.description ?? '', href: page.url});
    }
  }
  return [...groups.values()].filter(category => category.items.length);
});

export async function componentsCatalogMarkdown() {
  return (await getComponentsCatalog()).map(category => `## ${category.title}\n\n${category.items.map(item => `- [${item.title}](${item.href}): ${item.description}`).join('\n')}`).join('\n\n');
}
