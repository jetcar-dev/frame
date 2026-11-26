@php
    $icons = [
        ['Power', 'power', 'check', 'oklch(0.723 0.219 149.579)'],
        ['Light mode', 'moon', 'sun', null],
        ['Mute microphone', 'microphone', 'microphone-slash', 'oklch(0.637 0.237 25.331)'],
        ['Notifications', 'bell-slash', 'bell-fill', 'oklch(0.627 0.265 303.9)'],
        ['Mute sound', 'volume-fill', 'volume-slash-fill', 'oklch(0.623 0.214 259.815)'],
    ];
@endphp

{{-- Gravity UI Icons, copyright (c) 2022 YANDEX LLC. MIT. See ../chip/LICENSE-ICONS.txt. --}}
<svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="position: absolute; width: 0; height: 0;">
    <symbol id="switch-icon-power" viewBox="0 0 16 16">
        <path fill="currentColor" fill-rule="evenodd" d="M8.75 1.75a.75.75 0 0 0-1.5 0v5.5a.75.75 0 0 0 1.5 0zM4.92 3.442A.75.75 0 1 0 4.08 2.2a7 7 0 1 0 7.841 0 .75.75 0 1 0-.841 1.242 5.5 5.5 0 1 1-6.159 0" clip-rule="evenodd"/>
    </symbol>
    <symbol id="switch-icon-check" viewBox="0 0 16 16">
        <path fill="currentColor" fill-rule="evenodd" d="M13.488 3.43a.75.75 0 0 1 .081 1.058l-6 7a.75.75 0 0 1-1.1.042l-3.5-3.5A.75.75 0 0 1 4.03 6.97l2.928 2.927 5.473-6.385a.75.75 0 0 1 1.057-.081" clip-rule="evenodd"/>
    </symbol>
    <symbol id="switch-icon-moon" viewBox="0 0 16 16">
        <path fill="currentColor" fill-rule="evenodd" d="M8 13.5a5.5 5.5 0 0 0 2.263-10.514 5.5 5.5 0 0 1-7.278 7.278A5.5 5.5 0 0 0 8 13.5M1.045 8.795a7.001 7.001 0 1 0 7.75-7.75l-.028-.003A7 7 0 0 0 8 1c-.527 0-.59.842-.185 1.18a4 4 0 0 1 .342.322A4 4 0 1 1 2.18 7.814C1.842 7.41 1 7.474 1 8a7 7 0 0 0 .045.794" clip-rule="evenodd"/>
    </symbol>
    <symbol id="switch-icon-sun" viewBox="0 0 16 16">
        <path fill="currentColor" fill-rule="evenodd" d="M8 3a.75.75 0 0 1-.75-.75V.75a.75.75 0 0 1 1.5 0v1.5A.75.75 0 0 1 8 3m0 7.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8m-.75 3.25a.75.75 0 0 0 1.5 0v-1.5a.75.75 0 0 0-1.5 0zM13 8a.75.75 0 0 1 .75-.75h1.5a.75.75 0 0 1 0 1.5h-1.5A.75.75 0 0 1 13 8M.75 7.25a.75.75 0 0 0 0 1.5h1.5a.75.75 0 0 0 0-1.5zm10.786-2.786a.75.75 0 0 1 0-1.06l1.06-1.06a.75.75 0 0 1 1.06 1.06l-1.06 1.06a.75.75 0 0 1-1.06 0m-9.193 8.132a.75.75 0 0 0 1.06 1.06l1.062-1.06a.75.75 0 0 0-1.061-1.06zm9.193-1.06a.75.75 0 0 1 1.06 0l1.06 1.06a.75.75 0 0 1-1.06 1.06l-1.06-1.06a.75.75 0 0 1 0-1.06M3.404 2.343a.75.75 0 0 0-1.06 1.06l1.06 1.061a.75.75 0 1 0 1.06-1.06z" clip-rule="evenodd"/>
    </symbol>
    <symbol id="switch-icon-microphone" viewBox="0 0 16 16">
        <path fill="currentColor" fill-rule="evenodd" d="M9.5 7V3.5a1.5 1.5 0 1 0-3 0V7a1.5 1.5 0 1 0 3 0M8 .5a3 3 0 0 0-3 3V7a3 3 0 0 0 6 0V3.5a3 3 0 0 0-3-3m.75 12.454A6 6 0 0 0 14 7v-.25a.75.75 0 0 0-1.5 0V7a4.5 4.5 0 1 1-9 0v-.25a.75.75 0 0 0-1.5 0V7c0 3.06 2.29 5.585 5.25 5.954v1.796a.75.75 0 0 0 1.5 0z" clip-rule="evenodd"/>
    </symbol>
    <symbol id="switch-icon-microphone-slash" viewBox="0 0 16 16">
        <path fill="currentColor" fill-rule="evenodd" d="M8.773 9.9A3.004 3.004 0 0 1 5 7v-.94L1.97 3.03a.75.75 0 0 1 1.06-1.06l11 11a.75.75 0 1 1-1.06 1.06l-1.884-1.883a6 6 0 0 1-2.336.807v1.796a.75.75 0 0 1-1.5 0v-1.796A6 6 0 0 1 2 7v-.25a.75.75 0 0 1 1.5 0V7a4.5 4.5 0 0 0 6.481 4.042L8.825 9.885zM9.5 3.5v2.798l1.415 1.415Q11 7.369 11 7V3.5a3 3 0 0 0-5.669-1.371l1.18 1.18A1.5 1.5 0 0 1 9.5 3.5m2.587 5.385L13.2 9.997c.51-.882.8-1.905.8-2.997v-.25a.75.75 0 0 0-1.5 0V7a4.5 4.5 0 0 1-.413 1.885" clip-rule="evenodd"/>
    </symbol>
    <symbol id="switch-icon-bell-slash" viewBox="0 0 16 16">
        <path fill="currentColor" fill-rule="evenodd" d="M3.74 4.8 1.97 3.03a.75.75 0 0 1 1.06-1.06l11 11a.75.75 0 1 1-1.06 1.06l-.957-.956q-1.021.231-2.057.344a2 2 0 0 1-3.912 0 18 18 0 0 1-2.12-.359l-.822-.19a2.067 2.067 0 0 1-.997-3.474L2.3 9.2c.457-.457.769-1.04.895-1.673zm6.996 6.997a16.6 16.6 0 0 1-6.476-.2l-.82-.189a.567.567 0 0 1-.274-.953l.194-.193a4.77 4.77 0 0 0 1.305-2.44l.35-1.747zm.599-3.975q.042.21.101.412l3.025 3.024a2.07 2.07 0 0 0-.566-1.863L13.7 9.2a3.27 3.27 0 0 1-.895-1.673l-.62-3.096a4.27 4.27 0 0 0-6.96-2.408L6.292 3.09a2.77 2.77 0 0 1 4.424 1.637z" clip-rule="evenodd"/>
    </symbol>
    <symbol id="switch-icon-bell-fill" viewBox="0 0 16 16">
        <path fill="currentColor" d="M9.955 13.416a2 2 0 0 1-3.911 0c1.3.141 2.611.141 3.911 0M8 1a4.27 4.27 0 0 1 4.187 3.432l.619 3.096c.127.634.438 1.216.895 1.673l.436.436a1.24 1.24 0 0 1-.598 2.085l-1.462.338a18.1 18.1 0 0 1-8.154 0l-1.462-.338a1.24 1.24 0 0 1-.598-2.085L2.3 9.2a3.27 3.27 0 0 0 .895-1.673l.62-3.096A4.27 4.27 0 0 1 8 1"/>
    </symbol>
    <symbol id="switch-icon-volume-fill" viewBox="0 0 16 16">
        <g clip-path="url(#a)">
        <path fill="currentColor" fill-rule="evenodd" d="M1.5 11h3l2.586 2.586a1.414 1.414 0 0 0 2.414-1V3.414a1.414 1.414 0 0 0-2.414-1L4.5 5h-3A1.5 1.5 0 0 0 0 6.5v3A1.5 1.5 0 0 0 1.5 11m12.662 2.103c-.265.319-.743.317-1.036.024-.292-.293-.288-.766-.031-1.09A6.47 6.47 0 0 0 14.5 8a6.47 6.47 0 0 0-1.405-4.036c-.257-.325-.261-.797.032-1.09.292-.293.77-.295 1.035.024A7.97 7.97 0 0 1 16 8c0 1.94-.69 3.718-1.838 5.103m-2.138-2.135c-.246.333-.726.33-1.019.037-.293-.292-.284-.764-.06-1.112A3.5 3.5 0 0 0 11.5 8c0-.697-.204-1.346-.555-1.892-.224-.348-.233-.82.06-1.113s.773-.296 1.02.038C12.638 5.863 13 6.889 13 8a4.98 4.98 0 0 1-.976 2.968" clip-rule="evenodd"/></g><defs><clipPath id="a">
        <path fill="currentColor" d="M0 0h16v16H0z"/></clipPath></defs>
    </symbol>
    <symbol id="switch-icon-volume-slash-fill" viewBox="0 0 16 16">
        <g clip-path="url(#a)">
        <path fill="currentColor" fill-rule="evenodd" d="M3.03 1.97a.75.75 0 0 0-1.06 1.06L3.94 5H1.5A1.5 1.5 0 0 0 0 6.5v3A1.5 1.5 0 0 0 1.5 11h3l2.586 2.586a1.414 1.414 0 0 0 2.414-1V10.56l3.47 3.47a.75.75 0 1 0 1.06-1.061zm8.459 6.317 1.265 1.265C12.915 9.064 13 8.542 13 8a4.98 4.98 0 0 0-.975-2.967c-.247-.334-.727-.33-1.02-.038s-.284.765-.06 1.113a3.5 3.5 0 0 1 .544 2.179m2.422 2.422 1.117 1.117C15.648 10.689 16 9.386 16 8c0-1.94-.69-3.717-1.838-5.102-.264-.32-.743-.317-1.035-.024-.293.293-.29.765-.032 1.09A6.47 6.47 0 0 1 14.5 8c0 .967-.21 1.884-.59 2.709m-7.56-7.56L9.5 6.298V3.414a1.414 1.414 0 0 0-2.414-1z" clip-rule="evenodd"/></g><defs><clipPath id="a">
        <path fill="currentColor" d="M0 0h16v16H0z"/></clipPath></defs>
    </symbol>
