import {resolve} from 'node:path';
import {createMDX} from 'fumadocs-mdx/next';

export default createMDX()(process.env.FRAME_DOCS_STANDALONE === '1' ? {
  output: 'standalone',
  outputFileTracingRoot: resolve(import.meta.dirname, '../..'),
} : {});
