import {execFile} from 'node:child_process';
import {readFile} from 'node:fs/promises';
import {resolve} from 'node:path';
import {promisify} from 'node:util';
import {cache} from 'react';

const exec = promisify(execFile);
const root = resolve(process.cwd(), '..', '..');

export const bladeExamples = {
  avatar: {
    tag: 'AvatarExample',
    names: ['usage', 'sizes', 'colors', 'variants', 'fallback', 'responsive-image', 'custom-styles'],
  },
  badge: {
    tag: 'BadgeExample',
    names: ['usage', 'variants', 'sizes', 'colors', 'placements', 'dot', 'with-content', 'custom-styles'],
  },
  button: {
    tag: 'ButtonExample',
    names: [
      'usage', 'variants', 'sizes', 'with-icons', 'icon-only', 'loading', 'loading-state', 'full-width',
      'disabled', 'social', 'render-function', 'custom-variants', 'ripple-effect', 'custom-styles',
    ],
  },
  card: {
    tag: 'CardExample',
    names: ['usage', 'variants', 'horizontal', 'with-avatar', 'with-images', 'with-form', 'custom-styles'],
  },
  checkbox: {
    tag: 'CheckboxExample',
    names: [
      'usage', 'variants', 'full-rounded', 'disabled', 'external-label', 'with-description', 'default-selected',
      'invalid', 'controlled', 'indeterminate', 'form', 'render-state', 'custom-element', 'custom-indicator', 'custom-styles',
    ],
  },
  chip: {
    tag: 'ChipExample',
    names: ['usage', 'variants', 'statuses', 'with-icons', 'custom-styles'],
  },
  'close-button': {
    tag: 'CloseButtonExample',
    names: ['usage', 'interactive', 'with-custom-icon', 'custom-styles'],
  },
  description: {
    tag: 'DescriptionExample',
    names: ['usage', 'with-form-fields', 'with-checkbox', 'custom-styles'],
  },
  'field-error': {
    tag: 'FieldErrorExample',
    names: ['usage', 'dynamic-messages', 'multiple-messages', 'with-checkbox', 'custom-styles'],
  },
  input: {
    tag: 'InputExample',
    names: [
      'usage', 'variants', 'on-surface', 'full-width', 'types', 'text-types', 'date-types', 'control-types', 'action-types',
      'digits', 'letter-masks', 'mixed-masks', 'phone-mask', 'comma-mask', 'controlled', 'controlled-mask', 'custom-styles',
    ],
  },
  'input-group': {
    tag: 'InputGroupExample',
    names: [
      'usage', 'variants', 'on-surface', 'loading', 'required', 'disabled', 'full-width', 'text-prefix',
      'text-suffix', 'icon-and-text', 'copy-suffix', 'icon-and-copy', 'password-toggle', 'keyboard-shortcut', 'badge-suffix',
      'validation', 'prefix-icon', 'suffix-icon', 'prefix-and-suffix', 'currency-mask', 'email-confirmation', 'textarea', 'textarea-validation', 'custom-styles',
    ],
  },
  kbd: {
    tag: 'KbdExample',
    names: ['usage', 'variants', 'navigation', 'inline', 'instructional', 'special', 'custom-styles'],
  },
  label: {
    tag: 'LabelExample',
    names: ['usage', 'custom-styles'],
  },
  link: {
    tag: 'LinkExample',
    names: ['usage', 'icon-placement', 'underline-and-offset', 'custom-icon', 'disabled', 'custom-attributes', 'custom-styles'],
  },
  'radio-group': {
    tag: 'RadioGroupExample',
    names: [
      'usage', 'horizontal', 'variants', 'on-surface', 'disabled', 'controlled', 'uncontrolled',
      'validation', 'delivery-and-payment', 'custom-indicator', 'custom-attributes', 'custom-styles',
    ],
  },
  separator: {
    tag: 'SeparatorExample',
    names: ['usage', 'variants', 'with-surface', 'vertical', 'with-content', 'decorative', 'custom-element', 'custom-styles'],
  },
  spinner: {
    tag: 'SpinnerExample',
    names: ['usage', 'colors', 'sizes', 'speed', 'custom-styles'],
  },
  surface: {
    tag: 'SurfaceExample',
    names: ['usage', 'variants', 'with-form-components', 'custom-styles'],
  },
  switch: {
    tag: 'SwitchExample',
    names: [
      'usage', 'sizes', 'with-icons', 'disabled', 'without-label', 'with-description', 'default-selected',
      'controlled', 'label-position', 'group', 'group-horizontal', 'form', 'state-label', 'custom-attributes', 'custom-styles',
    ],
  },
  textarea: {
    tag: 'TextAreaExample',
    docSlug: 'text-area',
    names: ['usage', 'variants', 'on-surface', 'full-width', 'controlled', 'rows', 'custom-styles'],
  },
  textfield: {
    tag: 'TextFieldExample',
    docSlug: 'text-field',
    names: [
      'usage', 'on-surface', 'with-description', 'required', 'disabled', 'full-width', 'validation',
      'controlled', 'with-error', 'textarea', 'input-types', 'custom-element', 'custom-styles',
    ],
  },
} as const;
export type BladeExampleComponent = keyof typeof bladeExamples;
export type BladeExampleName<Component extends BladeExampleComponent> = typeof bladeExamples[Component]['names'][number];

