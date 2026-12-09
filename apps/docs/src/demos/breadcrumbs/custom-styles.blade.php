<style>
    .product-path { gap: 1rem; }
    .product-path .jds-breadcrumbs__link { font-weight: 600; }
    .product-path .jds-breadcrumbs__separator { color: var(--jds-accent); }
</style>

<x-jds::breadcrumbs class="product-path" aria-label="페이지 경로">
    <x-jds::breadcrumbs.item href="#home">홈</x-jds::breadcrumbs.item>
    <x-jds::breadcrumbs.item href="#products">상품</x-jds::breadcrumbs.item>
    <x-jds::breadcrumbs.item>노트북</x-jds::breadcrumbs.item>
</x-jds::breadcrumbs>
