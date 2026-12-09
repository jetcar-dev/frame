<button {{ $attributes->class('jds-drop-zone__file-retry-trigger')->merge(['data-slot' => 'drop-zone-file-retry-trigger', 'type' => 'button']) }}>{{ $slot->isEmpty() ? 'Try again' : $slot }}</button>
