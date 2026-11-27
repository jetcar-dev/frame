import {highlight} from 'fumadocs-core/highlight';
import {CodeBlock, Pre} from 'fumadocs-ui/components/codeblock';
import {FieldPreviewFrame} from '@/components/field-preview-frame';
import {ProgressExample} from '@/components/progress-example';
import {
  readBladeExample,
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

function applyPreviewBreakpoints(styles: string) {
  return styles
    .replaceAll(`@media ${previewSmallViewport} {`, ':where(:root[data-preview-sm]) {')
    .replaceAll(`@media ${previewMediumViewport} {`, ':where(:root[data-preview-md]) {')
    .replaceAll(`@media ${previewLargeViewport} {`, ':where(:root[data-preview-lg]) {');
}

async function BladeExample<Component extends BladeExampleComponent>({
  component, name, label,
}: ExampleProps<Component> & {component: Component}) {
  const hasProgressPlayground = name === 'usage'
    && (component === 'meter' || component === 'progress-bar' || component === 'progress-circle');
  const hasFieldPlayground = hasProgressPlayground || (name === 'usage'
    && (component === 'checkbox' || component === 'input' || component === 'textarea' || component === 'textfield'
      || component === 'radio-group' || component === 'spinner' || component === 'switch'));
  const hasPlayground = hasFieldPlayground || (name === 'usage' && component === 'button');
  const hasResizablePreview = component === 'alert' || component === 'button-group' || (component === 'textarea' && name === 'rows')
    || (component === 'radio-group' && !hasPlayground) || (component === 'switch' && name === 'form');
  const hasForm = (component === 'card' && name === 'with-form') || (component === 'input' && name === 'action-types')
    || ((component === 'checkbox' || component === 'switch') && name === 'form') || (component === 'radio-group' && name === 'validation');
  const PreviewFrame = hasFieldPlayground || hasResizablePreview ? FieldPreviewFrame : 'iframe';
  const [blade, html, {font, theme, base, styles, script, previewStyles}, playground] = await Promise.all([
    readBladeExample(component, name),
    renderBladeExample(component, name),
    readPreviewAssets(component),
    hasPlayground ? readPlayground(component) : '',
  ]);
  const source = blade.trim();
  const canExpandCode = hasPlayground || source.split('\n').length > 5;
  // Package breakpoints follow the page viewport. Demo layout can still use the iframe width.
  const componentStyles = applyPreviewBreakpoints(styles);
  const followsPageViewport = component === 'alert' || (component === 'skeleton' && name === 'animation-types')
    || (component === 'progress-bar' && name === 'custom-value');
  const exampleHtml = followsPageViewport ? applyPreviewBreakpoints(html) : html;
  const previewHtml = hasPlayground ? `<div class="demo-actions">${html}</div>` : exampleHtml;
  const resizablePreview = `<div id="resizable-preview" style="display: flex; justify-content: center; width: 100%;">${exampleHtml}</div>
    <script>
      const content = document.getElementById('resizable-preview');
      function sendPreviewHeight() {
        const bodyStyle = getComputedStyle(document.body);
        const height = Math.max(${name === 'usage' ? 340 : 220}, Math.ceil(content.getBoundingClientRect().height
          + parseFloat(bodyStyle.paddingBlockStart) + parseFloat(bodyStyle.paddingBlockEnd)));
        window.parent.postMessage({type: 'jds:field-preview-height', height}, '*');
      }
      new ResizeObserver(sendPreviewHeight).observe(content);
      window.addEventListener('message', (event) => {
        if (event.source === window.parent && event.data?.type === 'jds:field-preview-measure') sendPreviewHeight();
      });
    </script>`;
  // Fragment links in srcdoc otherwise resolve against the parent document's URL.
  const localFragments = component === 'link' ? `<script>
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
      @layer jds-base { ${base} }
      @layer jds-components { ${componentStyles} }
      :root {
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
        color: var(--foreground);
        font-family: "Pretendard Variable", "Pretendard", system-ui, sans-serif;
      }
      body:is([data-component="card"], [data-component="surface"]) { line-height: 1.5; }
      body[data-component="link"] { line-height: 1.75; }
      body:is([data-component="alert"], [data-component="button-group"]) { padding-inline: 20px; }
      :where(:root[data-preview-sm]) body:is([data-component="alert"], [data-component="button-group"]) { padding: 32px; }
      body:is([data-component="button-group"], [data-component="meter"], [data-component="progress-bar"]) { color: color-mix(in oklab, var(--foreground) 90%, transparent); }
      :where(:root[data-preview-sm]) body[data-component="avatar"][data-example="variants"] { padding: 32px; }
      :where(:root[data-preview-sm]) body[data-component="badge"][data-example="variants"] { padding: 32px; }
      :where(:root[data-preview-sm]) body[data-component="chip"][data-example="variants"] { padding: 32px; }
      :where(:root[data-preview-sm]) body[data-component="kbd"]:is([data-example="variants"], [data-example="instructional"]) { padding: 32px; }
      :where(:root[data-preview-sm]) body[data-component="link"][data-example="underline-and-offset"] { padding: 32px; }
      @media (width >= 34rem) {
        body:is([data-component="card"], [data-component="surface"]) { padding: 32px; }
      }
      :where(:root[data-preview-sm]) body[data-component="radio-group"]:not([data-playground]) { padding: 32px; }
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
        previewRoot.dataset.theme = previewTheme ?? (colorMode.matches ? 'dark' : 'light');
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
        if (event.source !== window.parent || event.data?.type !== 'jds:blade-preview-settings') return;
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
    </script>
    <body data-component="${component}" data-example="${name}" ${hasPlayground ? 'data-playground' : ''}>
      ${hasResizablePreview ? resizablePreview : previewHtml}
      ${localFragments}${playground}${script ? `<script>${script}</script>` : ''}
    </body>
    </html>`;

  const frame = {
    className: name === 'usage' ? 'jds-demo-stage jds-demo-stage--usage' : 'jds-demo-stage',
    'data-example': `${component}.${name}`,
    loading: name === 'usage' ? 'eager' : 'lazy',
    sandbox: hasForm ? 'allow-scripts allow-forms' : 'allow-scripts',
    srcDoc,
    title: label,
  } as const;
  const codeId = `${component}-code-${name}`;

  return (
    <div className="jds-demo-card not-prose my-6">
      {hasProgressPlayground ? <ProgressExample frame={frame} source={source} initialCode={code} codeId={codeId} /> : (
        <>
          <PreviewFrame {...frame} />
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

export function AlertExample(props: ExampleProps<'alert'>) {
  return <BladeExample component="alert" {...props} />;
}

export function AvatarExample(props: ExampleProps<'avatar'>) {
  return <BladeExample component="avatar" {...props} />;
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

export function CardExample(props: ExampleProps<'card'>) {
  return <BladeExample component="card" {...props} />;
}

export function CheckboxExample(props: ExampleProps<'checkbox'>) {
  return <BladeExample component="checkbox" {...props} />;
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

export function InputExample(props: ExampleProps<'input'>) {
  return <BladeExample component="input" {...props} />;
}

export function InputGroupExample(props: ExampleProps<'input-group'>) {
  return <BladeExample component="input-group" {...props} />;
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

export function SpinnerExample(props: ExampleProps<'spinner'>) {
  return <BladeExample component="spinner" {...props} />;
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
