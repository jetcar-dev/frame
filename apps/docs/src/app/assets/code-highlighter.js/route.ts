import {readFile} from 'node:fs/promises';
import {resolve} from 'node:path';

export const dynamic = 'force-static';

export async function GET() {
  const source = await readFile(resolve(process.cwd(), '../../packages/blade/src/Components/CodeBlock/code-highlighter.js'), 'utf8');
  return new Response(source, {
    headers: {
      'Content-Type': 'text/javascript; charset=utf-8',
      'Access-Control-Allow-Origin': '*',
      'Cache-Control': 'public, max-age=86400',
    },
  });
}
