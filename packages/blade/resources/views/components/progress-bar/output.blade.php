@aware(['jdsProgressIndicator' => null])

<span {{ $attributes->class('jds-progress-bar__output')->merge(['data-slot' => 'progress-bar-output']) }}>@if ($slot->isEmpty()){{ $jdsProgressIndicator?->__invoke()->valueText() }}@else{{ $slot }}@endif</span>
