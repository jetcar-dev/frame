@aware(['jdsRadioGroup' => null])
@php($group = $jdsRadioGroup?->__invoke() ?? throw new \LogicException('Use Radio inside RadioGroup.'))
<div {{ $fieldAttributes($group) }}>{{ $fieldContent($slot, $group) }}</div>
