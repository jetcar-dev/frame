import {highlight} from 'fumadocs-core/highlight';
import {CodeBlock, Pre} from 'fumadocs-ui/components/codeblock';
import {FieldPreviewFrame} from '@/components/field-preview-frame';
import {ProgressExample} from '@/components/progress-example';
import {
  readBladeExample,
  readOverlayPreview,
  readPlayground,
  readPreviewAssets,
  renderBladeExample,
  type BladeExampleComponent,
  type BladeExampleName,
} from '@/lib/blade-examples';
import {previewLargeViewport, previewMediumViewport, previewSmallViewport} from '@/lib/preview-breakpoints';

type ExampleProps<Component extends BladeExampleComponent> = {
  name: BladeExampleName<Component>;
  label: string;
};

const scrollShadowPreviewHeights: Record<string, number> = {
  usage: 280,
  orientation: 490,
  size: 280,
  'with-card': 500,
  'hide-scroll-bar': 280,
  'visibility-change': 550,
  'custom-styles': 232,
};

function applyPreviewBreakpoints(styles: string) {
  return styles
    .replaceAll(`@media ${previewSmallViewport} {`, ':where(:root[data-preview-sm]) {')
    .replaceAll(`@media ${previewMediumViewport} {`, ':where(:root[data-preview-md]) {')
    .replaceAll(`@media ${previewLargeViewport} {`, ':where(:root[data-preview-lg]) {');
}

const dropZonePreviewHeights: Record<string, number> = {usage:360,'with-file-list':630,'compact-file-list':360,'image-only':360,'max-size-limit':360,'multiple-files':360,disabled:360,'custom-icon':360,'custom-triggers':760,controlled:450,form:450};

