<span {{ $chipAttributes($attributes) }}>@if (\Jetcar\Jds\Support\SlotContent::isPlainText($slot))<x-jds::chip.label>{{ $slot }}</x-jds::chip.label>@else{{ $slot }}@endif</span>
