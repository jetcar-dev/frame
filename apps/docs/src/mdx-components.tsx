import {DropZoneExample, StepperExample} from '@/components/blade-example';
import defaultComponents from 'fumadocs-ui/mdx';
import {ItemCardGroupExample, ListViewExample} from '@/components/blade-example';
import {CellSwitchExample} from '@/components/blade-example';
import {CellSelectExample, CodeBlockExample, EmptyStateExample, ItemCardExample, LoaderExample, TimelineExample, WidgetExample} from '@/components/blade-example';
import {AgentFilePreview} from '@/components/agent-file-preview';
import {ActionBarExample, AvatarGroupExample, DateRangePickerExample, DisclosureGroupExample, PaginationExample, RangeCalendarExample, TableExample, TabsExample} from '@/components/blade-example';
import {AccordionExample, AutocompleteExample, BreadcrumbsExample, CalendarExample, ComboBoxExample, DatePickerExample, DisclosureExample, ListBoxExample, SelectExample, SliderExample} from '@/components/blade-example';
import {AlertExample, AvatarExample, BadgeExample, ButtonExample, ButtonGroupExample, CardExample, CheckboxExample, CheckboxGroupExample, ChipExample, CloseButtonExample, DateFieldExample, DescriptionExample, FieldErrorExample, InputExample, InputGroupExample, KbdExample, LabelExample, LinkExample, MeterExample, NumberFieldExample, ProgressBarExample, ProgressCircleExample, RadioGroupExample, SeparatorExample, SkeletonExample, SpinnerExample, SurfaceExample, SwitchExample, TextAreaExample, TextFieldExample, TimeFieldExample, ToggleButtonExample, ToggleButtonGroupExample} from '@/components/blade-example';

import {AlertDialogExample, ContextMenuExample, DrawerExample, DropdownExample, ModalExample, PopoverExample, SegmentExample, SheetExample, TagGroupExample, ToastExample, ToolbarExample} from '@/components/blade-example';
import {TooltipExample} from '@/components/blade-example';
import {ErrorMessageExample, InputOtpExample, ScrollShadowExample, SearchFieldExample} from '@/components/blade-example';

const DefaultCodeBlock = defaultComponents.pre;

export function getMDXComponents() {
  return {
    ...defaultComponents,
    AgentFilePreview,
    DropZoneExample,
    StepperExample,
    CellSelectExample,
    CellSwitchExample,
    AccordionExample,
    AlertExample,
    AlertDialogExample,
    AutocompleteExample,
    AvatarExample,
    AvatarGroupExample,
    ActionBarExample,
    TableExample,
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
    ContextMenuExample,
    SegmentExample,
    DrawerExample,
    ModalExample,
    PopoverExample,
    SheetExample,
    ToastExample,
    TooltipExample,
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
    ErrorMessageExample,
    InputExample,
    InputGroupExample,
    InputOtpExample,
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
    SearchFieldExample,
    ScrollShadowExample,
    SeparatorExample,
    SkeletonExample,
    SliderExample,
    SpinnerExample,
    LoaderExample,
    CodeBlockExample,
    EmptyStateExample,
    TimelineExample,
    WidgetExample,
    ItemCardExample,
    ItemCardGroupExample,
    ListViewExample,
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
