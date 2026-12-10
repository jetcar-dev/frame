import {existsSync, readFileSync, realpathSync} from 'node:fs';
import {dirname, join, resolve} from 'node:path';

function json(path) {
  return existsSync(path) ? JSON.parse(readFileSync(path, 'utf8')) : null;
}

function ancestors(start) {
  const paths = [];
  for (let path = resolve(start); ; path = dirname(path)) {
    paths.push(path);
    if (dirname(path) === path) return paths;
  }
}

export function options(args, flags) {
  const result = {positionals: []};
  for (let index = 0; index < args.length; index++) {
    const arg = args[index];
    if (!arg.startsWith('--')) { result.positionals.push(arg); continue; }
    const key = arg.slice(2);
    if (!flags.includes(key)) throw new Error(`Unknown option: ${arg}`);
    if (key === 'dir' || key === 'mode') {
      const value = args[++index];
      if (!value || value.startsWith('--')) throw new Error(`${arg} requires a value.`);
      result[key] = value;
    } else result[key] = true;
  }
  return result;
}

export function findStyles(explicit) {
  const candidates = [];
  if (explicit) {
    const root = resolve(explicit);
    for (const path of [root, join(root, 'packages/styles'), join(root, 'styles')]) {
      candidates.push({path, source: 'explicit', version: null});
    }
  } else {
    for (const app of ancestors(process.cwd())) {
      const manifest = json(join(app, 'composer.json'));
      if (!manifest) continue;
      const vendor = resolve(app, manifest.config?.['vendor-dir'] ?? 'vendor');
      const installed = json(join(vendor, 'composer/installed.json'));
      const version = (Array.isArray(installed) ? installed : installed?.packages ?? [])
        .find(pkg => pkg.name === 'jetcar/frame')?.version ?? null;
      const root = join(vendor, 'jetcar/frame');
      for (const path of [join(root, 'packages/styles'), join(root, 'styles')]) {
        candidates.push({path, source: 'installed', version});
      }
      if (manifest.name === 'jetcar/frame') {
        for (const path of [join(app, 'packages/styles'), join(app, '../styles')]) {
          candidates.push({path, source: 'checkout', version: manifest.version ?? null});
        }
      }
    }
  }
  const found = candidates.find(({path}) => existsSync(join(path, 'themes/default/variables.css'))
    && existsSync(join(path, 'components')) && existsSync(join(path, 'index.css')));
  if (!found) throw new Error('Frame styles not found. Run from the Laravel app or Frame checkout, or pass --dir <Frame package or styles directory>.');
  return {stylesRoot: realpathSync(found.path), source: found.source, version: found.version};
}

// Keep strings intact: a quoted URL or content value can contain comment markers or braces.
export function stripComments(css) {
  let result = '', quote = null;
  for (let index = 0; index < css.length; index++) {
    const char = css[index];
    if (quote) {
      result += char;
      if (char === '\\') result += css[++index] ?? '';
      else if (char === quote) quote = null;
    } else if (char === '"' || char === "'") {
      quote = char; result += char;
    } else if (char === '/' && css[index + 1] === '*') {
      const end = css.indexOf('*/', index + 2);
      index = end === -1 ? css.length : end + 1;
      result += ' ';
    } else result += char;
  }
  return result;
}

export function cssRules(source) {
  const css = stripComments(source);
  let index = 0;
  function block(selector = '') {
    const node = {selector: selector.trim().replace(/\s+/g, ' '), declarations: [], children: []};
    let start = index, quote = null, parentheses = 0;
    function declaration(end) {
      const match = css.slice(start, end).trim().match(/^(--[\w-]+)\s*:\s*([\s\S]+)$/);
      if (match) node.declarations.push({name: match[1], value: match[2].trim()});
    }
    while (index < css.length) {
      const char = css[index];
      if (quote) {
        if (char === '\\') index++;
        else if (char === quote) quote = null;
      } else if (char === '"' || char === "'") quote = char;
      else if (char === '(') parentheses++;
      else if (char === ')') parentheses--;
      else if (parentheses === 0 && char === '{') {
        const prelude = css.slice(start, index++);
        node.children.push(block(prelude));
        start = index;
        continue;
      } else if (parentheses === 0 && char === ';') {
        declaration(index); start = index + 1;
      } else if (parentheses === 0 && char === '}') {
        declaration(index++); return node;
      }
      index++;
    }
    declaration(index);
    return node;
  }
  const result = [];
  function flatten(node, context) {
    if (node.selector) result.push({selector: node.selector, context, declarations: node.declarations});
    for (const child of node.children) flatten(child, node.selector ? [...context, node.selector] : context);
  }
  flatten(block(), []);
  return result;
}

export function themeBlocks(stylesRoot) {
  return cssRules(readFileSync(join(stylesRoot, 'themes/default/variables.css'), 'utf8'))
    .filter(rule => rule.declarations.length)
    .map(rule => ({...rule, mode: rule.selector.includes('data-jds-vibrant-palette') ? 'vibrant'
      : /data-jds-theme\s*=\s*["']dark["']/.test(rule.selector) ? 'dark'
      : /data-jds-theme\s*=\s*["'](?:light|default)["']/.test(rule.selector) ? 'light' : 'shared'}));
}