async function BladeExample<Component extends BladeExampleComponent>({
  component, name, label,
}: ExampleProps<Component> & {component: Component}) {
  const hasProgressPlayground = name === 'usage'
    && (component === 'meter' || component === 'progress-bar' || component === 'progress-circle');
  const hasFieldPlayground = hasProgressPlayground || (name === 'usage'
    && (component === 'calendar' || component === 'checkbox' || component === 'date-field' || component === 'input' || component === 'textarea' || component === 'textfield'
      || component === 'radio-group' || component === 'spinner' || component === 'switch' || component === 'time-field'));
  const hasTogglePlayground = name === 'usage' && (component === 'toggle-button' || component === 'toggle-button-group');
  const hasPlayground = hasFieldPlayground || hasTogglePlayground || (name === 'usage' && component === 'button');
  const hasPickerPopover = component === 'select' || component === 'autocomplete' || component === 'combo-box';
  const hasDatePicker = component === 'date-picker' || component === 'date-range-picker';
  const hasDropdown = component === 'dropdown';
  const hasOverlay = component === 'drawer' || component === 'modal' || component === 'alert-dialog' || component === 'sheet';
  const hasSubmenu = hasDropdown && (name === 'with-submenus' || name === 'with-custom-submenu-indicator');
  const hasResizablePreview = component === 'accordion' || component === 'disclosure' || component === 'disclosure-group' || component === 'alert' || component === 'button-group' || (component === 'toggle-button-group' && !hasPlayground)
    || (component === 'alert-dialog' && (name === 'controlled' || name === 'close-methods' || name === 'dismiss-behavior' || name === 'custom-portal'))
    || component === 'checkbox-group' || component === 'number-field' || component === 'list-box' || hasPickerPopover || (component === 'textarea' && name === 'rows')
    || ((component === 'calendar' || component === 'date-field' || component === 'radio-group' || component === 'time-field') && !hasPlayground)
    || (component === 'switch' && name === 'form') || component === 'slider' || component === 'range-calendar'
    || component === 'drop-zone' || component === 'stepper'
    || component === 'tag-group' || component === 'search-field'
    || (component === 'list-view' && name !== 'with-action-bar');
  const hasForm = (hasOverlay && name === 'with-form') || (component === 'card' && name === 'with-form') || (component === 'input' && name === 'action-types')
    || (component === 'drop-zone' && name === 'form')
    || (hasPickerPopover && (name === 'required' || name === 'on-surface'))
    || (component === 'combo-box' && (name === 'allows-custom-value' || name === 'form-value' || name === 'validation-behavior' || name === 'custom-validation'))
    || (component === 'range-calendar' && name === 'booking-calendar')
    || ((component === 'checkbox' || component === 'switch') && name === 'form')
    || ((component === 'checkbox-group' || component === 'radio-group') && name === 'validation')
    || ((component === 'date-field' || component === 'number-field' || component === 'time-field' || hasDatePicker)
      && (name === 'form-example' || name === 'with-validation'))
    || (component === 'search-field' && name === 'form-example')
    || (component === 'input-otp' && ['on-complete', 'form-example', 'with-validation'].includes(name));
  const PreviewFrame = hasFieldPlayground || hasTogglePlayground || hasResizablePreview ? FieldPreviewFrame : 'iframe';
  const [blade, html, {font, theme, base, styles, script, previewStyles}, playground, overlayPreview] = await Promise.all([
    readBladeExample(component, name),
    renderBladeExample(component, name),
    readPreviewAssets(component),
    hasPlayground ? readPlayground(component) : '',
    hasOverlay ? readOverlayPreview() : '',
  ]);
  const source = blade.trim();
  const canExpandCode = hasPlayground || source.split('\n').length > 5;
  // Package breakpoints follow the page viewport. Demo layout can still use the iframe width.
  const componentStyles = applyPreviewBreakpoints(styles);
  const followsPageViewport = component === 'alert' || (component === 'skeleton' && name === 'animation-types')
    || (component === 'progress-bar' && name === 'custom-value');
  const exampleHtml = followsPageViewport ? applyPreviewBreakpoints(html) : html;
  const previewHtml = hasPlayground ? `<div class="demo-actions">${html}</div>` : exampleHtml;
  const isTallUsage = name === 'usage' && !hasPickerPopover;
  const previewMinHeight = component === 'accordion' && name === 'usage' ? 464
    : component === 'disclosure' && ['usage', 'custom-attributes'].includes(name) ? 480
    : component === 'disclosure-group' && ['usage', 'controlled'].includes(name) ? (name === 'controlled' ? 590 : 530)
    : component === 'stepper' ? ({'package-tracking': 640, sizes: 400, 'custom-color': 540} as Record<string, number>)[name] ?? 360
    : component === 'drop-zone' ? dropZonePreviewHeights[name] ?? 360
    : hasDropdown ? (name === 'with-section-level-selection' ? 560 : hasSubmenu ? 448 : name === 'usage' ? 400 : 360)
    : hasPickerPopover
    ? (component === 'autocomplete' ? (name === 'scrolling' ? 480 : 420) : 360)
    : (isTallUsage ? 340 : 220);
  // Keep room for a six-week calendar below the field without resizing the frame on open.
  const datePickerPreviewHeight = hasDatePicker && name !== 'disabled'
    ? previewMinHeight / 2 + 360
    : undefined;
  const resizablePreview = `<div id="resizable-preview" style="display: flex; justify-content: center; width: 100%;">${exampleHtml}</div>
    <script type="module">
      const content = document.getElementById('resizable-preview');
      function sendPreviewHeight() {
        const bodyStyle = getComputedStyle(document.body);
        const height = Math.max(${previewMinHeight}, Math.ceil(content.getBoundingClientRect().height
          + parseFloat(bodyStyle.paddingBlockStart) + parseFloat(bodyStyle.paddingBlockEnd)));
        window.parent.postMessage({type: 'jds:field-preview-height', height}, '*');
      }
      const observer = new ResizeObserver(sendPreviewHeight);
      observer.observe(content);
      window.addEventListener('message', (event) => {
        if (event.source === window.parent && event.data?.type === 'jds:field-preview-measure') sendPreviewHeight();
      });
    </script>`;
  // Fragment links in srcdoc otherwise resolve against the parent document's URL.
  const localFragments = component === 'link' || component === 'breadcrumbs' || component === 'card' || component === 'input-otp' ? `<script>
      for (const link of document.querySelectorAll('a[href^="#"]')) {
        link.setAttribute('href', new URL(link.getAttribute('href'), document.URL).href);
      }
    </script>` : '';
  const code = await highlight(source, {
    lang: 'blade',
    themes: {light: 'github-light', dark: 'github-dark'},
    defaultColor: false,
    components: {pre: Pre},
  });
  const srcDoc = `<!doctype html>
    <html lang="ko">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
      @layer jds-theme, jds-base, jds-components;
      @layer jds-theme {
        ${font.replace('./PretendardVariable.woff2', '/fonts/PretendardVariable.woff2')}
        ${theme}
      }
      ${hasOverlay || component === 'popover' ? `
        @font-face {
          font-family: "JetBrains Mono Variable";
          src: url("/fonts/JetBrainsMonoVariable.woff2") format("woff2");
          font-weight: 100 800;
          font-display: swap;
        }
        :root { --jds-font-mono: "JetBrains Mono Variable", ui-monospace, monospace; }
        code, kbd { font-family: var(--jds-font-mono); }
      ` : ''}
      @layer jds-base { ${base} }
      @layer jds-components { ${componentStyles} }
      :root {
        color-scheme: var(--jds-color-scheme);
        font-synthesis: none;
        text-rendering: optimizeLegibility;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
      }
      body {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-content: center;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
        min-height: 100vh;
        margin: 0;
        padding: 16px;
        color: var(--jds-foreground);
        font-family: "Pretendard Variable", "Pretendard", system-ui, sans-serif;
      }
      body:is([data-component="card"], [data-component="surface"]) { line-height: 1.5; }
      body:is([data-component="calendar"], [data-component="range-calendar"]) :is(.jds-calendar, .jds-range-calendar) {
        color: color-mix(in oklab, var(--jds-foreground) 90%, transparent);
      }
      body:is([data-component="accordion"], [data-component="slider"]) { padding: 32px; color: color-mix(in oklab, var(--jds-foreground) 90%, transparent); }
      body[data-component="drop-zone"] { min-height: ${previewMinHeight}px; padding: 24px; background-color: var(--jds-background); }
      body[data-component="stepper"] { min-height: ${previewMinHeight}px; padding: 40px; line-height: 1.5; background-color: var(--jds-background); }
      body[data-component="stepper"] #resizable-preview { overflow-x: auto; justify-content: safe center !important; }
      body[data-component="stepper"] #resizable-preview > * { flex-shrink: 0; }
      @media (width >= 40rem) { body[data-component="drop-zone"] { padding: 40px; } }
      :where(:root[data-preview-sm]) body:is([data-component="calendar"], [data-component="range-calendar"], [data-component="select"], [data-component="autocomplete"], [data-component="combo-box"]):not([data-playground]) { padding: 32px; }
      body:is([data-component="select"], [data-component="autocomplete"], [data-component="combo-box"]) { align-content: start; padding-block-start: 32px; }
      body:is([data-component="date-picker"], [data-component="date-range-picker"]) { min-height: ${previewMinHeight}px; }
      body[data-component="dropdown"]:not([data-example="usage"]) { align-content: start; padding-block-start: 48px; }
      body[data-component="select"][data-example="controlled-open-state"] { align-content: end; padding-block-end: 32px; }
      body[data-component="item-card"]:is([data-example="wallet-card"], [data-example="email-setting"], [data-example="with-select"], [data-example="with-multi-select"]) {
        align-content: start;
        padding-block-start: 24px;
      }
      body[data-component="link"] { line-height: 1.75; }
      body[data-component="segment"] > div { max-inline-size: 100%; }
      body[data-component="list-view"][data-example="with-action-bar"] { align-content: start; }
      @media (width < 20rem) { body[data-component="pagination"] { padding-inline: 4px; } }
      body:is([data-component="alert"], [data-component="button-group"]) { padding-inline: 20px; }
      :where(:root[data-preview-sm]) body:is([data-component="alert"], [data-component="button-group"], [data-component="toggle-button-group"]):not([data-playground]) { padding: 32px; }
      body:is([data-component="button-group"], [data-component="meter"], [data-component="progress-bar"], [data-component="toggle-button"], [data-component="toggle-button-group"]) { color: color-mix(in oklab, var(--jds-foreground) 90%, transparent); }
      :where(:root[data-preview-sm]) body[data-component="avatar"][data-example="variants"] { padding: 32px; }
      :where(:root[data-preview-sm]) body[data-component="badge"][data-example="variants"] { padding: 32px; }
      :where(:root[data-preview-sm]) body[data-component="chip"][data-example="variants"] { padding: 32px; }
      :where(:root[data-preview-sm]) body[data-component="kbd"]:is([data-example="variants"], [data-example="instructional"]) { padding: 32px; }
      :where(:root[data-preview-sm]) body[data-component="link"][data-example="underline-and-offset"] { padding: 32px; }
      @media (width >= 34rem) {
        body:is([data-component="card"], [data-component="surface"]) { padding: 32px; }
      }
      :where(:root[data-preview-sm]) body:is([data-component="checkbox-group"], [data-component="date-field"], [data-component="number-field"], [data-component="radio-group"], [data-component="time-field"]):not([data-playground]) { padding: 32px; }
      :where(:root[data-preview-sm]) body[data-component="switch"]:not([data-playground]) { padding: 32px; }
      :where(:root[data-preview-sm]) body[data-component="skeleton"] { padding: 32px; }
      :where(:root[data-preview-sm]) body:is([data-component="meter"], [data-component="progress-bar"], [data-component="progress-circle"]):not([data-playground]) { padding: 32px; }
      :where(:root[data-preview-sm]) body:is([data-component="input"], [data-component="textarea"]) { padding: 32px; }
      body[data-playground] { display: block; padding: 0; }
      .demo-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 12px;
      }
      body[data-playground] .demo-actions {
        min-height: 100vh;
        box-sizing: border-box;
        padding: 32px;
      }
      body[data-component="button"]:is([data-example="full-width"], [data-example="social"]) {
        display: grid;
        grid-template-columns: minmax(0, min(100%, var(--demo-width)));
        justify-items: stretch;
      }
      body[data-example="full-width"] { --demo-width: 400px; }
      body[data-example="social"] { --demo-width: 20rem; }
      ${previewStyles}
    </style>
    <script>
      const previewRoot = document.documentElement;
      const colorMode = matchMedia('(prefers-color-scheme: dark)');
      const previewSizes = [
        matchMedia('${previewSmallViewport}'),
        matchMedia('${previewMediumViewport}'),
        matchMedia('${previewLargeViewport}'),
      ];
      let previewTheme;
      let hasPageViewport = false;
      const syncTheme = () => {
        previewRoot.dataset.jdsTheme = previewTheme ?? (colorMode.matches ? 'dark' : 'light');
      };
      const syncViewport = (small, medium, large) => {
        previewRoot.toggleAttribute('data-preview-sm', small);
        previewRoot.toggleAttribute('data-preview-md', medium);
        previewRoot.toggleAttribute('data-preview-lg', large);
      };
      const syncFrameViewport = () => {
        if (!hasPageViewport) syncViewport(...previewSizes.map(size => size.matches));
      };
      window.addEventListener('message', (event) => {
        if (event.source !== window.parent) return;
        ${component === 'popover' ? `if (event.data?.type === 'jds:popover-preview-viewport') {
          document.dispatchEvent(new CustomEvent('jds:popover-viewport-change', {detail: event.data.bounds}));
          return;
        }` : ''}
        if (event.data?.type !== 'jds:blade-preview-settings') return;
        const {theme, smallViewport, mediumViewport, largeViewport} = event.data;
        if (theme !== 'dark' && theme !== 'light') return;
        previewTheme = theme;
        hasPageViewport = true;
        syncTheme();
        syncViewport(smallViewport === true, mediumViewport === true, largeViewport === true);
      });
      colorMode.addEventListener('change', syncTheme);
      previewSizes.forEach(size => size.addEventListener('change', syncFrameViewport));
      syncTheme();
      syncFrameViewport();
      window.parent.postMessage({type: 'jds:blade-preview-settings-request'}, '*');
    </script>
    <body data-component="${component}" data-example="${name}" ${hasPlayground ? 'data-playground' : ''}>
      ${hasResizablePreview ? resizablePreview : previewHtml}
      ${localFragments}${playground}${overlayPreview ? `<script>${overlayPreview}</script>` : ''}${script ? `<script>${script}</script>` : ''}
    </body>
    </html>`;

  const frame = {
    className: isTallUsage ? 'jds-demo-stage jds-demo-stage--usage' : 'jds-demo-stage',
    'data-example': `${component}.${name}`,
    loading: name === 'usage' ? 'eager' : 'lazy',
    sandbox: component === 'action-bar' || (component === 'list-view' && name === 'with-action-bar') ? 'allow-scripts allow-forms allow-downloads'
      : hasForm ? 'allow-scripts allow-forms' : 'allow-scripts',
    srcDoc,
    style: datePickerPreviewHeight ? {height: datePickerPreviewHeight}
      : component === 'popover' ? {minHeight: name === 'interactive' ? 400 : 340}
      : component === 'context-menu' ? {height: 520}
      : component === 'segment' ? {height: 360}
      : component === 'action-bar' ? {height: 540}
      : component === 'cell-select' ? {height: name === 'font-family' ? 430 : 360}
      : component === 'cell-switch' ? {height: 360}
        : component === 'drop-zone' ? {height: dropZonePreviewHeights[name] ?? 360}
        : component === 'list-view' ? {height: ({usage: 417, 'with-action-bar': 615, variants: 346, 'selection-modes': 382, disabled: 309} as Record<string, number>)[name] ?? 417}
        : component === 'item-card-group' ? {height: ({usage: 660, 'linked-accounts': 360, 'wallet-list': 460, variants: 560, list: 360, grid: 360, 'grid-three-columns': 360, 'with-header': 400, 'multiple-sections': 490, pressable: 400, 'notification-preferences': 400, 'permission-levels': 400} as Record<string, number>)[name] ?? 400}
      : component === 'item-card' ? {minHeight: ['variants', 'wallet-card'].includes(name) ? 420 : ['with-select', 'with-multi-select', 'email-setting'].includes(name) ? 280 : ['device-list', 'vertical-stack'].includes(name) ? 280 : 180}
      : component === 'table' ? {minHeight: ({usage: 320, 'secondary-variant': 320, 'empty-state': 300,
          'expandable-rows': 420, pagination: 400, 'column-resizing': 420, 'tanstack-table': 420, 'custom-cells': 420} as Record<string, number>)[name] ?? 380}
      : component === 'scroll-shadow' ? {height: scrollShadowPreviewHeights[name]}
      : component === 'input-otp' && name === 'form-example' ? {minHeight: 280}
      : component === 'avatar-group' && (name === 'sizes' || name === 'overlap') ? {minHeight: 320}
      : hasPickerPopover || hasDropdown ? {minHeight: previewMinHeight} : undefined,
    title: label,
  } as const;
  const codeId = `${component}-code-${name}`;

  return (
    <div className="jds-demo-card not-prose my-6">
      {hasProgressPlayground ? <ProgressExample frame={frame} source={source} initialCode={code} codeId={codeId} /> : (
        <>
          {hasOverlay ? <FieldPreviewFrame {...frame} fullscreenOverlay /> : <PreviewFrame {...frame} />}
          <div className="jds-demo-code" id={codeId}>
            <CodeBlock data-line-numbers className="jds-demo-code-block" viewportProps={{'aria-label': 'Blade 코드'}}>
              {code}
            </CodeBlock>
          </div>
        </>
      )}
      {canExpandCode && (
        <details className="jds-demo-code-toggle">
          <summary aria-controls={codeId}>
            <span className="jds-demo-code-more">코드 보기</span>
            <span className="jds-demo-code-less">코드 접기</span>
          </summary>
        </details>
      )}
    </div>
  );
}

