@aware(['jdsOverlay' => null])
@php($sheet = $jdsOverlay())
@php($sheet->configure($sheet->placement))
<div {{ $attributes->class(['jds-sheet__content', "jds-sheet__content--{$sheet->placement}"])->merge([
    'data-slot' => 'sheet-content',
    'data-overlay-positioner' => 'true',
    'data-placement' => $sheet->placement,
    'data-detached' => $sheet->isDetached ? '' : null,
    'data-snap-points' => $sheet->snapPoints ? '' : null,
    'data-expanded' => $sheet->snapPoints ? null : '',
]) }}>{{ $slot }}</div>
