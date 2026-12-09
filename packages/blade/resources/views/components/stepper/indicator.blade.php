@aware(['jdsStepper' => null])
{{ $jdsStepper?->__invoke()->part('indicator', ['attributes' => $attributes, 'slot' => $slot, 'complete' => $complete ?? null, 'active' => $active ?? null, 'inactive' => $inactive ?? null]) }}