export function DisclosureExample(props: ExampleProps<'disclosure'>) {
  return <BladeExample component="disclosure" {...props} />;
}

export function TabsExample(props: ExampleProps<'tabs'>) {
  return <BladeExample component="tabs" {...props} />;
}

export function DrawerExample(props: ExampleProps<'drawer'>) {
  return <BladeExample component="drawer" {...props} />;
}

export function PopoverExample(props: ExampleProps<'popover'>) {
  return <BladeExample component="popover" {...props} />;
}

export function SheetExample(props: ExampleProps<'sheet'>) {
  return <BladeExample component="sheet" {...props} />;
}

export function ToastExample(props: ExampleProps<'toast'>) {
  return <BladeExample component="toast" {...props} />;
}

export function TooltipExample(props: ExampleProps<'tooltip'>) {
  return <BladeExample component="tooltip" {...props} />;
}

export function TagGroupExample(props: ExampleProps<'tag-group'>) {
  return <BladeExample component="tag-group" {...props} />;
}

export function AlertDialogExample(props: ExampleProps<'alert-dialog'>) {
  return <BladeExample component="alert-dialog" {...props} />;
}

export function ModalExample(props: ExampleProps<'modal'>) {
  return <BladeExample component="modal" {...props} />;
}

export function PaginationExample(props: ExampleProps<'pagination'>) {
  return <BladeExample component="pagination" {...props} />;
}

