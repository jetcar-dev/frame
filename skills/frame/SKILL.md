---
name: frame
description: Build and review Laravel Blade interfaces using Frame components, CSS tokens, and native DOM APIs. Use for x-jds tags, forms, loading and selection state, overlays, global styling, and named light/dark themes.
---

# Frame Blade

Use this skill to build an application with Frame. Frame v3 provides Laravel Blade components, plain CSS, and browser JavaScript. Its public names are `jetcar/frame`, `<x-jds::…>`, `jds-…`, and `--jds-…`; the product name is Frame.

## Find the correct API before writing markup

1. Check the app's `AGENTS.md`, `DESIGN.md`, and installed `jetcar/frame` version in `composer.lock`. Preserve the project's architecture and product requirements.
2. Read the relevant component documentation. It contains the actual tags, composition, defaults, states, examples, and JavaScript contract. Retrieve only the pages required for the task:

   ```bash
   node scripts/get-docs.mjs list
   node scripts/get-docs.mjs Button TextField Select
   node scripts/get-docs.mjs getting-started/theming
   ```

   Run these commands from the installed skill folder, or use the absolute script path. The script reads published Markdown, which describes the currently deployed version. It does not install or change project files.

3. Without script access, read [the Markdown index](https://frame.jetcar.co.kr/llms.txt), then a specific page such as [Button](https://frame.jetcar.co.kr/llms/components/button.md) or [TextField](https://frame.jetcar.co.kr/llms/components/text-field.md). Use [llms-full.txt](https://frame.jetcar.co.kr/llms-full.txt) when the task requires many pages, rather than loading it for every component.
4. When online documentation and the installed version differ, inspect `vendor/jetcar/frame/packages/blade/src/Components/`, `packages/blade/resources/views/components/`, and `packages/styles/` under the installed package root. Do not invent a prop, slot, DOM property, event, or component from React knowledge. If no documented API or installed source supports it, explain the gap and use native HTML or the existing app pattern.

For component work inside the Frame library itself, read [library-development.md](references/library-development.md). It contains the repository workflow and verification requirements; it is not required for ordinary Laravel app work.

## Installation and asset contract

After Packagist publication, install from the Laravel app root:

```bash
composer require jetcar/frame
```

Do not report installation success unless Composer resolves the package. Before publication, explain that the package is unavailable; do not add ad hoc repositories or an installer without a request.

Laravel package discovery registers the `jds` Blade namespace. Consumers do not need npm, Tailwind, a React provider, an artisan installer, a publish command, or separate CSS/JS imports to use Frame.

Automatic assets apply when a `web` middleware HTML response renders a Frame Blade view and contains an actual `</head>` tag. Frame inserts the stylesheet and module into that response, without editing the Blade source. Full page example:

```blade
<!doctype html>
<html lang="ko" data-jds-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>주문</title>
</head>
<body>
    <x-jds::button>저장</x-jds::button>
</body>
</html>
```

`@frameAssets(false)` opts a page out. JSON, streamed responses, HTML fragments without `</head>`, and pages containing only hand-written `jds-` classes do not trigger asset injection. A fragment inserted into a page relies on that host page's assets. Do not disable assets while still expecting Frame interactions to initialize automatically.

## Component selection and composition

- Use `TextField` for a labeled text input with description and validation; `Input` is the control to compose inside it. Use `TextArea`, `Checkbox`, `RadioGroup`, `Switch`, and `Select` for their documented semantics rather than adding unsupported types to Input.
- Use Card's public subcomponents for header, title, content, and footer. Use native HTML containers and application CSS for page layout; do not recreate component internals to achieve a layout.
- Choose variants by intent: `primary` for the main action, `secondary` for alternatives, `tertiary` for dismissive actions, and `danger`/`danger-soft` for destructive actions. Variant support is component-specific; Button variants are not a universal prop schema.
- Use `<x-jds::link href="…">` for navigation and `<x-jds::button>` for commands. Button defaults to `type="button"`; a form submit action needs `type="submit"`.
- Blade compound tags use dot notation, e.g. `<x-jds::card.header>`. Named slots use Blade's `<x-slot:…>` only where the target component documents them. A literal `slot="close"` on a Modal button is a DOM behavior hook, not a Blade named slot.
- Bind computed values with `:`: `:is-disabled="$saving"`, `:checked="$subscribed"`, `:default-value="old('email')"`. A string such as `is-disabled="false"` is not a reliable way to pass a PHP boolean.

```blade
<x-jds::card element-type="article">
    <x-jds::card.header>
        <x-jds::card.title>주문 상태</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content>상품이 배송 중입니다.</x-jds::card.content>
</x-jds::card>
```

## Core principles

- Select semantic variants by action priority and status rather than raw colors.
- Prefer composition through public subcomponents and documented slots over extra configuration props.
- Use semantic CSS variables and OKLCH theme definitions, with background/foreground pairs shared across modes.
- Use public BEM names for predictable styling; preserve native HTML, accessible names, keyboard interaction, and state feedback.

## Forms and browser state

Read [application.md](references/application.md) when implementing forms, asynchronous work, selection, overlays, or data tables. It contains Blade/JavaScript examples and the behavior differences that are easy to miss.

- Prefer native forms, `name`, `@csrf`, Laravel validation, `old()`, and the actual submitted `FormData`. Loading visuals do not perform a request or server action.
- Find controls by a meaningful `id`. Check where the component places that ID: Checkbox/TextField expose the actual input, while Select and Modal expose their controller root. Do not attach listeners to an arbitrary wrapper.
- Use the public DOM API: Button `isPending`, Checkbox `checked`, Select `value`, Modal `isOpen`. Use booleans for boolean properties. Do not write internal `data-*`, spinner markup, ARIA busy flags, or undocumented `JDS.*` helpers when a public property already coordinates them.
- Run custom JavaScript after the Frame module initializes. With automatic asset injection, put the page's `<script type="module">` at the end of `<body>`: the Frame entry is inserted at the end of `<head>`. An application module already placed earlier in `<head>` can run first, so defer its Frame-dependent setup until all modules are ready, for example with the window `load` event. A module tag alone does not establish this ordering. For dynamic insertion, use the component's documented initialization behavior.
- Read event behavior per component: setting Select's `value` can fire `change`; a native input's programmatic `value` assignment does not automatically emit `input` or `change`. Avoid setters in a `change` handler that create a feedback loop.
- DataGrid exposes `search`, `filters`, `page`, `pageSize`, and `visibleColumns` on the actual table ID. Search/filter/pagination apply to flat rendered rows; do not apply them to tree, virtualized, or server-managed data. Table and DataGrid support `show-column-dividers` and boolean `showColumnDividers`. Preserve native `table.rows`; it is not a data setter.
- Do not change an async submit button to pending in its click handler before native submission. Handle the form's `submit`, capture its values, then set `isPending` and restore it in `finally`.

## Theme and styling

For global restyling or a new named theme, read [theming.md](references/theming.md). For a theme folder and a worked light/dark example, also read [theme-recipe.md](references/theme-recipe.md). These are part of the same `frame` skill; no extra skill installation is needed.

Inspect the installed CSS from the Laravel project root before choosing a token, class, or state:

```bash
node "<skill-path>/scripts/list-tokens.mjs" --json
node "<skill-path>/scripts/list-component-classes.mjs" button switch --json
```

The scripts read `vendor/jetcar/frame` (including a Composer-configured vendor directory) or a Frame checkout. Use `--dir` for an explicit package/styles directory. They do not fetch or modify CSS. Preserve exact variable names from the result: Button uses `--jds-button-bg`, while Switch uses `--switch-control-bg-checked`.

Read [DESIGN.md](https://frame.jetcar.co.kr/DESIGN.md) for the visual contract and [theming](https://frame.jetcar.co.kr/llms/getting-started/theming.md) for overrides. The default is light; use `data-jds-theme="dark"` on the HTML root for dark mode. Use the same tokens in both modes.

```css
.app-canvas {
    background-color: var(--jds-background);
    color: var(--jds-foreground);
}

.order-layout {
    display: grid;
    gap: calc(var(--jds-spacing) * 4);
}
```

Apply `app-canvas` to the body or an application wrapper. Do not paste light-theme raw values into an unlayered `:root` block: that can override dark tokens. Do not redeclare a base component's background merely to demonstrate a token: an unlayered override can hide hover, pressed, disabled, or invalid styling.

Public CSS uses BEM (`jds-button`, `jds-button--primary`, `jds-card__header`) and semantic token pairs (`--jds-surface` / `--jds-surface-foreground`). Preserve the packaged component defaults unless the task asks for a customization. Do not require Tailwind in an application using Frame. Use a small application layout class when layout CSS is necessary, keeping it distinct from component styles.

## Verify the result

Verify the behavior changed by the task in the actual Laravel page:

- Confirm CSS, JS modules, and fonts load; inspect computed styles in light and dark modes when changing visual behavior.
- Check the accessible label and actual focused element, keyboard activation, disabled/read-only behavior, and error/description association.
- Submit and reset forms; assert the real names and values, including checkbox absence when unchecked and multi-select array names. Confirm server validation and old values survive the expected redirect.
- For async work, test success and failure, repeated activation, loading recovery, and the resulting data rather than only a spinner.
- For overlays, test the trigger, Escape and permitted outside-click behavior, focus return, opening/closing transitions, and reduced motion.

Report what was actually rendered and exercised, and identify any behavior not verified. A Blade compile or document fetch alone does not establish that the screen works.
