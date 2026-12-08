import {markdownResponse} from '@/lib/markdown';
import {source} from '@/lib/source';

export const dynamic = 'force-static';

export function GET() {
  const origin = process.env.FRAME_DOCS_ORIGIN ?? 'https://frame.jetcar.co.kr';
  const pages = source.getPages().map(({url, data}) =>
    `- [${data.title}](${new URL(url, origin)}): ${data.description ?? ''}`.trimEnd(),
  );
  return markdownResponse([
    '# Frame',
    '> Laravel Blade를 위한 Frame 문서',
    '## 문서',
    ...pages,
    `- [전체 문서](${new URL('/llms-full.txt', origin)})`,
    `- [디자인 기준](${new URL('/DESIGN.md', origin)})`,
    `- [저장소 작업 지침](${new URL('/AGENTS.md', origin)})`,
  ].join('\n\n'));
}