export function DisclosureGroupExample(props: ExampleProps<'disclosure-group'>) {
  return <BladeExample component="disclosure-group" {...props} />;
}

export function BreadcrumbsExample(props: ExampleProps<'breadcrumbs'>) {
  return <BladeExample component="breadcrumbs" {...props} />;
}

export function AccordionExample(props: ExampleProps<'accordion'>) {
  return <BladeExample component="accordion" {...props} />;
}

export function ActionBarExample(props: ExampleProps<'action-bar'>) {
  return <BladeExample component="action-bar" {...props} />;
}

export function CellSelectExample(props: ExampleProps<'cell-select'>) {
  return <BladeExample component="cell-select" {...props} />;
}

export function CellSwitchExample(props: ExampleProps<'cell-switch'>) {
  return <BladeExample component="cell-switch" {...props} />;
}

export function TableExample(props: ExampleProps<'table'>) {
  return <BladeExample component="table" {...props} />;
}

export function AlertExample(props: ExampleProps<'alert'>) {
  return <BladeExample component="alert" {...props} />;
}

export function AvatarExample(props: ExampleProps<'avatar'>) {
  return <BladeExample component="avatar" {...props} />;
}

export function AvatarGroupExample(props: ExampleProps<'avatar-group'>) {
  return <BladeExample component="avatar-group" {...props} />;
}

