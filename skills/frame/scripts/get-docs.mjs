#!/usr/bin/env node
// Read only the Frame documentation required for the current task.
const args = process.argv.slice(2);
const originAt = args.indexOf('--origin');
const originValue = originAt === -1 ? 'https://frame.jetcar.co.kr' : args[originAt + 1];
if (originAt !== -1) args.splice(originAt, 2);

if (args.includes('--help')) {
  console.log('Usage: node scripts/get-docs.mjs [list | Button | components/button | getting-started/theming] [--origin https://frame.jetcar.co.kr]');
  process.exit(0);
}

try {
  const origin = new URL(originValue);
  if (!['http:', 'https:'].includes(origin.protocol) || origin.username || origin.password) {
    throw new Error('--origin must be an HTTP(S) origin without credentials.');
  }
  const topics = args.length ? args : ['list'];
  for (const topic of topics) {
    let path = '/llms.txt';
    if (topic !== 'list') {
      const slug = topic.replace(/([a-z0-9])([A-Z])/g, '$1-$2').toLowerCase().replace(/\.md$/, '');
      if (!/^[a-z0-9]+(?:[-/][a-z0-9]+)*$/.test(slug)) throw new Error(`Invalid topic: ${topic}`);
      const route = slug.includes('/') || ['index', 'components', 'design'].includes(slug) ? slug : 'components/' + slug;
      path = '/llms/' + route + '.md';
    }
    const url = new URL(path, origin);
    const response = await fetch(url, {headers: {Accept: 'text/markdown'}, signal: AbortSignal.timeout(20000)});
    if (!response.ok) throw new Error(`${url}: HTTP ${response.status}. Run with "list" to find a supported page.`);
    if (!response.headers.get('content-type')?.includes('text/markdown')) {
      throw new Error(`${url}: Expected Markdown; the server may not have this documentation route deployed yet.`);
    }
    console.log(`<!-- Source: ${url} -->\n${await response.text()}`);
  }
} catch (error) {
  console.error(error.message);
  process.exitCode = 1;
}
