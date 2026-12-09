@props(['format' => null, 'color' => 'gray'])
<svg {{ $attributes->class('jds-drop-zone__file-format-icon')->merge(['data-slot' => 'drop-zone-file-format-icon', 'aria-hidden' => 'true', 'fill' => 'none', 'height' => '40', 'width' => '32', 'viewBox' => '0 0 32 40', 'xmlns' => 'http://www.w3.org/2000/svg']) }}>
    <path d="M24 39.25H8C5.10051 39.25 2.75 36.8995 2.75 34V6C2.75 3.10051 5.10051 0.75 8 0.75H17.5147C18.9071 0.75 20.2425 1.30312 21.227 2.28769L29.7123 10.773C30.6969 11.7575 31.25 13.0929 31.25 14.4853V34C31.25 36.8995 28.8995 39.25 24 39.25Z" fill="var(--jds-surface)" stroke="var(--jds-border)" stroke-width="1.5" />
    <path d="M19 1V8C19 10.2091 20.7909 12 23 12H31" fill="none" stroke="var(--jds-border)" stroke-width="1.5" />
    <foreignObject width="32" height="40" x="0" y="0"><div xmlns="http://www.w3.org/1999/xhtml" class="jds-drop-zone__file-format-icon-badge" data-slot="drop-zone-file-format-icon-badge" data-color="{{ $color }}" @if (! filled($format)) hidden @endif>{{ $format }}</div></foreignObject>
</svg>