export function BadgeExample(props: ExampleProps<'badge'>) {
  return <BladeExample component="badge" {...props} />;
}

export function ButtonExample(props: ExampleProps<'button'>) {
  return <BladeExample component="button" {...props} />;
}

export function ButtonGroupExample(props: ExampleProps<'button-group'>) {
  return <BladeExample component="button-group" {...props} />;
}

export function ToolbarExample(props: ExampleProps<'toolbar'>) {
  return <BladeExample component="toolbar" {...props} />;
}

export function DropdownExample(props: ExampleProps<'dropdown'>) {
  return <BladeExample component="dropdown" {...props} />;
}

export function ContextMenuExample(props: ExampleProps<'context-menu'>) {
  return <BladeExample component="context-menu" {...props} />;
}

export function SegmentExample(props: ExampleProps<'segment'>) {
  return <BladeExample component="segment" {...props} />;
}

export function ToggleButtonExample(props: ExampleProps<'toggle-button'>) {
  return <BladeExample component="toggle-button" {...props} />;
}

export function ToggleButtonGroupExample(props: ExampleProps<'toggle-button-group'>) {
  return <BladeExample component="toggle-button-group" {...props} />;
}

export function CardExample(props: ExampleProps<'card'>) {
  return <BladeExample component="card" {...props} />;
}