</svg>

<div class="switch-icon-demo">
    @foreach ($icons as [$label, $off, $on, $color])
        <x-jds::switch size="lg" checked :aria-label="$label"
            :style="$color ? '--switch-control-bg-checked: color-mix(in oklab, '.$color.' 80%, transparent); --switch-control-bg-checked-hover: var(--switch-control-bg-checked);' : ''">
            <x-slot:content>
                <x-jds::switch.control>
                    <x-jds::switch.thumb>
                        <x-jds::switch.icon>
                            @foreach (['off' => $off, 'on' => $on] as $state => $icon)
                                <svg data-icon-state="{{ $state }}" width="12" height="12" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                    <use href="#switch-icon-{{ $icon }}" />
                                </svg>
                            @endforeach
                        </x-jds::switch.icon>
                    </x-jds::switch.thumb>
                </x-jds::switch.control>
            </x-slot:content>
        </x-jds::switch>
    @endforeach
</div>

<style>
    .switch-icon-demo { display: flex; flex-wrap: wrap; justify-content: center; gap: .75rem; }
    .switch-icon-demo [data-icon-state="off"] { opacity: .7; }
    .switch-icon-demo [data-icon-state="on"],
    .switch-icon-demo label:has(input:checked) [data-icon-state="off"] { display: none; }
    .switch-icon-demo label:has(input:checked) [data-icon-state="on"] { display: block; }
</style>
