import defaultComponents from 'fumadocs-ui/mdx';
import {AgentFilePreview} from '@/components/agent-file-preview';
import {AlertExample, AvatarExample, BadgeExample, ButtonExample, ButtonGroupExample, CardExample, CheckboxExample, ChipExample, CloseButtonExample, DescriptionExample, FieldErrorExample, InputExample, InputGroupExample, KbdExample, LabelExample, LinkExample, MeterExample, ProgressBarExample, ProgressCircleExample, RadioGroupExample, SeparatorExample, SkeletonExample, SpinnerExample, SurfaceExample, SwitchExample, TextAreaExample, TextFieldExample} from '@/components/blade-example';

const DefaultCodeBlock = defaultComponents.pre;

export function getMDXComponents() {
  return {
    ...defaultComponents,
    AgentFilePreview,
    AlertExample,
    AvatarExample,
    BadgeExample,
    ButtonExample,
    ButtonGroupExample,
    CardExample,
    CheckboxExample,
    ChipExample,
    CloseButtonExample,
    DescriptionExample,
    FieldErrorExample,
    InputExample,
    InputGroupExample,
    KbdExample,
    LabelExample,
    LinkExample,
    MeterExample,
    ProgressBarExample,
    ProgressCircleExample,
    RadioGroupExample,
    SeparatorExample,
    SkeletonExample,
    SpinnerExample,
    SurfaceExample,
    SwitchExample,
    TextAreaExample,
    TextFieldExample,
    pre: (props: Parameters<typeof DefaultCodeBlock>[0]) => (
      <DefaultCodeBlock
        {...props}
        className={['docs-code-card', props.className].filter(Boolean).join(' ')}
      />
    ),
  };
}
