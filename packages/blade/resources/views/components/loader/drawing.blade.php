@switch($drawing)
    @case('ring')
        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2.4" opacity=".2" />
        <path class="jds-loader__arc" d="M22 12a10 10 0 0 1-10 10" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" />
        @break
    @case('classic')
        @for ($i = 0; $i < 12; $i++)
            <g transform="rotate({{ 90 + $i * 30 }} 12 12)">
                <rect class="jds-loader__tick" style="--i:{{ $i }}" x="11.05" y=".2" width="1.9" height="5.8" rx="1" fill="currentColor" />
            </g>
        @endfor
        @break
    @case('dots')
        @foreach ([3, 12, 21] as $x)
            <circle class="jds-loader__dot" style="--i:{{ $loop->index }}" cx="{{ $x }}" cy="12" r="3" fill="currentColor" />
        @endforeach
        @break
    @case('pulse')
        <circle class="jds-loader__beat" cx="12" cy="12" r="4.85" fill="currentColor" />
        @break
    @case('scan')
        <rect class="jds-loader__frame" x="3" y="3" width="18" height="18" stroke="currentColor" stroke-width="1.6" opacity=".22" />
        <path class="jds-loader__scanline" d="M7.5 6.5h9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" />
        @break
    @case('grid')
        @for ($i = 0; $i < 9; $i++)
            <rect class="jds-loader__cell" style="--i:{{ $i }}" x="{{ ($i % 3) * 9 }}" y="{{ intdiv($i, 3) * 9 }}" width="6" height="6" fill="currentColor" />
        @endfor
        @break
    @case('shuffle')
        @foreach ([[0, 0, 0], [11, 0, 1200], [11, 11, 2400]] as [$x, $y, $phase])
            <rect class="jds-loader__tile" style="--phase:{{ $phase }}ms;--dx:{{ $x }}px;--dy:{{ $y }}px" x="2" y="2" width="9" height="9" fill="currentColor" />
        @endforeach
        @break
    @case('wave')
        @for ($i = 0; $i < 5; $i++)
            <rect class="jds-loader__bar" style="--i:{{ $i }}" x="{{ $i * 5.4 }}" y="0" width="2.4" height="24" rx="1.2" fill="currentColor" />
        @endfor
        @break
    @case('sparkle')
        @foreach ([[12, 11, 8], [4.3, 5.3, 4.2], [19.7, 6.2, 4.2], [18.7, 18.2, 4.2], [5.3, 18.7, 4.2]] as [$x, $y, $r])
            <path class="jds-loader__star" style="--i:{{ $loop->index }}" fill="currentColor"
                d="M{{ $x }} {{ $y-$r }} Q{{ $x+1 }} {{ $y-1 }} {{ $x+$r }} {{ $y }} Q{{ $x+1 }} {{ $y+1 }} {{ $x }} {{ $y+$r }} Q{{ $x-1 }} {{ $y+1 }} {{ $x-$r }} {{ $y }} Q{{ $x-1 }} {{ $y-1 }} {{ $x }} {{ $y-$r }}Z" />
        @endforeach
        @break
    @case('atom')
        <g stroke="currentColor" stroke-width=".8">
            <circle cx="8" cy="8" r="7.6" />
            @foreach ([90, -30, 30] as $angle)
                <g transform="rotate({{ $angle }} 8 8)">
                    <circle class="jds-loader__orbit" style="--i:{{ $loop->index }};--orbit-rest:{{ $loop->first ? 1 : .5 }}" cx="8" cy="8" r="7.6" />
                </g>
            @endforeach
        </g>
        @break
    @case('morph')
        @php
            $vertices = [[12, 3.8], [20.9, 19.3], [3.1, 19.3]];
        @endphp
        <g fill="currentColor">
            @for ($i = 0; $i < 18; $i++)
                @php
                    $angle = $i * M_PI / 9 - M_PI / 2;
                    [$u, $v] = [cos($angle), sin($angle)];
                    [$x, $y] = [12 + 8.1 * $u, 12 + 8.1 * $v];
                    [$ax, $ay] = $vertices[intdiv($i, 6)];
                    [$bx, $by] = $vertices[(intdiv($i, 6) + 1) % 3];
                    $t = ($i % 6) / 6;
                    $triangleX = $ax + ($bx - $ax) * $t;
                    $triangleY = $ay + ($by - $ay) * $t;
                    // A superellipse rounds the square without a discontinuity at its corners.
                    $square = 7 / ((abs($u) ** 4 + abs($v) ** 4) ** .25);
                @endphp
                <circle class="jds-loader__morph-point" cx="{{ round($x, 3) }}" cy="{{ round($y, 3) }}" r=".98"
                    style="--tx:{{ round($triangleX - $x, 3) }}px;--ty:{{ round($triangleY - $y, 3) }}px;--sx:{{ round(12 + $square * $u - $x, 3) }}px;--sy:{{ round(12 + $square * $v - $y, 3) }}px;--bx:{{ round(.38 * $u, 3) }}px;--by:{{ round(.38 * $v, 3) }}px" />
            @endfor
        </g>
        @break
    @case('helix')
        <g class="jds-loader__helix" fill="currentColor">
            @for ($i = 0; $i < 35; $i++)
                @php
                    // Project a spiral on a sphere. Longitude controls visible depth.
                    $latitude = ($i - 17) / 18;
                    $radius = sqrt(1 - $latitude ** 2) * 9.65;
                    $phase = fmod($i * 137.508 + 80, 360);
                @endphp
                <circle class="jds-loader__helix-point" cx="12" cy="{{ round(12 + 9.1 * $latitude, 3) }}" r=".96"
                    style="--phase:{{ round($phase, 3) }}deg;--orbit-x:{{ round($radius, 3) }}px;--orbit-y:{{ round($radius * .16, 3) }}px" />
            @endfor
        </g>
        @break
    @case('twist')
        <g fill="currentColor">
            <circle cx="12" cy="2.8" r=".74" opacity=".58" />
            <circle cx="12" cy="21.2" r=".52" opacity=".55" />
            @foreach ([[18.7, 6.8, 2.45, 8, 0], [12, 9.7, 3.35, 12, 200], [5.3, 6.8, 2.45, 8, 400]] as [$y, $radius, $depth, $count, $delay])
                <g class="jds-loader__twist-band" style="--band-delay:{{ $delay }}ms;--orbit-x:{{ $radius }}px;--orbit-y:{{ $depth }}px">
                    @for ($i = 0; $i < $count; $i++)
                        <circle class="jds-loader__twist-point" cx="12" cy="{{ $y }}" r="1"
                            style="--phase:{{ round(20 + $i * 360 / $count, 3) }}deg" />
                    @endfor
                </g>
            @endforeach
        </g>
        @break
    @case('infinity')
        <path d="M18 12c-3.6-4.1-5.9-5.9-9.4-5.9a5.9 5.9 0 0 0 0 11.8c3.5 0 5.8-1.8 9.4-5.9s5.9-5.9 9.4-5.9a5.9 5.9 0 0 1 0 11.8c-3.5 0-5.8-1.8-9.4-5.9Z"
            stroke="currentColor" stroke-width="2.4" opacity=".2" />
        <path class="jds-loader__infinity-trace" transform="translate(36 0) scale(-1 1)" d="M18 12c-3.6-4.1-5.9-5.9-9.4-5.9a5.9 5.9 0 0 0 0 11.8c3.5 0 5.8-1.8 9.4-5.9s5.9-5.9 9.4-5.9a5.9 5.9 0 0 1 0 11.8c-3.5 0-5.8-1.8-9.4-5.9Z"
            pathLength="100" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-dasharray="14 86" />
        @break
@endswitch
