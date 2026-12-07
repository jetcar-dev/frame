@props(['placement' => 'bottom', 'gap' => 12, 'maxVisibleToasts' => 3, 'scaleFactor' => 0.05, 'width' => 460, 'isExpanded' => false, 'hotkey' => ['altKey', 'KeyT']])
@php
    $placement = in_array($placement, ['top start', 'top', 'top end', 'bottom start', 'bottom', 'bottom end'], true) ? $placement : 'bottom';
@endphp
<section {{ $attributes->class(['jds-toast-region', 'jds-toast-region--'.str_replace(' ', '-', $placement)])->merge([
    'data-slot' => 'toast-region', 'data-placement' => $placement, 'data-gap' => $gap,
    'data-max-visible-toasts' => $maxVisibleToasts, 'data-scale-factor' => $scaleFactor,
    'data-toast-width' => $width, 'data-force-expanded' => $isExpanded ? 'true' : 'false',
    'data-hotkey' => json_encode($hotkey), 'tabindex' => '-1', 'aria-label' => '알림',
]) }} hidden>
    <div class="jds-toast-region__announcer" data-toast-announcer role="status" aria-atomic="true"></div>
    <template data-toast-default>
        <x-jds::toast>
            <x-jds::toast.indicator />
            <x-jds::toast.content>
                <x-jds::toast.title />
                <x-jds::toast.description />
            </x-jds::toast.content>
            <x-jds::toast.action-button />
            <x-jds::toast.close-button />
        </x-jds::toast>
    </template>
    @foreach (['default', 'success', 'warning', 'danger'] as $status)
        <template data-toast-icon="{{ $status }}">
            @include('jds::components.alert.status-icon', ['status' => $status, 'iconSlot' => 'toast-default-icon'])
        </template>
    @endforeach
    <template data-toast-icon="loading"><x-jds::spinner size="sm" /></template>
    {{ $slot }}
</section>