export function CheckboxExample(props: ExampleProps<'checkbox'>) {
  return <BladeExample component="checkbox" {...props} />;
}

export function CheckboxGroupExample(props: ExampleProps<'checkbox-group'>) {
  return <BladeExample component="checkbox-group" {...props} />;
}

export function ChipExample(props: ExampleProps<'chip'>) {
  return <BladeExample component="chip" {...props} />;
}

export function CloseButtonExample(props: ExampleProps<'close-button'>) {
  return <BladeExample component="close-button" {...props} />;
}

export function DescriptionExample(props: ExampleProps<'description'>) {
  return <BladeExample component="description" {...props} />;
}

export function FieldErrorExample(props: ExampleProps<'field-error'>) {
  return <BladeExample component="field-error" {...props} />;
}

export function ErrorMessageExample(props: ExampleProps<'error-message'>) {
  return <BladeExample component="error-message" {...props} />;
}

export function InputOtpExample(props: ExampleProps<'input-otp'>) {
  return <BladeExample component="input-otp" {...props} />;
}

export function ScrollShadowExample(props: ExampleProps<'scroll-shadow'>) {
  return <BladeExample component="scroll-shadow" {...props} />;
}

export function SearchFieldExample(props: ExampleProps<'search-field'>) {
  return <BladeExample component="search-field" {...props} />;
}

export function InputExample(props: ExampleProps<'input'>) {
  return <BladeExample component="input" {...props} />;
}

export function InputGroupExample(props: ExampleProps<'input-group'>) {
  return <BladeExample component="input-group" {...props} />;
}

export function NumberFieldExample(props: ExampleProps<'number-field'>) {
  return <BladeExample component="number-field" {...props} />;
}

export function KbdExample(props: ExampleProps<'kbd'>) {
  return <BladeExample component="kbd" {...props} />;
}

