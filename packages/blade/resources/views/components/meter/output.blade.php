@aware(['jdsProgressIndicator' => null])

<span {{ $attributes->class('jds-meter__output')->merge(['data-slot' => 'meter-output']) }}>@if ($slot->isEmpty()){{ $jdsProgressIndicator?->__invoke()->valueText() }}@else{{ $slot }}@endif</span>
