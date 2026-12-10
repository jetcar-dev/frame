@if ($showTooltip)
    @if (isset($tooltip) && $tooltip->isNotEmpty())
        {{ $tooltip }}
    @else
        <x-jds::chart-tooltip :hide-label="$hideTooltipLabel ?? false" />
    @endif
@endif
