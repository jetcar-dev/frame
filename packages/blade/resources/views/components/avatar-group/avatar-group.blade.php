@php([$content, $remaining] = $groupContent($slot))
<div {{ $attributes->class([
    'jds-avatar-group',
    "jds-avatar-group--{$overlap}",
    'jds-avatar-group--grid' => $isGrid,
])->merge(['data-slot' => 'avatar-group']) }}>{{ $content }}@if ($remaining > 0)
    <x-jds::avatar-group.count :$size :$color :$variant>+{{ $remaining }}</x-jds::avatar-group.count>
@endif</div>
