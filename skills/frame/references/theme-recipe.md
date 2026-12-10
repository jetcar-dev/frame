# A named light/dark theme

Read [theming.md](theming.md) first. Create a theme in the consumer application's CSS, retaining Frame's Blade and browser behavior. This example extends the installed default theme; it is not a replacement copy of the package.

## Choose and inspect

Read the app's DESIGN.md, ask for missing brand direction only when it materially changes the result, and inspect installed tokens/classes with the skill's read-only scripts. Translate the requested feel into palette, density, radius, shadow, and interaction decisions. Keep the app's fonts, line-height, and letter spacing unless asked to change them.

The `studio` example uses neutral surfaces, violet emphasis, smaller corners, and a thin default-card border. It preserves Frame's semantic success/warning/danger palette and existing motions. More expressive material changes need additional state-specific component work as described in theming.md.

## File structure

```text
resources/css/
├── app.css
└── themes/studio/
    ├── index.css
    ├── variables.css
    └── components/
        ├── index.css
        ├── button.css
        └── card.css
```

Use the app's existing CSS pipeline if it has one. For a Laravel app without a frontend build, the same files can live under `public/css`; link `public/css/app.css` as `{{ asset('css/app.css') }}`. Native CSS imports work in this example; no Tailwind or npm install is required.

## App entrypoint

`app.css` declares layer order before importing the theme. Connect this app stylesheet in `<head>`; Frame's automatic stylesheet may appear after it.

```css
@layer jds-theme, jds-base, jds-components, frame-app-theme, frame-app-components;
@import "./themes/studio/index.css";

.app-canvas {
  color-scheme: var(--jds-color-scheme);
  background: var(--jds-background);
  color: var(--jds-foreground);
}
```

`themes/studio/index.css`:

```css
@import "./variables.css" layer(frame-app-theme);
@import "./components/index.css" layer(frame-app-components);
```

## Palette and geometry

`themes/studio/variables.css`:

```css
[data-frame-theme="studio"] {
  --jds-radius: 0.375rem;
  --jds-field-radius: calc(var(--jds-radius) * 1.5);
  --jds-field-border-width: 1px;
}

[data-frame-theme="studio"][data-jds-theme="light"] {
  --jds-accent: oklch(0.48 0.18 285);
  --jds-accent-foreground: var(--jds-white);
  --jds-background: oklch(0.975 0.004 285);
  --jds-foreground: var(--jds-eclipse);
  --jds-muted: oklch(0.52 0.015 285);
  --jds-surface: var(--jds-white);
  --jds-surface-secondary: oklch(0.95 0.006 285);
  --jds-surface-tertiary: oklch(0.92 0.008 285);
  --jds-default: oklch(0.94 0.006 285);
  --jds-default-foreground: var(--jds-eclipse);
  --jds-overlay: var(--jds-surface);
  --jds-overlay-foreground: var(--jds-foreground);
  --jds-backdrop: rgb(0 0 0 / 50%);
  --jds-segment: var(--jds-white);
  --jds-segment-foreground: var(--jds-foreground);
  --jds-field-background: var(--jds-surface);
  --jds-field-foreground: var(--jds-foreground);
  --jds-field-border: var(--jds-border);
  --jds-border: oklch(0.86 0.012 285);
  --jds-separator: oklch(0.90 0.008 285);
  --jds-surface-shadow: 0 1px 3px rgb(0 0 0 / 8%);
  --jds-overlay-shadow: 0 8px 24px rgb(0 0 0 / 14%);
  --jds-field-shadow: 0 0 0 0 transparent;
}

[data-frame-theme="studio"][data-jds-theme="dark"] {
  --jds-accent: oklch(0.78 0.14 285);
  --jds-accent-foreground: var(--jds-eclipse);
  --jds-background: oklch(0.15 0.01 285);
  --jds-foreground: var(--jds-snow);
  --jds-muted: oklch(0.72 0.018 285);
  --jds-surface: oklch(0.22 0.012 285);
  --jds-surface-secondary: oklch(0.26 0.014 285);
  --jds-surface-tertiary: oklch(0.29 0.016 285);
  --jds-default: oklch(0.28 0.015 285);
  --jds-default-foreground: var(--jds-snow);
  --jds-overlay: var(--jds-surface);
  --jds-overlay-foreground: var(--jds-foreground);
  --jds-backdrop: rgb(0 0 0 / 60%);
  --jds-segment: var(--jds-surface-tertiary);
  --jds-segment-foreground: var(--jds-foreground);
  --jds-field-background: var(--jds-surface);
  --jds-field-foreground: var(--jds-foreground);
  --jds-field-border: var(--jds-border);
  --jds-border: oklch(0.38 0.018 285);
  --jds-separator: oklch(0.32 0.016 285);
  --jds-surface-shadow: 0 0 0 0 transparent;
  --jds-overlay-shadow: 0 0 0 1px var(--jds-border) inset;
  --jds-field-shadow: 0 0 0 0 transparent;
}
```

Background/foreground pairs change together. Default derived values such as `--jds-focus`, hover/soft colors, field placeholder, and secondary separators resolve from the new root palette. Override a derived value only if browser contrast/state checks show that it needs adjustment.

## Component overrides

`themes/studio/components/index.css`:

```css
@import "./button.css";
@import "./card.css";
```

`themes/studio/components/button.css` keeps Button's paint/state rules and changes only the existing press-scale variable:

```css
[data-frame-theme="studio"] .jds-button--primary {
  --jds-button-press-scale: 0.985;
}
```

`themes/studio/components/card.css` scopes the border to the default variant so transparent cards remain transparent and borderless:

```css
[data-frame-theme="studio"] .jds-card--default {
  border: var(--jds-border-width) solid var(--jds-border);
}
```

Do not add a direct button background or blanket box shadow merely to apply the new palette; the existing component variables and state CSS already use the changed tokens.

## Activate at the root

```blade
<html lang="ko" data-frame-theme="studio" data-jds-theme="light">
```

Use `data-jds-theme="dark"` for the dark mode, keeping `data-frame-theme="studio"`. The separate name attribute is an application CSS convention; `data-jds-theme` retains Frame's light/dark contract. Include the actual Frame components in a complete page with `</head>` so automatic assets can connect. Do not use only handwritten BEM markup and assume it will trigger asset injection.

Persist the selected mode through the app's existing preference mechanism if needed. A toggle can assign `document.documentElement.dataset.jdsTheme = 'dark'`; naming the theme alone does not load its stylesheet.

## Extend a pre-existing theme

If the app already has a named theme, import its CSS first, then put a brand-palette file in the same app theme layer using that theme's actual root selectors. Preserve its component overrides and motion. Inspect every token it tints, including overlay, fields, borders, scrollbar, charts if present, and soft colors; changing only Accent will not remove the preset's tint elsewhere. Resolve conflicting old unlayered rules in app CSS without modifying package files.

## Complete the change

Verify both modes with actual Blade components, including hover/pressed/focus, disabled/pending/invalid, checked/selected controls, soft/status colors, and open overlays. Inspect contrast at the sizes used by the application, including placeholder/muted/soft text. This example is a starting palette, not a blanket contrast guarantee for every possible component or customization. Preserve reduced-motion handling and existing typography. Update the app's DESIGN.md with the active theme, tokens and intentional differences from Frame defaults.
