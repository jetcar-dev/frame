import {readFile, readdir} from 'node:fs/promises';
import {resolve} from 'node:path';
import {renderMarkdown} from '@/lib/markdown';
import {source} from '@/lib/source';

const repoRoot = resolve(process.cwd(), '..', '..');
const skillRoot = resolve(repoRoot, 'skills', 'frame');

export function readAgentsMarkdown() {
  return readFile(resolve(repoRoot, 'apps/docs/content/agents.md'), 'utf8');
}

export function readSkillMarkdown() {
  return readFile(resolve(skillRoot, 'SKILL.md'), 'utf8');
}

export async function skillReferenceNames() {
  return (await readdir(resolve(skillRoot, 'references'))).filter(name => /^[a-z0-9-]+\.md$/.test(name));
}

export async function readSkillReference(name: string) {
  if (!(await skillReferenceNames()).includes(name)) return null;
  return readFile(resolve(skillRoot, 'references', name), 'utf8');
}

export async function readDesignMarkdown() {
  const page = source.getPage(['design']);
  return page ? (await renderMarkdown(page)) + '\n' : null;
}

export function agentFileResponse(content: string) {
  return new Response(content, {headers: {'Content-Type': 'text/markdown; charset=utf-8'}});
}
