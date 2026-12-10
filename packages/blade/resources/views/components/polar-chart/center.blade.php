@if ((isset($center) && $center->isNotEmpty()) || $centerValue !== null || $centerLabel !== null)
    <div class="jds-polar-chart__center" data-slot="chart-center">
        @if (isset($center) && $center->isNotEmpty())
            {{ $center }}
        @else
            @if ($centerValue !== null)
                <span class="jds-polar-chart__center-value">{{ $centerValue }}</span>
            @endif
            @if ($centerLabel !== null)
                <span class="jds-polar-chart__center-label">{{ $centerLabel }}</span>
            @endif
        @endif
    </div>
@endif
