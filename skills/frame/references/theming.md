# Global styling and themes

Use this for app-wide visual changes. It is part of the `frame` skill, not a second install. For an isolated layout tweak, use an application class instead. For a named theme, continue with [theme-recipe.md](theme-recipe.md).

## Inspect the installed source

Run the scripts with the Laravel app as the working directory; the script path is inside the installed skill folder:

```bash
node "<skill-path>/scripts/list-tokens.mjs" --json
node "<skill-path>/scripts/list-tokens.mjs" --mode dark
node "<skill-path>/scripts/list-tokens.mjs" --names
node "<skill-path>/scripts/list-component-classes.mjs"
node "<skill-path>/scripts/list-component-classes.mjs" button switch --json
node "<skill-path>/scripts/list-component-classes.mjs" button --css
```

Both commands accept `--dir vendor/jetcar/frame` or a direct styles-directory path. Automatic discovery also reads Composer's `config.vendor-dir`, and recognizes a Frame checkout. An unavailable package is an error, not a reason to substitute a remote version. Output includes the resolved source path and version when Composer records one.

Token output preserves selectors, mode, and declarations. `--mode dark` shows the dark declarations only; shared values still apply in a browser. `--names` deduplicates names. Values such as `var()` and `color-mix()` are not computed colors.

The component tool reads the selected stylesheet: public `jds-` classes, state and slot selectors, pseudo-elements, custom-property declarations with context, and referenced theme/other variables. It does not expand imports or claim to describe every inherited rule. For shared field/focus styling, inspect the referenced base/component files as well. `--css` includes the original CSS, and an unsupported stylesheet name fails with a nonzero exit code.

Never edit installed `vendor` CSS or copy the whole library into the app to theme it. Put the smallest necessary overrides in application CSS.

## Choose the smallest change

| Request | Change |
| --- | --- |
| App-wide brand color, roundness, shadows | Semantic theme tokens |
| A specific component's colors | Its actual CSS custom properties on the component class |
| Global typography, outline, or geometry | Public BEM selectors in the app component layer |
| An additional app-specific button style | An app class via Blade's `class` attribute |
| A named visual identity | Light/dark tokens and component overrides in a theme folder |
| An existing preset in new colors | Override that preset's palette while preserving its component shapes and motion |

Not every component has the same custom-property API. Do not invent `--jds-*` names from another component: Switch's local variables intentionally include names such as `--switch-control-bg-checked`.

## Cascade order with automatic assets

Frame uses `jds-theme`, `jds-base`, and `jds-components`. Its stylesheet is inserted at the end of `<head>`, so app CSS commonly appears earlier in the document. Declare an explicit order in the app stylesheet instead of relying on it loading last:

```css
@layer jds-theme, jds-base, jds-components, frame-app-theme, frame-app-components;

@layer frame-app-theme {
  :root { --jds-radius: 0.375rem; }
}

@layer frame-app-components {
  .jds-card--default {
    border: var(--jds-border-width) solid var(--jds-border);
  }
}
```

The last two layers outrank Frame defaults even when its CSS appears later. Unlayered declarations outrank all these layers; inspect and resolve old conflicting overrides rather than adding `!important`.

Use tokens for state colors so the base rules continue painting hover, pressed, and focus states:

```css
@layer frame-app-components {
  .jds-button--primary {
    --jds-button-bg: var(--jds-foreground);
    --jds-button-bg-hover: color-mix(in oklab, var(--jds-foreground) 88%, var(--jds-background));
    --jds-button-bg-pressed: color-mix(in oklab, var(--jds-foreground) 80%, var(--jds-background));
    --jds-button-fg: var(--jds-background);
  }
}
```

A direct `.jds-button { background: … }` override would also win over the base hover/pressed colors; avoid that when component variables solve the request.

## Additional app styles

Do not invent a PHP variant such as `variant="brand"`; Button validates its supported variant names. Pass an additional app class:

```blade
<x-jds::button class="brand-button">확인</x-jds::button>
```

```css
@layer frame-app-components {
  .jds-button.brand-button {
    --jds-button-bg: var(--jds-success);
    --jds-button-bg-hover: var(--jds-success-hover);
    --jds-button-bg-pressed: var(--jds-success-hover);
    --jds-button-fg: var(--jds-success-foreground);
  }
}
```

This is a visual example; use a semantic Button variant for actual action priority and destructive meaning.

## Preserve modes, states, and composition

- Define mode-specific palette, foreground, and shadow values for light and dark. A late `:root` override also affects dark mode. Background/foreground pairs must remain readable, including soft colors and invalid text.
- Apply theme tokens on `<html>`. Inherited token formulas are resolved where defined, so a nested token override may not recalculate root-derived soft/hover colors. Root-level tokens also reach floating content.
- Retain `data-jds-theme="light|dark"`. Use a separate `data-frame-theme="studio"` CSS selector for a theme name; this custom attribute does not install or load CSS by itself. Do not invent runtime support for arbitrary mode names.
- Keep defaults and modifiers intact. Add a border to `.jds-card--default` rather than every `.jds-card` if transparent cards must stay borderless.
- Match the base selector when changing a state: native pseudo-classes and documented data attributes, the existing hover media query, and component-specific focus-visible fallbacks. Do not add unsupported state attributes to make a screenshot match.
- Preserve focus rings. On Button the ring is a box shadow; a later blanket `box-shadow` would replace it. Compose or restrict new shadows and verify keyboard focus in the browser. Use transparent zero shadows for shadow tokens where appropriate; `none` is not a valid shadow-list fragment everywhere.
- If the look changes to a raised/outlined/pressed material, apply the same logic to all affected on states: primary/toggle buttons, checked Checkbox/Radio/Switch, tab/segment indicators, Slider and Progress/Meter fills, and selected calendar days. Inspect pseudo-elements first so a new effect does not replace a checkmark or thumb.
- Preserve disabled, read-only, invalid, and reduced-motion behavior. If adding a new transition, include `prefers-reduced-motion` and the relevant component's `data-reduce-motion` contract. Do not remove JavaScript state or ARIA to change a visual.
- Keep app text sizing, tracking, and line-height unless the request actually changes typography. Do not bring Tailwind or `@apply` into Frame consumer styles.

## Verify the requested change

Build the app's CSS if it has a build pipeline. In both modes, inspect actual computed styles and exercise the affected component states: rest, hover, pressed, keyboard focus, disabled, pending, invalid, and selected. Test floating surfaces, backdrop, and soft/status colors if the palette changes. Verify reduced motion when motion changes. Update the app's DESIGN.md to describe the resulting tokens and rules.

See [the human guide](https://frame.jetcar.co.kr/llms/getting-started/theming-for-agents.md) and [Frame DESIGN.md](https://frame.jetcar.co.kr/DESIGN.md).
