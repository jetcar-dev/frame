import {execFile} from 'node:child_process';
import {readFile} from 'node:fs/promises';
import {resolve} from 'node:path';
import {promisify} from 'node:util';
import {cache} from 'react';

const exec = promisify(execFile);
const root = resolve(process.cwd(), '..', '..');

export const bladeExamples = {
  stepper: {
    tag: 'StepperExample',
    names: ['usage', 'package-tracking', 'onboarding-timeline', 'with-descriptions', 'with-icons', 'bullet-steps', 'vertical', 'vertical-with-icons', 'sizes', 'vertical-sizes', 'custom-color', 'custom-color-vertical', 'free-trial-timeline', 'display-only', 'controlled', 'controlled-vertical', 'custom-completed-icon', 'render-function', 'dynamic-icon'],
  },
  'drop-zone': {
    tag: 'DropZoneExample',
    names: ['usage','with-file-list','compact-file-list','image-only','max-size-limit','multiple-files','disabled','custom-icon','custom-triggers','controlled','form'],
  },
  'list-view': {
    tag: 'ListViewExample',
    names: ['usage', 'with-action-bar', 'variants', 'selection-modes', 'disabled'],
  },
  'cell-switch': {
    tag: 'CellSwitchExample',
    names: ['usage', 'feature-announcement', 'secondary-group', 'basic', 'variants', 'disabled', 'controlled'],
  },
  'item-card': {
    tag: 'ItemCardExample',
    names: ['usage', 'wallet-card', 'device-list', 'variants', 'without-icon', 'title-only', 'with-switch', 'with-select', 'with-multi-select', 'vertical-stack', 'email-setting', 'pressable'],
  },
  'item-card-group': {
    tag: 'ItemCardGroupExample',
    names: ['usage', 'linked-accounts', 'wallet-list', 'variants', 'list', 'grid', 'grid-three-columns', 'with-header', 'multiple-sections', 'pressable', 'notification-preferences', 'permission-levels', 'controlled'],
  },
  widget: {
    tag: 'WidgetExample',
    names: ['simple', 'usage', 'dashboard-grid', 'with-kpis', 'with-line-chart', 'with-bar-chart', 'with-pie-chart', 'with-table', 'usage-summary'],
  },
  timeline: {
    tag: 'TimelineExample',
    names: ['usage', 'incident-response', 'repository-activity', 'centered-milestones', 'split-content', 'compact-log', 'studio-review', 'document-revisions'],
  },
  'cell-select': {
    tag: 'CellSelectExample',
    names: ['usage', 'font-family', 'basic', 'variants', 'disabled', 'controlled', 'custom-value'],
  },
  'empty-state': {
    tag: 'EmptyStateExample',
    names: ['usage', 'outline', 'sizes', 'minimal', 'with-avatar', 'with-avatar-group', 'with-background', 'full-height'],
  },
  'code-block': {
    tag: 'CodeBlockExample',
    names: ['usage', 'plain', 'themes'],
  },
  loader: {
    tag: 'LoaderExample',
    names: ['usage', 'labels', 'sizes', 'colors', 'composition'],
  },
  tooltip: {
    tag: 'TooltipExample',
    names: ['usage', 'placement', 'with-arrow', 'custom-trigger', 'render-function', 'custom-styles'],
  },
  toast: {
    tag: 'ToastExample',
    names: ['usage', 'variants', 'placements', 'expanded', 'simple', 'custom-indicator', 'custom-toast', 'promise', 'callbacks', 'custom-queue'],
  },
  popover: {
    tag: 'PopoverExample',
    names: ['usage', 'with-arrow', 'interactive', 'placement', 'custom-trigger', 'custom-styles', 'controlled'],
  },
  sheet: {
    tag: 'SheetExample',
    names: ['usage', 'placements', 'snap-points', 'snap-points-sequential', 'snap-points-custom-fade', 'backdrop-variants', 'non-dismissable', 'scrollable-content', 'with-form', 'detached', 'controlled', 'handle-only', 'nested', 'professions-picker'],
  },
  'tag-group': {
    tag: 'TagGroupExample',
    names: ['usage', 'sizes', 'variants', 'disabled', 'selection-modes', 'controlled', 'with-error-message', 'with-list-data', 'with-prefix', 'with-remove-button', 'render-function', 'custom-styles'],
  },
  'alert-dialog': {
    tag: 'AlertDialogExample',
    names: ['usage', 'statuses', 'placements', 'sizes', 'controlled', 'custom-icon', 'custom-trigger', 'backdrop-variants', 'custom-backdrop', 'dismiss-behavior', 'close-methods', 'custom-animations', 'custom-portal', 'custom-styles'],
  },
  drawer: {
    tag: 'DrawerExample',
    names: ['usage', 'placements', 'non-dismissable', 'scrollable-content', 'controlled', 'with-form', 'navigation', 'backdrop-variants', 'custom-styles'],
  },
  modal: {
    tag: 'ModalExample',
    names: ['usage', 'sizes', 'placements', 'scroll-comparison', 'controlled', 'with-form', 'custom-trigger', 'backdrop-variants', 'custom-backdrop', 'dismiss-behavior', 'close-methods', 'custom-animations', 'custom-styles', 'nested-select'],
  },
  dropdown: {
    tag: 'DropdownExample',
    names: ['usage', 'with-icons', 'with-descriptions', 'with-disabled-items', 'with-sections', 'with-multiple-selection', 'controlled', 'controlled-open-state', 'with-single-selection', 'single-with-custom-indicator', 'with-section-level-selection', 'with-keyboard-shortcuts', 'with-submenus', 'with-custom-submenu-indicator', 'custom-trigger', 'long-press-trigger', 'custom-styles'],
  },
  'context-menu': {
    tag: 'ContextMenuExample',
    names: ['usage', 'with-sections', 'with-selection', 'with-submenus', 'long-press', 'disabled', 'controlled'],
  },
  segment: {
    tag: 'SegmentExample',
    names: ['usage', 'icon-expand', 'basic', 'two-items', 'ghost', 'sizes', 'with-icons', 'with-separators', 'disabled', 'disabled-item', 'controlled'],
  },
  tabs: {
    tag: 'TabsExample',
    names: ['usage', 'vertical', 'overflow', 'disabled', 'with-separator', 'secondary', 'secondary-vertical', 'vertical-alignment', 'render-function', 'custom-styles', 'controlled'],
  },
  toolbar: {
    tag: 'ToolbarExample',
    names: ['usage', 'vertical', 'attached', 'with-button-group', 'custom-styles'],
  },
  pagination: {
    tag: 'PaginationExample',
    names: ['usage', 'sizes', 'disabled', 'simple-prev-next', 'controlled', 'with-ellipsis', 'with-summary', 'custom-icons', 'custom-styles'],
  },
  'disclosure-group': {
    tag: 'DisclosureGroupExample',
    names: ['usage', 'multiple', 'disabled', 'controlled', 'custom-styles'],
  },
  disclosure: {
    tag: 'DisclosureExample',
    names: ['usage', 'plain-trigger', 'disabled', 'controlled', 'custom-attributes', 'custom-styles'],
  },
  accordion: {
    tag: 'AccordionExample',
    names: ['usage', 'surface', 'without-separator', 'multiple', 'disabled', 'controlled', 'custom-indicator', 'custom-attributes', 'faq', 'custom-styles'],
  },
  alert: {
    tag: 'AlertExample',
    names: ['usage', 'custom-styles'],
  },
  avatar: {
    tag: 'AvatarExample',
    names: ['usage', 'sizes', 'colors', 'variants', 'fallback', 'responsive-image', 'custom-styles'],
  },
  'action-bar': {
    tag: 'ActionBarExample',
    names: ['usage', 'with-table'],
  },
  table: {
    tag: 'TableExample',
    names: ['usage', 'secondary-variant', 'async-loading', 'sorting', 'selection', 'expandable-rows', 'pagination',
      'column-resizing', 'empty-state', 'virtualization', 'tanstack-table', 'custom-cells', 'custom-styles'],
  },
  'avatar-group': {
    tag: 'AvatarGroupExample',
    names: ['usage', 'max', 'count', 'sizes', 'grid', 'overlap', 'custom-styles'],
  },
  badge: {
    tag: 'BadgeExample',
    names: ['usage', 'variants', 'sizes', 'colors', 'placements', 'dot', 'with-content', 'custom-styles'],
  },
  breadcrumbs: {
    tag: 'BreadcrumbsExample',
    names: ['usage', 'level-2', 'level-3', 'disabled', 'custom-separator', 'custom-attributes', 'custom-styles'],
  },
  button: {
    tag: 'ButtonExample',
    names: [
      'usage', 'variants', 'sizes', 'with-icons', 'icon-only', 'loading', 'loading-state', 'full-width',
      'disabled', 'social', 'render-function', 'custom-variants', 'ripple-effect', 'custom-styles',
    ],
  },
  'button-group': {
    tag: 'ButtonGroupExample',
    names: ['usage', 'variants', 'sizes', 'orientation', 'with-icons', 'full-width', 'disabled', 'without-separator', 'custom-styles'],
  },
  calendar: {
    tag: 'CalendarExample',
    names: [
      'usage', 'disabled', 'read-only', 'default-value', 'year-picker', 'controlled', 'min-max-dates',
      'unavailable-dates', 'weeks-in-month', 'week-view', 'day-view', 'multiple-selection', 'focused-value',
      'with-indicators', 'custom-icons', 'multiple-months', 'booking-calendar', 'international-calendar',
      'locales', 'custom-styles',
    ],
  },
  'range-calendar': {
    tag: 'RangeCalendarExample',
    names: [
      'usage', 'disabled', 'year-picker', 'default-value', 'controlled', 'min-max-dates',
      'unavailable-dates', 'anchor-unavailable-dates', 'weeks-in-month', 'week-view', 'day-view',
      'allows-non-contiguous-ranges', 'read-only', 'invalid', 'focused-value', 'with-indicators',
      'booking-calendar', 'multiple-months', 'international-calendar', 'custom-styles',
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
  'checkbox-group': {
    tag: 'CheckboxGroupExample',
    names: [
      'usage', 'on-surface', 'disabled', 'indeterminate', 'controlled', 'validation',
      'features-and-addons', 'custom-indicator', 'custom-attributes', 'custom-styles',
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
  'error-message': {
    tag: 'ErrorMessageExample',
    names: ['usage', 'custom-styles'],
  },
  'input-otp': {
    tag: 'InputOtpExample',
    names: ['usage', 'variants', 'on-surface', 'disabled', 'four-digits', 'controlled', 'on-complete',
      'form-example', 'with-pattern', 'with-validation', 'custom-styles'],
  },
  'scroll-shadow': {
    tag: 'ScrollShadowExample',
    names: ['usage', 'orientation', 'size', 'with-card', 'hide-scroll-bar', 'visibility-change', 'custom-styles'],
  },
  'search-field': {
    tag: 'SearchFieldExample',
    names: ['usage', 'variants', 'on-surface', 'with-description', 'required', 'disabled', 'full-width',
      'validation', 'controlled', 'form-example', 'with-validation', 'custom-icons',
      'with-keyboard-shortcut', 'custom-attributes', 'custom-styles'],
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
  meter: {
    tag: 'MeterExample',
    names: ['usage', 'sizes', 'colors', 'without-label', 'custom-value', 'custom-styles'],
  },
  'number-field': {
    tag: 'NumberFieldExample',
    names: [
      'usage', 'variants', 'on-surface', 'with-description', 'required', 'disabled', 'full-width',
      'validation', 'controlled', 'with-step', 'with-format-options', 'form-example', 'with-validation',
      'custom-icons', 'with-chevrons', 'custom-attributes', 'custom-styles',
    ],
  },
  'progress-bar': {
    tag: 'ProgressBarExample',
    names: ['usage', 'sizes', 'colors', 'without-label', 'indeterminate', 'custom-value', 'custom-styles'],
  },
  'progress-circle': {
    tag: 'ProgressCircleExample',
    names: ['usage', 'sizes', 'colors', 'indeterminate', 'with-label', 'custom-svg', 'custom-styles'],
  },
  'radio-group': {
    tag: 'RadioGroupExample',
    names: [
      'usage', 'horizontal', 'variants', 'on-surface', 'disabled', 'controlled', 'uncontrolled',
      'validation', 'delivery-and-payment', 'custom-indicator', 'custom-attributes', 'custom-styles',
    ],
  },
  autocomplete: {
    tag: 'AutocompleteExample',
    names: [
      'usage', 'variants', 'full-width', 'with-description', 'required', 'disabled', 'with-disabled-options',
      'allows-empty-collection', 'with-sections', 'multiple-select', 'controlled', 'controlled-multiple',
      'controlled-open-state', 'asynchronous-filtering', 'custom-indicator', 'custom-value', 'on-surface', 'scrolling',
      'user-selection', 'user-selection-multiple', 'location-search',
    ],
  },
  'combo-box': {
    tag: 'ComboBoxExample',
    names: [
      'usage', 'full-width', 'with-description', 'required', 'disabled', 'with-disabled-options',
      'with-sections', 'controlled', 'controlled-input-value', 'asynchronous-loading', 'default-selected-key',
      'allows-custom-value', 'custom-indicator', 'custom-value', 'custom-filtering', 'menu-trigger',
      'form-value', 'validation-behavior', 'read-only', 'multiple-selection', 'on-surface',
      'custom-validation', 'custom-styles',
    ],
  },
  'list-box': {
    tag: 'ListBoxExample',
    names: ['usage', 'with-disabled-items', 'with-sections', 'multi-select', 'controlled', 'scrolling', 'custom-check-icon', 'custom-attributes', 'custom-styles'],
  },
  select: {
    tag: 'SelectExample',
    names: [
      'usage', 'variants', 'full-width', 'with-description', 'required', 'disabled', 'with-disabled-options',
      'multiple-select', 'with-sections', 'controlled', 'controlled-multiple', 'controlled-open-state',
      'asynchronous-loading', 'custom-indicator', 'with-clear-button', 'custom-value', 'custom-attributes',
      'on-surface', 'custom-styles',
    ],
  },
  separator: {
    tag: 'SeparatorExample',
    names: ['usage', 'variants', 'with-surface', 'vertical', 'with-content', 'decorative', 'custom-element', 'custom-styles'],
  },
  skeleton: {
    tag: 'SkeletonExample',
    names: ['usage', 'text-content', 'user-profile', 'list', 'grid', 'single-shimmer', 'animation-types', 'custom-styles'],
  },
  slider: {
    tag: 'SliderExample',
    names: ['usage', 'steps', 'marks', 'steps-and-marks', 'range-with-steps-and-marks', 'vertical', 'plain-vertical', 'disabled',
      'range', 'formatting', 'custom-output', 'controlled', 'custom-attributes', 'custom-styles'],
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
  'date-field': {
    tag: 'DateFieldExample',
    names: [
      'usage', 'locales', 'with-prefix-icon', 'with-suffix-icon', 'with-prefix-and-suffix', 'variants', 'on-surface',
      'with-description', 'required', 'disabled', 'full-width', 'invalid', 'granularity', 'controlled',
      'form-example', 'with-validation', 'custom-attributes', 'custom-styles',
    ],
  },
  'date-picker': {
    tag: 'DatePickerExample',
    names: ['usage', 'disabled', 'controlled', 'with-validation', 'format-options', 'form-example',
      'with-custom-indicator', 'open-state', 'international-calendar', 'custom-styles'],
  },
  'date-range-picker': {
    tag: 'DateRangePickerExample',
    names: ['usage', 'disabled', 'controlled', 'with-validation', 'format-options', 'form-example',
      'with-custom-indicator', 'custom-attributes', 'international-calendar', 'custom-styles'],
  },
  'time-field': {
    tag: 'TimeFieldExample',
    names: [
      'usage', 'locales', 'with-prefix-icon', 'with-suffix-icon', 'with-prefix-and-suffix', 'on-surface', 'with-description',
      'required', 'disabled', 'full-width', 'invalid', 'controlled', 'form-example', 'with-validation',
      'custom-attributes', 'custom-styles',
    ],
  },
  'toggle-button': {
    tag: 'ToggleButtonExample',
    names: ['usage', 'variants', 'icon-only', 'sizes', 'disabled', 'controlled', 'custom-styles'],
  },
  'toggle-button-group': {
    tag: 'ToggleButtonGroupExample',
    names: ['usage', 'sizes', 'orientation', 'full-width', 'disabled', 'without-separator', 'detached', 'selection-mode', 'controlled', 'custom-styles'],
  },
} as const;
export type BladeExampleComponent = keyof typeof bladeExamples;
export type BladeExampleName<Component extends BladeExampleComponent> = typeof bladeExamples[Component]['names'][number];

export function readBladeExample<Component extends BladeExampleComponent>(component: Component, name: BladeExampleName<Component>) {
  return readFile(resolve(process.cwd(), 'src', 'demos', component, name + '.blade.php'), 'utf8');
}

export async function readPlayground(component: 'button' | 'calendar' | 'checkbox' | 'date-field' | 'input' | 'textarea' | 'textfield'
  | 'meter' | 'progress-bar' | 'progress-circle' | 'radio-group' | 'spinner' | 'switch' | 'time-field' | 'toggle-button' | 'toggle-button-group') {
  const demos = resolve(process.cwd(), 'src', 'demos');
  const file = component === 'button' || component === 'calendar' || component === 'date-field'
    || component === 'radio-group' || component === 'spinner' || component === 'time-field' || component.startsWith('toggle-button')
    ? `${component}/playground.html`
    : 'field-playground.html';
  const [styles, controls] = await Promise.all([
    readFile(resolve(demos, 'playground.css'), 'utf8'),
    component === 'switch' || component === 'meter' || component === 'progress-bar' || component === 'progress-circle'
      ? renderBladeView(`${component}.playground`)
      : readFile(resolve(demos, file), 'utf8'),
  ]);
  return `<style>${styles}</style>${controls}`;
}

export const readOverlayPreview = cache(() => readFile(resolve(process.cwd(), 'src', 'demos', 'overlay-preview.js'), 'utf8'));

const readCommonStyles = cache(() => Promise.all([
  readFile(resolve(root, 'packages/styles/fonts/pretendard.css'), 'utf8'),
  readFile(resolve(root, 'packages/styles/themes/default/variables.css'), 'utf8'),
  readFile(resolve(root, 'packages/styles/base/content.css'), 'utf8'),
  readFile(resolve(root, 'packages/styles/base/scrollbar.css'), 'utf8'),
]));

export const readPreviewAssets = cache(async (component: BladeExampleComponent) => {
  const components = {
    'cell-switch': ['description', 'switch', 'cell-switch', 'chip'],
    'cell-select': ['list-box', 'select', 'cell-select'],
    popover: ['popover', 'button', 'avatar'],
    table: ['table', 'avatar', 'button', 'checkbox', 'chip', 'link', 'pagination', 'spinner', 'dropdown', 'label', 'description', 'separator'],
    'action-bar': ['toolbar', 'action-bar', 'table', 'button', 'checkbox', 'chip', 'avatar', 'input', 'separator'],
    sheet: ['overlay', 'sheet', 'button', 'close-button', 'field', 'textfield', 'label', 'input', 'search-field', 'list-box'],
    toast: ['button', 'close-button', 'spinner', 'toast'],
    tooltip: ['button', 'avatar', 'chip', 'tooltip'],
    'tag-group': ['label', 'description', 'field-error', 'error-message', 'close-button', 'tag-group', 'avatar'],
    'error-message': ['label', 'description', 'error-message', 'tag-group'],
    'input-otp': ['input-otp', 'label', 'description', 'field-error', 'button', 'spinner', 'link', 'surface'],
    'scroll-shadow': ['scroll-shadow', 'card', 'button'],
    'search-field': ['search-field', 'label', 'description', 'field-error', 'close-button', 'button', 'surface', 'spinner', 'kbd'],
    'alert-dialog': ['overlay', 'button', 'close-button'],
    drawer: ['overlay', 'button', 'close-button', 'field', 'textfield', 'label', 'input', 'separator'],
    modal: ['overlay', 'button', 'close-button', 'field', 'textfield', 'label', 'input', 'list-box', 'select', 'separator', 'description', 'field-error', 'surface', 'radio', 'radio-group'],
    accordion: ['accordion', 'button'],
    disclosure: ['disclosure', 'button'],
    'disclosure-group': ['disclosure-group', 'disclosure', 'button', 'separator'],
    breadcrumbs: ['link', 'breadcrumbs'],
    pagination: ['pagination'],
    tabs: ['tabs'],
    alert: ['alert', 'button', 'close-button', 'spinner'],
    avatar: ['avatar', 'separator'],
    'avatar-group': ['avatar', 'avatar-group'],
    badge: ['badge', 'separator'],
    button: ['button'],
    'button-group': ['button', 'button-group', 'chip'],
    calendar: ['calendar', 'calendar-year-picker', 'button', 'button-group', 'description', 'label'],
    'range-calendar': ['calendar', 'range-calendar', 'calendar-year-picker', 'button', 'description', 'field-error', 'label'],
    card: ['card', 'button', 'field', 'input', 'label', 'textfield', 'link'],
    checkbox: ['checkbox', 'description', 'field-error', 'label', 'button'],
    'checkbox-group': ['checkbox', 'checkbox-group', 'description', 'field-error', 'label', 'surface', 'button'],
    chip: ['chip', 'separator'],
    'close-button': ['close-button'],
    'date-field': ['date-input-group', 'label', 'description', 'field-error', 'surface', 'button', 'spinner'],
    'date-picker': ['date-input-group', 'calendar', 'calendar-year-picker', 'date-picker', 'label', 'description', 'field-error', 'button', 'spinner'],
    'date-range-picker': ['date-input-group', 'calendar', 'range-calendar', 'calendar-year-picker', 'date-picker',
      'date-range-picker', 'label', 'description', 'field-error', 'button'],
    dropdown: ['dropdown', 'button', 'label', 'description', 'separator', 'kbd', 'avatar'],
    'context-menu': ['dropdown', 'context-menu', 'separator', 'kbd', 'label'],
    segment: ['segment'],
    description: ['description', 'field', 'field-error', 'input', 'label', 'checkbox', 'textfield'],
    'field-error': ['field-error', 'field', 'input', 'textarea', 'label', 'description', 'checkbox', 'textfield'],
    input: ['field', 'input', 'label', 'surface', 'textfield'],
    'input-group': ['input-group', 'textfield', 'label', 'description', 'field-error', 'surface', 'button', 'kbd', 'chip'],
    kbd: ['kbd'],
    label: ['field', 'input', 'label', 'textfield'],
    link: ['link'],
    'list-box': ['list-box', 'avatar', 'label', 'description', 'kbd', 'separator', 'surface', 'button'],
    stepper: ['button', 'stepper'],
    'drop-zone': ['button','progress-bar','field-error','drop-zone'],
    'list-view': ['list-view', 'checkbox', 'button', 'chip', 'action-bar', 'toolbar', 'separator', 'close-button'],
    meter: ['meter', 'label'],
    'number-field': ['number-field', 'label', 'description', 'field-error', 'surface', 'button', 'spinner'],
    'progress-bar': ['progress-bar', 'label', 'input-group', 'separator', 'switch'],
    'progress-circle': ['progress-circle', 'label', 'switch'],
    'radio-group': ['radio', 'radio-group', 'label', 'description', 'field-error', 'surface', 'button'],
    autocomplete: ['list-box', 'select', 'autocomplete', 'search-field', 'label', 'description', 'field-error', 'button', 'close-button', 'surface', 'avatar', 'tag-group'],
    'combo-box': ['list-box', 'select', 'combo-box', 'field', 'input', 'label', 'description', 'field-error', 'button', 'surface', 'avatar', 'separator'],
    select: ['list-box', 'select', 'label', 'description', 'field-error', 'button', 'surface', 'separator', 'avatar', 'spinner'],
    separator: ['separator', 'surface'],
    skeleton: ['skeleton'],
    slider: ['slider', 'label'],
    spinner: ['spinner'],
    loader: ['loader'],
    'code-block': ['code-block'],
    'empty-state': ['empty-state', 'button', 'avatar', 'avatar-group'],
    timeline: ['timeline', 'button', 'field', 'input', 'chip', 'avatar', 'card', 'link', 'separator'],
    widget: ['widget', 'chip', 'table', 'progress-circle'],
    'item-card': ['item-card', 'button', 'chip', 'switch', 'select', 'label', 'list-box', 'dropdown', 'separator'],
    'item-card-group': ['item-card', 'item-card-group', 'button', 'chip', 'switch', 'select', 'label', 'list-box', 'separator', 'dropdown', 'kbd', 'avatar'],
    surface: ['surface', 'field', 'input', 'textarea'],
    switch: ['switch', 'label', 'description', 'field-error', 'button'],
    textarea: ['field', 'textarea', 'label', 'description', 'surface', 'textfield'],
    textfield: ['field', 'input', 'textarea', 'label', 'description', 'field-error', 'surface', 'textfield'],
    'time-field': ['date-input-group', 'label', 'description', 'field-error', 'surface', 'button', 'spinner'],
    'toggle-button': ['toggle-button'],
    'toggle-button-group': ['toggle-button', 'toggle-button-group'],
    toolbar: ['toolbar', 'button', 'button-group', 'separator', 'toggle-button', 'toggle-button-group'],
  }[component];
  const behavior = [
    {components: ['stepper'], file: 'Stepper/stepper.js'},
    {components: ['drop-zone'], file: 'DropZone/drop-zone.js'},
    {components: ['item-card'], file: 'ItemCard/item-card.js'},
    {components: ['code-block'], file: 'CodeBlock/code-block.js'},
    {components: ['popover'], file: 'Overlay/popover.js'},
    {components: ['sheet'], file: 'Overlay/sheet.js'},
    {components: ['toast'], file: 'Toast/toast.js'},
    {components: ['tooltip'], file: 'Tooltip/tooltip.js'},
    {components: ['tag-group'], file: 'TagGroup/tag-group.js'},
    {components: ['table'], file: 'Table/table.js'},
    {components: ['input-otp'], file: 'InputOtp/input-otp.js'},
    {components: ['scroll-shadow'], file: 'ScrollShadow/scroll-shadow.js'},
    {components: ['search-field'], file: 'SearchField/search-field.js'},
    {components: ['overlay'], file: 'Overlay/overlay.js'},
    ...(component === 'drawer' ? [{components: ['overlay'], file: 'Drawer/drawer-drag.js'}] : []),
    {components: ['accordion', 'disclosure', 'disclosure-group'], file: 'Disclosure/disclosure.js'},
    {components: ['avatar'], file: 'Avatar/avatar.js'},
    {components: ['button', 'close-button', 'pagination', 'tabs'], file: 'Button/button.js'},
    {components: ['tabs'], file: 'Tabs/tabs.js'},
    {components: ['segment'], file: 'Segment/segment.js'},
    {components: ['pagination'], file: 'Pagination/pagination.js'},
    {components: ['calendar'], file: 'Calendar/calendar.js'},
    {components: ['checkbox'], file: 'Checkbox/checkbox.js'},
    {components: ['checkbox-group'], file: 'CheckboxGroup/checkbox-group.js'},
    {components: ['input', 'input-group'], file: 'Input/input.js'},
    {components: ['input-group'], file: 'InputGroup/input-group.js'},
    {components: ['list-box'], file: 'ListBox/list-box.js'},
    {components: ['list-view'], file: 'ListView/list-view.js'},
    {components: ['number-field'], file: 'NumberField/number-field.js'},
    {components: ['radio-group'], file: 'RadioGroup/radio-group.js'},
    {components: ['select'], file: 'Select/select.js'},
    {components: ['skeleton'], file: 'Skeleton/skeleton.js'},
    {components: ['slider'], file: 'Slider/slider.js'},
    {components: ['switch'], file: 'Switch/switch.js'},
    {components: ['textfield', 'search-field'], file: 'TextField/textfield.js'},
    {components: ['date-input-group'], file: 'DateInputGroup/date-input-group.js'},
    {components: ['date-picker'], file: 'DatePicker/date-picker.js'},
    {components: ['toggle-button'], file: 'ToggleButton/toggle-button.js'},
    {components: ['toggle-button-group'], file: 'ToggleButtonGroup/toggle-button-group.js'},
    {components: ['toolbar'], file: 'Toolbar/toolbar.js'},
    {components: ['action-bar'], file: 'ActionBar/action-bar.js'},
    {components: ['dropdown'], file: 'Dropdown/dropdown.js'},
  ];
  const [[font, theme, base, scrollbar], styles, scripts, previewStyles] = await Promise.all([
    readCommonStyles(),
    Promise.all(components.map(name => readFile(resolve(root, 'packages/styles/components', name + '.css'), 'utf8'))),
    Promise.all(behavior.filter(entry => entry.components.some(name => components.includes(name)))
      .map(({file}) => readFile(resolve(root, 'packages/blade/src/Components', file), 'utf8'))),
    component === 'card'
      ? readFile(resolve(process.cwd(), 'src', 'demos', component, 'preview.css'), 'utf8')
      : '',
  ]);
  return {font, theme, base: [base, scrollbar].join('\n'), styles: styles.join('\n'), script: scripts.join('\n'), previewStyles};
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
