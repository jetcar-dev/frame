#!/usr/bin/env node
import {findStyles, options, themeBlocks} from './_styles.mjs';

try {
  const args = options(process.argv.slice(2), ['dir', 'mode', 'names', 'json', 'help']);
  if (args.help) {
    console.log('Usage: node list-tokens.mjs [--dir <Frame package or styles directory>] [--mode shared|light|dark|vibrant] [--names] [--json]');
  } else {
    if (args.positionals.length) throw new Error('This command does not accept component names. Use list-component-classes.mjs.');
    if (args.mode && !['shared', 'light', 'dark', 'vibrant'].includes(args.mode)) throw new Error('Unknown mode. Use shared, light, dark, or vibrant.');
    const info = findStyles(args.dir);
    const blocks = themeBlocks(info.stylesRoot).filter(block => !args.mode || block.mode === args.mode);
    const names = [...new Set(blocks.flatMap(block => block.declarations.map(token => token.name)))].sort();
    if (args.json) console.log(JSON.stringify({...info, ...(args.names ? {names} : {blocks})}, null, 2));
    else if (args.names) console.log(names.join('\n'));
    else {
      console.log(`# Frame theme declarations\n# ${info.stylesRoot}\n# Source: ${info.source}; version: ${info.version ?? 'not recorded'}\n# Values are CSS declarations, not computed colors.`);
      for (const block of blocks) {
        console.log(`\n/* ${block.mode} */\n${block.selector} {`);
        for (const {name, value} of block.declarations) console.log(`  ${name}: ${value};`);
        console.log('}');
      }
    }
  }
} catch (error) {
  console.error(error.message); process.exitCode = 1;
}
