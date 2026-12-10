@aware(['jdsChainOfThought' => null])
@props(['status' => null])
{{ $jdsChainOfThought()->step($attributes, $slot, $status, $indicator ?? null) }}
