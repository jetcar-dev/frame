'use client';

import {useDeferredValue, useMemo, useRef, useState} from 'react';
import Link from 'next/link';
import type {CatalogCategory} from '@/lib/components-catalog';
import './components-catalog.css';

type Filter = 'all' | 'ui' | 'ai';
const filters: {id: Filter; title: string}[] = [{id: 'all', title: '전체'}, {id: 'ui', title: 'UI'}, {id: 'ai', title: 'AI'}];
const normalize = (text: string) => text.normalize('NFKC').toLocaleLowerCase().replace(/[\s-]/g, '');

export function ComponentsCatalogView({categories}: {categories: CatalogCategory[]}) {
  const [filter, setFilter] = useState<Filter>('all');
  const [query, setQuery] = useState('');
  const search = useRef<HTMLInputElement>(null);
  const deferredQuery = useDeferredValue(normalize(query));
  const visible = useMemo(() => categories.map(category => ({...category, items: category.items.filter(item =>
    (filter === 'all' || (filter === 'ai') === (category.id === 'ai')) &&
    normalize(`${item.title} ${item.slug} ${item.description} ${category.title}`).includes(deferredQuery),
  )})).filter(category => category.items.length), [categories, filter, deferredQuery]);
  const count = visible.reduce((total, category) => total + category.items.length, 0);
  const hiddenToc = categories.filter(category => !visible.some(section => section.id === category.id))
    .map(category => `:is(#nd-toc,[data-toc-popover-content]) a[href="#${category.id}"]{display:none}`).join('');

  return <div className="components-catalog not-prose">
    <div className="components-catalog__filters">
      <div className="components-catalog__segments" role="group" aria-label="컴포넌트 유형">
        {filters.map(item => <button key={item.id} type="button" aria-pressed={filter === item.id} onClick={() => setFilter(item.id)}>{item.title}</button>)}
      </div>
      <div className="components-catalog__search">
        <svg viewBox="0 0 20 20" width="16" height="16" fill="none" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.5" stroke="currentColor" strokeWidth="1.5"/><path d="m12.5 12.5 4 4" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round"/></svg>
        <input ref={search} type="search" aria-label="컴포넌트 검색" placeholder="컴포넌트 검색" value={query} onChange={event => setQuery(event.target.value)} />
        {query && <button type="button" aria-label="검색어 지우기" onClick={() => {setQuery(''); search.current?.focus();}}>×</button>}
      </div>
    </div>
    <p className="sr-only" role="status" aria-live="polite">컴포넌트 {count}개</p>
    {visible.map(category => <section key={category.id} className="components-catalog__section" aria-labelledby={category.id}>
      <h2 id={category.id}>{category.title}</h2>
      <div className="components-catalog__grid">
        {category.items.map(item => <Link key={item.slug} className="components-catalog__tile" href={item.href} prefetch={false}>
          <span className="components-catalog__frame" aria-hidden="true">
            <img className="components-catalog__light" src={`/components/${item.slug}-light.webp`} alt="" width="874" height="594" loading="lazy" decoding="async" />
            <img className="components-catalog__dark" src={`/components/${item.slug}-dark.webp`} alt="" width="874" height="594" loading="lazy" decoding="async" />
          </span>
          <span className="components-catalog__title">{item.title}</span>
        </Link>)}
      </div>
    </section>)}
    {count === 0 && <p className="components-catalog__empty">일치하는 컴포넌트가 없습니다.</p>}
    {hiddenToc && <style>{hiddenToc}</style>}
  </div>;
}
