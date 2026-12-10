import {markdownResponse} from '@/lib/markdown';
import {source} from '@/lib/source';

export const dynamic = 'force-static';

export function GET() {
  const origin = process.env.FRAME_DOCS_ORIGIN ?? 'https://frame.jetcar.co.kr';
  const pages = source.getPages().map(({slugs, data}) => {
    const path = slugs.length ? slugs.join('/') : 'index';
    return `- [${data.title}](${new URL('/llms/' + path + '.md', origin)}): ${data.description ?? ''}`.trimEnd();
  });
  return markdownResponse([
    '# Frame',
    '> Laravel Blade를 위한 Frame 문서',
    '작업에 필요한 Markdown 페이지부터 읽으세요. 각 페이지에 Blade 예제와 API가 포함됩니다. 전체 문서는 여러 페이지를 한 번에 참조할 때 사용합니다.',
    '## 문서',
    ...pages,
    `- [전체 문서](${new URL('/llms-full.txt', origin)})`,
    `- [디자인 기준](${new URL('/DESIGN.md', origin)})`,
    `- [Frame 사용 프로젝트 지침](${new URL('/AGENTS.md', origin)})`,
    `- [Frame 스킬](${new URL('/skills/frame/SKILL.md', origin)})`,
  ].join('\n\n'));
}
