import {agentFileResponse, readSkillReference, skillReferenceNames} from '@/lib/agent-files';

export const dynamic = 'force-static';
export const dynamicParams = false;

export async function generateStaticParams() {
  return (await skillReferenceNames()).map(file => ({file}));
}

export async function GET(_request: Request, {params}: {params: Promise<{file: string}>}) {
  const content = await readSkillReference((await params).file);
  return content === null ? new Response('Not found', {status: 404}) : agentFileResponse(content);
}
