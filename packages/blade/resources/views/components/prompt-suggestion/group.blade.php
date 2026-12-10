@props(['label' => null, 'description' => null])
<section {{ $attributes->class('jds-prompt-suggestion__group')->merge(['data-slot' => 'prompt-suggestion-group']) }}>
    @if($label || $description)<div class="jds-prompt-suggestion__group-header">
        @if($label)<h3 class="jds-prompt-suggestion__group-label">{{ $label }}</h3>@endif
        @if($description)<p class="jds-prompt-suggestion__group-description">{{ $description }}</p>@endif
    </div>@endif
    {{ $slot }}
</section>
