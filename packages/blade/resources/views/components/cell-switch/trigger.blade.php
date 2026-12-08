@aware(['jdsCellSwitch' => null])
@php
    $cell = $jdsCellSwitch();
    $input = $cell->cellInputAttributes();
@endphp
<label {{ $attributes->class(['jds-switch__content', 'jds-cell-switch__trigger', 'jds-cell-switch__trigger--'.$cell->variant])->merge(['data-slot' => 'cell-switch-trigger', ...$cell->stateAttributes($input)]) }}>
    <input {{ $input }}>
    {{ $slot }}
</label>
