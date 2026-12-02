@if ($kind === 'tab')
    <button {{ $attributes->class('jds-tabs__tab')->merge([
        'type' => 'button', 'id' => $tabId,
        'role' => 'tab', 'data-slot' => 'tabs-tab', 'data-tab-key' => $key,
        'aria-selected' => $selected ? 'true' : 'false',
        'aria-controls' => $panelId,
        'aria-disabled' => $disabled ? 'true' : null,
        'disabled' => $disabled,
        'data-disabled' => $disabled ? 'true' : null,
        'data-selected' => $selected ? 'true' : null,
        'tabindex' => $tabStop && ! $disabled ? 0 : -1,
    ]) }}>{{ $content }}</button>
@else
    <div {{ $attributes->class('jds-tabs__panel')->merge([
        'id' => $panelId, 'role' => 'tabpanel', 'data-slot' => 'tabs-panel',
        'data-tab-key' => $key, 'aria-labelledby' => $tabId,
        'data-orientation' => $orientation, 'hidden' => ! $selected, 'tabindex' => 0,
    ]) }}>{{ $content }}</div>
@endif
