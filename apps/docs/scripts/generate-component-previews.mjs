// Gallery thumbnails are rendered from Frame Blade, never a second UI implementation.
import {createServer} from 'node:http';
import {readFile, mkdir, access} from 'node:fs/promises';
import {resolve, dirname, extname, sep} from 'node:path';
import {fileURLToPath} from 'node:url';
import {execFileSync} from 'node:child_process';
import {chromium} from 'playwright-core';

const docs = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const root = resolve(docs, '../..');
const output = resolve(docs, 'public/components');
const meta = JSON.parse(await readFile(resolve(docs, 'content/docs/meta.json'), 'utf8'));
const requested = process.argv.slice(2);
const slugs = meta.pages.filter(item => item.startsWith('components/')).map(item => item.slice(11))
  .filter(slug => !requested.length || requested.includes(slug));
const html = new Map();
for (const slug of slugs) {
  const folder = {'text-area': 'textarea', 'text-field': 'textfield'}[slug] ?? slug;
  let demo = `${folder}.usage`;
  try { await access(resolve(docs, `src/demos/catalog/${slug}.blade.php`)); demo = `catalog.${slug}`; } catch {}
  html.set(slug, execFileSync('php', [resolve(docs, 'blade/render.php'), demo], {cwd: root, encoding: 'utf8', maxBuffer: 4e6}));
}
const mime = {'.css': 'text/css', '.js': 'text/javascript', '.woff2': 'font/woff2', '.webp': 'image/webp', '.svg': 'image/svg+xml', '.png': 'image/png', '.jpg': 'image/jpeg'};
const sceneWidths = {'area-chart': 520, 'bar-chart': 480, 'composed-chart': 732, 'line-chart': 520, kpi: 852, 'kpi-group': 852};
const server = createServer(async (req, res) => {
  try {
    const url = new URL(req.url, 'http://localhost');
    if (url.pathname.startsWith('/preview/')) {
      const slug = url.pathname.slice(9);
      if (!html.has(slug)) throw new Error('Unknown preview');
      const theme = url.searchParams.get('theme') === 'dark' ? 'dark' : 'light';
      res.setHeader('Content-Type', 'text/html; charset=utf-8');
      res.end(`<!doctype html><html lang="en" data-jds-theme="${theme}"><head><meta charset="utf-8"><link rel="stylesheet" href="/styles/index.css"><style>
        *{box-sizing:border-box}html,body{margin:0;width:100%;height:100%;overflow:hidden}body{display:grid;place-items:center;background:var(--jds-background);color:var(--jds-foreground);font-family:"Pretendard Variable",sans-serif}h1,h2,h3,p{margin:0}#scene{width:${sceneWidths[slug] ?? 360}px;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:16px;transform-origin:center}#scene>style,#scene>script{display:none}#scene:has(> .jds-map){width:686px}#scene:has(.jds-data-grid){width:660px}#scene:has(.jds-kanban){width:874px}
        body:has(#scene .jds-kanban){grid-template-rows:minmax(0,1fr)}
      </style></head><body><main id="scene">${html.get(slug)}</main><script type="module" src="/blade/index.js"></script></body></html>`);
      return;
    }
    const prefix = ['/styles/', '/blade/', '/images/'].find(prefix => url.pathname.startsWith(prefix));
    if (!prefix) throw new Error('Unknown asset');
    const base = resolve(prefix === '/images/' ? `${docs}/public/images` : `${root}/packages/${prefix === '/styles/' ? 'styles' : 'blade'}`);
    const file = resolve(base, decodeURIComponent(url.pathname.slice(prefix.length)));
    if (!file.startsWith(base + sep) || !mime[extname(file)] || (prefix === '/blade/' && extname(file) !== '.js')) throw new Error('Invalid asset');
    res.setHeader('Content-Type', mime[extname(file)]);
    res.end(await readFile(file));
  } catch { res.statusCode = 404; res.end('Not found'); }
});
await mkdir(output, {recursive: true});
await new Promise(done => server.listen(0, '127.0.0.1', done));
let browser;
try {
  browser = await chromium.launch({channel: 'chrome', headless: true, args: slugs.includes('map') ? ['--enable-unsafe-swiftshader'] : []});
  let cursor = 0;
  await Promise.all(Array.from({length: 3}, async () => {
    const page = await browser.newPage({viewport: {width: 874, height: 594}, deviceScaleFactor: 1, reducedMotion: 'reduce'});
    while (cursor < slugs.length) {
      const slug = slugs[cursor++];
      for (const theme of ['light', 'dark']) {
        await page.goto(`http://127.0.0.1:${server.address().port}/preview/${slug}?theme=${theme}`, {waitUntil: 'networkidle'});
        if (slug === 'map') await page.waitForFunction(() => document.querySelector('.jds-map')?.engine?.loaded());
        await page.evaluate(async maxScale => {
          await document.fonts.ready;
          const scene = document.getElementById('scene');
          const width = Math.max(1, ...Array.from(scene.children).map(child => child.getBoundingClientRect().width));
          const scale = Math.min(maxScale, 720 / width, 440 / Math.max(scene.scrollHeight, 1));
          scene.style.transform = `scale(${scale})`;
        }, ['button', 'button-group', 'close-button', 'toggle-button', 'toggle-button-group'].includes(slug) ? 2.5 : 2);
        if (slug === 'hover-card' || slug === 'floating-toc') {
          await page.locator(`[data-slot="${slug}-trigger"]`).first().hover();
          await page.locator(`[data-slot="${slug}-content"]`).first().waitFor({state: 'visible'});
        }
        await page.screenshot({path: resolve(output, `${slug}-${theme}.webp`), type: 'webp', quality: 85, animations: 'disabled'});
      }
      console.log(`Rendered ${slug}`);
    }
    await page.close();
  }));
} finally { await browser?.close(); await new Promise(done => server.close(done)); }
console.log(`${slugs.length * 2} Blade previews saved to ${output}`);
