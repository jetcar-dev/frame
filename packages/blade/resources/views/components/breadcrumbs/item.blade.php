@aware(['jdsBreadcrumbs' => null])
@props(['href' => null, 'isDisabled' => false, 'linkClass' => null])
{{ $jdsBreadcrumbs()->registerItem($attributes, $slot, $href, $isDisabled, $linkClass) }}