export function LabelExample(props: ExampleProps<'label'>) {
  return <BladeExample component="label" {...props} />;
}

export function LinkExample(props: ExampleProps<'link'>) {
  return <BladeExample component="link" {...props} />;
}

export function MeterExample(props: ExampleProps<'meter'>) {
  return <BladeExample component="meter" {...props} />;
}

export function ProgressBarExample(props: ExampleProps<'progress-bar'>) {
  return <BladeExample component="progress-bar" {...props} />;
}

export function ProgressCircleExample(props: ExampleProps<'progress-circle'>) {
  return <BladeExample component="progress-circle" {...props} />;
}

export function RadioGroupExample(props: ExampleProps<'radio-group'>) {
  return <BladeExample component="radio-group" {...props} />;
}

export function SeparatorExample(props: ExampleProps<'separator'>) {
  return <BladeExample component="separator" {...props} />;
}

export function SkeletonExample(props: ExampleProps<'skeleton'>) {
  return <BladeExample component="skeleton" {...props} />;
}

export function SliderExample(props: ExampleProps<'slider'>) {
  return <BladeExample component="slider" {...props} />;
}

export function SpinnerExample(props: ExampleProps<'spinner'>) {
  return <BladeExample component="spinner" {...props} />;
}

export function LoaderExample(props: ExampleProps<'loader'>) {
  return <BladeExample component="loader" {...props} />;
}

export function CodeBlockExample(props: ExampleProps<'code-block'>) {
  return <BladeExample component="code-block" {...props} />;
}

export function EmptyStateExample(props: ExampleProps<'empty-state'>) {
  return <BladeExample component="empty-state" {...props} />;
}

export function TimelineExample(props: ExampleProps<'timeline'>) {
  return <BladeExample component="timeline" {...props} />;
}

export function WidgetExample(props: ExampleProps<'widget'>) {
  return <BladeExample component="widget" {...props} />;
}

export function ItemCardExample(props: ExampleProps<'item-card'>) {
  return <BladeExample component="item-card" {...props} />;
}

export function ItemCardGroupExample(props: ExampleProps<'item-card-group'>) {
  return <BladeExample component="item-card-group" {...props} />;
}

export function SurfaceExample(props: ExampleProps<'surface'>) {
  return <BladeExample component="surface" {...props} />;
}

export function SwitchExample(props: ExampleProps<'switch'>) {
  return <BladeExample component="switch" {...props} />;
}

export function TextAreaExample(props: ExampleProps<'textarea'>) {
  return <BladeExample component="textarea" {...props} />;
}

export function TextFieldExample(props: ExampleProps<'textfield'>) {
  return <BladeExample component="textfield" {...props} />;
}

export function DateFieldExample(props: ExampleProps<'date-field'>) {
  return <BladeExample component="date-field" {...props} />;
}

export function DatePickerExample(props: ExampleProps<'date-picker'>) {
  return <BladeExample component="date-picker" {...props} />;
}

export function DateRangePickerExample(props: ExampleProps<'date-range-picker'>) {
  return <BladeExample component="date-range-picker" {...props} />;
}

export function CalendarExample(props: ExampleProps<'calendar'>) {
  return <BladeExample component="calendar" {...props} />;
}

export function RangeCalendarExample(props: ExampleProps<'range-calendar'>) {
  return <BladeExample component="range-calendar" {...props} />;
}

export function SelectExample(props: ExampleProps<'select'>) {
  return <BladeExample component="select" {...props} />;
}

export function ListBoxExample(props: ExampleProps<'list-box'>) {
  return <BladeExample component="list-box" {...props} />;
}

export function ListViewExample(props: ExampleProps<'list-view'>) {
  return <BladeExample component="list-view" {...props} />;
}

export function AutocompleteExample(props: ExampleProps<'autocomplete'>) {
  return <BladeExample component="autocomplete" {...props} />;
}

export function ComboBoxExample(props: ExampleProps<'combo-box'>) {
  return <BladeExample component="combo-box" {...props} />;
}

export function TimeFieldExample(props: ExampleProps<'time-field'>) {
  return <BladeExample component="time-field" {...props} />;
}

export function DropZoneExample(props: ExampleProps<'drop-zone'>) {
  return <BladeExample component="drop-zone" {...props} />;
}

export function StepperExample(props: ExampleProps<'stepper'>) {
  return <BladeExample component="stepper" {...props} />;
}
