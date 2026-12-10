@php
    $size = in_array($size, ['sm', 'md', 'lg'], true) ? $size : 'md';
    $class = 'jds-chat-loader__'.$kind;
    $named = filled($label) || $attributes->has('aria-label') || $attributes->has('aria-labelledby');
@endphp
<span {{ $attributes->class([$class, $class.'--'.$size => $kind !== 'spinner' && $size !== 'md'])->merge([
    'data-slot' => 'chat-loader-'.$kind,
    'role' => $named ? 'status' : null,
    'aria-label' => $label,
    'aria-hidden' => $named ? null : 'true',
]) }}>
    @if ($kind === 'dots')
        @for ($dot = 0; $dot < 3; $dot++)
            <span @class(['jds-chat-loader__dot', 'jds-chat-loader__dot--'.$size => $size !== 'md']) aria-hidden="true"></span>
        @endfor
    @elseif ($kind === 'spinner')
        <x-jds::spinner :$size aria-hidden="true" />
    @endif
    @if (filled($label))
        <span class="jds-chat-loader__label">{{ $label }}</span>
    @endif
</span>
