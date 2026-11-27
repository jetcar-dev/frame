<div {{ $attributes->class(['jds-alert', "jds-alert--{$status}"])->merge(['data-slot' => 'alert-root']) }}>{{ $slot }}</div>
