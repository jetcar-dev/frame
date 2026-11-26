<span {{ $badgeAttributes($attributes) }}>@if ($usesImplicitLabel($slot))<x-jds::badge.label>{{ $slot }}</x-jds::badge.label>@else{{ $slot }}@endif</span>
