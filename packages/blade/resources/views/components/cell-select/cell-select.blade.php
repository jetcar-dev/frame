@php
    $content = $label !== null || $choices !== []
        ? new \Illuminate\View\ComponentSlot(view('jds::components.cell-select.default-content', [
            'label' => $label,
            'choices' => $choices,
            'slot' => $slot,
        ])->render())
        : $slot;
@endphp

@include('jds::components.select.select', ['slot' => $content])
