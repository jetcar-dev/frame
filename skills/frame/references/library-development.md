# Working on the Frame library

Read this only when modifying Frame itself. For application use, follow SKILL.md and the component documentation.

## Sources and workflow

Read the checkout root's `AGENTS.md` for the current workspace commands and verification requirements. The consumer-facing `/AGENTS.md` describes application usage and is a different file.

| Responsibility | Repository source |
| --- | --- |
| Component registration | `packages/blade/src/JdsServiceProvider.php` |
| PHP API and browser controllers | `packages/blade/src/Components/` |
| Blade rendering | `packages/blade/resources/views/components/` |
| CSS and default theme | `packages/styles/components/`, `packages/styles/themes/default/variables.css` |
| Browser entrypoint | `packages/blade/index.js` |
| Docs and copyable examples | `apps/docs/content/docs/`, `apps/docs/src/demos/` |
| Consumer agent instructions | `apps/docs/content/agents.md` |
| Design contract | `apps/docs/content/docs/design.mdx` |

Inspect the public attributes, registered tags, slots, rendered HTML, and controller properties before editing. Preserve the native form value, ID/ARIA relationships, and state semantics, not just the screenshot.

After a change, update the matching API/example rather than adding a parallel demonstration that hides a component defect. Rendering and copied code use the same Blade demo source. `npm run build` renders the docs and examples; install the docs renderer's Composer dependencies first as instructed by AGENTS.md.

When changing asset delivery, also run `php apps/docs/blade/check-assets.php`. DOM measurement, focus traps, pointer capture, scroll locking, and transition completion need browser verification.

## When an external reference is specified

Match the requested version's API intent, actual CSS, state selectors, keyboard behavior, timing/easing, and examples while translating the implementation to Blade, ordinary CSS, and browser JavaScript. Do not import React behavior or Tailwind requirements into the consumer API.

Inspect the specified version's source and linked demos directly. A source lookup is not proof that styles or interactions match. Keep required third-party attribution in source notices. Changes to consumer-facing Markdown also require checking `/AGENTS.md`, `/DESIGN.md`, `/llms.txt`, the affected `/llms/` Markdown page, and the downloadable skill.

For preview changes, check the component dependencies in `readPreviewAssets` in `apps/docs/src/lib/blade-examples.ts`. Verify the actual documentation iframe with its own CSS and JavaScript; a standalone page loading every component cannot reveal missing preview dependencies.
