import defaultComponents from 'fumadocs-ui/mdx';
import {AgentFilePreview} from '@/components/agent-file-preview';
import {DateRangePickerExample, DisclosureGroupExample, PaginationExample, RangeCalendarExample, TabsExample} from '@/components/blade-example';
import {AccordionExample, AutocompleteExample, BreadcrumbsExample, CalendarExample, ComboBoxExample, DatePickerExample, DisclosureExample, ListBoxExample, SelectExample, SliderExample} from '@/components/blade-example';
import {AlertExample, AvatarExample, BadgeExample, ButtonExample, ButtonGroupExample, CardExample, CheckboxExample, CheckboxGroupExample, ChipExample, CloseButtonExample, DateFieldExample, DescriptionExample, FieldErrorExample, InputExample, InputGroupExample, KbdExample, LabelExample, LinkExample, MeterExample, NumberFieldExample, ProgressBarExample, ProgressCircleExample, RadioGroupExample, SeparatorExample, SkeletonExample, SpinnerExample, SurfaceExample, SwitchExample, TextAreaExample, TextFieldExample, TimeFieldExample, ToggleButtonExample, ToggleButtonGroupExample} from '@/components/blade-example';

import {AlertDialogExample, DrawerExample, DropdownExample, ModalExample, PopoverExample, SheetExample, TagGroupExample, ToolbarExample} from '@/components/blade-example';

const DefaultCodeBlock = defaultComponents.pre;

export function getMDXComponents() {
  return {
    ...defaultComponents,
    AgentFilePreview,
    AccordionExample,
    AlertExample,
    AlertDialogExample,
    AutocompleteExample,
    AvatarExample,
    BadgeExample,
    BreadcrumbsExample,
    DisclosureExample,
    DisclosureGroupExample,
    PaginationExample,
    TabsExample,
    TagGroupExample,
    ButtonExample,
    ButtonGroupExample,
    ToolbarExample,
    DropdownExample,
    DrawerExample,
    ModalExample,
    PopoverExample,
    SheetExample,
    CalendarExample,
    RangeCalendarExample,
    CardExample,
    CheckboxExample,
    CheckboxGroupExample,
    ChipExample,
    CloseButtonExample,
    ComboBoxExample,
    DateFieldExample,
    DatePickerExample,
    DateRangePickerExample,
    DescriptionExample,
    FieldErrorExample,
    InputExample,
    InputGroupExample,
    KbdExample,
    LabelExample,
    LinkExample,
    ListBoxExample,
    MeterExample,
    NumberFieldExample,
    ProgressBarExample,
    ProgressCircleExample,
    RadioGroupExample,
    SelectExample,
    SeparatorExample,
    SkeletonExample,
    SliderExample,
    SpinnerExample,
    SurfaceExample,
    SwitchExample,
    TextAreaExample,
    TextFieldExample,
    TimeFieldExample,
    ToggleButtonExample,
    ToggleButtonGroupExample,
    pre: (props: Parameters<typeof DefaultCodeBlock>[0]) => (
      <DefaultCodeBlock
        {...props}
        className={['docs-code-card', props.className].filter(Boolean).join(' ')}
      />
    ),
  };
}
