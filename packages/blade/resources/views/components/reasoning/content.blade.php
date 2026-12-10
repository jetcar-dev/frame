@aware(['jdsReasoning' => null])
@php($root = $jdsReasoning())
<div {{ $root->panelAttributes($attributes, $root->expanded()) }}>
    <div class="jds-reasoning__panel-body"><div class="jds-reasoning__body" data-slot="reasoning-body" @if($root->status === 'streaming') aria-busy="true" @endif>{{ $slot }}</div></div>
</div>
