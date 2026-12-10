#!/usr/bin/env node
import {readFileSync, readdirSync} from 'node:fs';
import {join} from 'node:path';
import {cssRules, findStyles, options, stripComments, themeBlocks} from './_styles.mjs';

try {
  const args = options(process.argv.slice(2), ['dir', 'json', 'css', 'help']);
  if (args.help) {
    console.log('Usage: node list-component-classes.mjs [button switch ...] [--dir <Frame package or styles directory>] [--json] [--css]');
  } else {
    const info = findStyles(args.dir);
    const dir = join(info.stylesRoot, 'components');
    const available = readdirSync(dir).filter(name => name.endsWith('.css') && name !== 'index.css').map(name => name.slice(0, -4)).sort();
    const names = [...new Set(args.positionals.map(name => name.replace(/([a-z0-9])([A-Z])/g, '$1-$2').toLowerCase().replace(/\.css$/, '')))];
    for (const name of names) if (!available.includes(name)) throw new Error(`No stylesheet for "${name}". Run without component names to list available files.`);
    if (!names.length) {
      console.log(args.json ? JSON.stringify({...info, available}, null, 2) : `# ${info.stylesRoot}\n${available.join('\n')}`);
    } else {
      const tokenNames = new Set(themeBlocks(info.stylesRoot).flatMap(block => block.declarations.map(token => token.name)));
      const components = names.map(name => {
        const file = join(dir, name + '.css');
        const css = readFileSync(file, 'utf8');
        const rules = cssRules(css);
        const selectors = rules.filter(rule => !rule.selector.startsWith('@')).map(rule => rule.selector);
        const classes = new Set(), states = new Set(), slots = new Set(), pseudoElements = new Set();
        for (const selector of selectors) {
          for (const match of selector.matchAll(/\.jds-[\w-]+/g)) classes.add(match[0]);
          for (const match of selector.matchAll(/\[(?:data|aria)-[^\]]+\]/g)) (match[0].startsWith('[data-slot') ? slots : states).add(match[0]);
          for (const match of selector.matchAll(/:(hover|active|focus-visible|focus-within|focus|disabled|checked|indeterminate|invalid|required|read-only|placeholder-shown)\b/g)) states.add(match[0]);
          for (const match of selector.matchAll(/::[\w-]+/g)) pseudoElements.add(match[0]);
        }
        const customProperties = rules.filter(rule => rule.declarations.length);
        const declared = new Set(customProperties.flatMap(rule => rule.declarations.map(property => property.name)));
        const variablesRead = [...new Set([...stripComments(css).matchAll(/var\(\s*(--[\w-]+)/g)].map(match => match[1]))].sort();
        return {name, file, classes: [...classes].sort(), states: [...states].sort(), slots: [...slots].sort(),
          pseudoElements: [...pseudoElements].sort(), customProperties,
          themeTokens: variablesRead.filter(name => tokenNames.has(name)),
          otherVariables: variablesRead.filter(name => !tokenNames.has(name) && !declared.has(name)),
          ...(args.css ? {css} : {})};
      });
      if (args.json) console.log(JSON.stringify({...info, components}, null, 2));
      else for (const component of components) {
        console.log(`\n# ${component.name}\n# ${component.file}`);
        for (const key of ['classes', 'states', 'slots', 'pseudoElements', 'themeTokens', 'otherVariables']) {
          if (component[key].length) console.log(`\n${key}:\n${component[key].map(value => '  ' + value).join('\n')}`);
        }
        console.log('\nCustom property declarations:');
        for (const rule of component.customProperties) {
          console.log(`  ${[...rule.context, rule.selector].join(' > ')}`);
          for (const {name, value} of rule.declarations) console.log(`    ${name}: ${value}`);
        }
        if (args.css) console.log('\n' + component.css);
      }
    }
  }
} catch (error) {
  console.error(error.message); process.exitCode = 1;
}