export function readBladeExample<Component extends BladeExampleComponent>(component: Component, name: BladeExampleName<Component>) {
  return readFile(resolve(process.cwd(), 'src', 'demos', component, name + '.blade.php'), 'utf8');
}

export async function readPlayground(component: 'button' | 'checkbox' | 'input' | 'textarea' | 'textfield' | 'radio-group' | 'spinner' | 'switch') {
  const demos = resolve(process.cwd(), 'src', 'demos');
  const file = component === 'button' || component === 'radio-group' || component === 'spinner'
    ? `${component}/playground.html`
    : 'field-playground.html';
  const [styles, controls] = await Promise.all([
    readFile(resolve(demos, 'playground.css'), 'utf8'),
    component === 'switch' ? renderBladeView('switch.playground') : readFile(resolve(demos, file), 'utf8'),
  ]);
  return `<style>${styles}</style>${controls}`;
}

const readCommonStyles = cache(() => Promise.all([
  readFile(resolve(root, 'packages/styles/fonts/pretendard.css'), 'utf8'),
  readFile(resolve(root, 'packages/styles/themes/default/variables.css'), 'utf8'),
  readFile(resolve(root, 'packages/styles/base/content.css'), 'utf8'),
]));

export const readPreviewAssets = cache(async (component: BladeExampleComponent) => {
  const components = {
    avatar: ['avatar', 'separator'],
    badge: ['badge', 'separator'],
    button: ['button'],
    card: ['card', 'button', 'field', 'input', 'label', 'textfield'],
    checkbox: ['checkbox', 'description', 'field-error', 'label', 'button'],
    chip: ['chip', 'separator'],
    'close-button': ['close-button'],
    description: ['description', 'field', 'field-error', 'input', 'label', 'checkbox', 'textfield'],
    'field-error': ['field-error', 'field', 'input', 'textarea', 'label', 'description', 'checkbox', 'textfield'],
    input: ['field', 'input', 'label', 'surface', 'textfield'],
    'input-group': ['input-group', 'textfield', 'label', 'description', 'field-error', 'surface', 'button', 'kbd', 'chip'],
    kbd: ['kbd'],
    label: ['field', 'input', 'label', 'textfield'],
    link: ['link'],
    'radio-group': ['radio', 'radio-group', 'label', 'description', 'field-error', 'surface', 'button'],
    separator: ['separator', 'surface'],
    spinner: ['spinner'],
    surface: ['surface', 'field', 'input', 'textarea'],
    switch: ['switch', 'label', 'description', 'field-error', 'button'],
    textarea: ['field', 'textarea', 'label', 'description', 'surface', 'textfield'],
    textfield: ['field', 'input', 'textarea', 'label', 'description', 'field-error', 'surface', 'textfield'],
  }[component];
  const behavior = [
    {components: ['avatar'], file: 'Avatar/avatar.js'},
    {components: ['button', 'close-button'], file: 'Button/button.js'},
    {components: ['checkbox'], file: 'Checkbox/checkbox.js'},
    {components: ['input', 'input-group'], file: 'Input/input.js'},
    {components: ['input-group'], file: 'InputGroup/input-group.js'},
    {components: ['radio-group'], file: 'RadioGroup/radio-group.js'},
    {components: ['switch'], file: 'Switch/switch.js'},
    {components: ['textfield'], file: 'TextField/textfield.js'},
  ];
  const [[font, theme, base], styles, scripts, previewStyles] = await Promise.all([
    readCommonStyles(),
    Promise.all(components.map(name => readFile(resolve(root, 'packages/styles/components', name + '.css'), 'utf8'))),
    Promise.all(behavior.filter(entry => entry.components.some(name => components.includes(name)))
      .map(({file}) => readFile(resolve(root, 'packages/blade/src/Components', file), 'utf8'))),
    component === 'card'
      ? readFile(resolve(process.cwd(), 'src', 'demos', component, 'preview.css'), 'utf8')
      : '',
  ]);
  return {font, theme, base, styles: styles.join('\n'), script: scripts.join('\n'), previewStyles};
});

export function renderBladeExample<Component extends BladeExampleComponent>(component: Component, name: BladeExampleName<Component>) {
  return renderBladeView(`${component}.${name}`);
}

async function renderBladeView(view: string) {
  try {
    const {stdout} = await exec('php', ['blade/render.php', view], {cwd: process.cwd()});
    return stdout;
  } catch (error) {
    throw new Error(`${view} 렌더링 실패. PHP와 문서의 Composer 의존성을 확인하세요. composer install --working-dir=apps/docs/blade`, {cause: error});
  }
}
