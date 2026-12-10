@php
    $models = [
        ['composer-2.5', 'Composer 2.5', 'Fast', 'Composer 2.5 (fast)', 'Balanced model for quick code review follow-ups and everyday implementation work.', '200k', 'Fast responses tuned for short iteration loops.', 'balanced'],
        ['opus-4.8', 'Opus 4.8', '1M High', 'Opus 4.8', 'Deep reasoning model for large codebases, architecture changes, and careful reviews.', '1M', 'Best when quality matters more than speed.', 'high'],
        ['gpt-5.5', 'GPT-5.5', '1M High', 'GPT-5.5', 'General intelligence model with strong planning and implementation range.', '1M', 'Use for broad product work that mixes code, writing, and analysis.', 'high'],
        ['sonnet-4.6', 'Sonnet 4.6', '1M Medium', 'Sonnet 4.6', 'Steady reasoning model for long conversations and nuanced implementation tradeoffs.', '1M', 'A balanced pick for sustained pair-programming sessions.', 'medium'],
        ['codex-5.3', 'Codex 5.3', 'High Fast', 'Codex 5.3 (fast)', 'OpenAI’s model specifically for coding. Good for ambitious coding tasks.', '272k', 'The same Codex 5.3 model, using OpenAI’s fast priority processing at 2x the price.', 'high'],
        ['opus-4.6', 'Opus 4.6', '1M High', 'Opus 4.6', 'Reliable advanced model for complex code generation and careful refactors.', '1M', 'Good for multi-file work where context retention is the priority.', 'high'],
        ['gemini-3.1-pro', 'Gemini 3.1 Pro', '', 'Gemini 3.1 Pro', 'Fast multimodal reasoning model with strong analysis and synthesis skills.', '1M', 'Useful when exploring alternatives or comparing implementation approaches.', 'pro'],
    ];
    $modes = ['auto' => ['Auto', 'Efficiency'], 'premium' => ['Premium', 'Intelligence']];
    $modelSources = ['marketplace' => 'Browse Marketplace', 'provider' => 'Connect Provider', 'api-key' => 'Import API Key'];
@endphp
<div class="review-composer-demo" style="box-sizing:border-box;display:flex;width:100%;max-width:800px;min-width:0;flex-direction:column;gap:.75rem">
    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:.375rem">
        <x-jds::button size="sm" variant="outline" style="border-radius:999px">
            Review
            <span style="color:var(--jds-success-soft-foreground);font-weight:600">+469</span>
            <span style="color:var(--jds-danger-soft-foreground);font-weight:600">-34</span>
        </x-jds::button>
        <x-jds::button size="sm" class="review-composer-commit" variant="outline" style="border-radius:999px">Create Branch &amp; Commit</x-jds::button>
        <x-jds::popover>
            <x-jds::button size="sm" variant="outline" is-icon-only aria-label="More actions" style="border-radius:999px">
                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><circle cx="3" cy="8" r="1.5"/><circle cx="8" cy="8" r="1.5"/><circle cx="13" cy="8" r="1.5"/></svg>
            </x-jds::button>
            <x-jds::popover.content placement="bottom end" :offset="8" style="width:min(320px,calc(100vw - 2rem));padding:0">
                <x-jds::popover.dialog aria-label="Actions to pin" style="padding:0">
                    <div style="padding:.5rem">
                        <x-jds::input id="review-composer-pin-search" aria-label="Search actions to pin" placeholder="Search Actions to Pin" autofocus style="width:100%;border:0;box-shadow:none;background:transparent;padding-inline:.5rem" />
                    </div>
                    <div style="border-block:1px solid var(--jds-separator)">
                        <x-jds::list-box id="review-composer-pin-items" aria-label="Actions to pin" style="max-height:min(440px,calc(100vh - 9rem));overflow:auto;padding:.5rem">
                            @foreach (['agent-browser', 'ai-sdk', 'automate', 'babysit', 'canvas'] as $action)
                                <x-jds::list-box.item :value="$action" :text-value="$action" :data-pin-action="$action">{{ $action }}</x-jds::list-box.item>
                            @endforeach
                        </x-jds::list-box>
                        <p id="review-composer-no-pins" hidden style="height:6rem;margin:0;padding:2.25rem 1.25rem;color:var(--jds-muted);font-size:.875rem">No actions found</p>
                    </div>
                    <x-jds::button variant="ghost" full-width style="height:3rem;justify-content:space-between;border-radius:0 0 1rem 1rem;padding-inline:1rem">
                        Browse Marketplace
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><path d="M4 12l8-8M6 4h6v6"/></svg>
                    </x-jds::button>
                </x-jds::popover.dialog>
            </x-jds::popover.content>
        </x-jds::popover>
    </div>

    <x-jds::prompt-input id="review-composer" layout="compact">
        <input type="hidden" id="review-composer-model-value" name="model" value="composer-2.5">
        <input type="hidden" id="review-composer-mode-value" name="model_mode" value="auto">
        <input type="hidden" id="review-composer-source-value" name="model_source" value="">
        <x-jds::prompt-input.shell>
            <x-jds::prompt-input.content>
                <x-jds::prompt-input.textarea placeholder="Send follow-up" aria-label="Message" />
            </x-jds::prompt-input.content>
            <x-jds::prompt-input.toolbar>
                <x-jds::prompt-input.toolbar-start id="review-composer-toolbar-start">
                    <x-jds::prompt-input.action aria-label="Add context" tooltip="Add context" style="--jds-button-fg:var(--jds-muted)">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M8 1.75a.75.75 0 0 1 .75.75v4.75h4.75a.75.75 0 0 1 0 1.5H8.75v4.75a.75.75 0 0 1-1.5 0V8.75H2.5a.75.75 0 0 1 0-1.5h4.75V2.5A.75.75 0 0 1 8 1.75" /></svg>
                    </x-jds::prompt-input.action>
                </x-jds::prompt-input.toolbar-start>
                <x-jds::prompt-input.toolbar-end id="review-composer-toolbar-end">
                    <x-jds::popover id="review-composer-model" class="review-composer-model">
                        <x-jds::button id="review-composer-model-trigger" class="review-model-trigger" size="sm" variant="ghost" aria-label="Model, Composer 2.5 Fast">
                            <span class="review-model-text"><span id="review-composer-model-name">Composer 2.5</span><span id="review-composer-model-meta">Fast</span></span>
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M2.97 5.47a.75.75 0 0 1 1.06 0L8 9.44l3.97-3.97a.75.75 0 0 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 0 1 0-1.06" /></svg>
                        </x-jds::button>
                        <x-jds::popover.content id="review-composer-model-panel" class="review-model-menu" placement="bottom end" :container-padding="16">
                            <x-jds::popover.dialog aria-label="Model">
                                <div class="review-model-filters">
                                    <x-jds::input id="review-composer-model-search" class="review-model-search" aria-label="Search models" placeholder="Search models" />
                                    <div class="review-model-max">
                                        <span>MAX Mode</span>
                                        <x-jds::switch id="review-composer-max" name="max_mode" value="1" aria-label="MAX Mode" checked />
                                    </div>
                                </div>
                                <div class="review-model-section">
                                    <x-jds::list-box id="review-composer-modes" aria-label="Model modes" selection-mode="single" :default-selected-keys="['auto']" disallow-empty-selection>
                                        @foreach ($modes as $value => [$label, $meta])
                                            <x-jds::list-box.item :$value :text-value="$label.' '.$meta">
                                                <span class="review-model-text"><strong>{{ $label }}</strong><span>{{ $meta }}</span></span>
                                                <x-jds::list-box.item-indicator />
                                            </x-jds::list-box.item>
                                        @endforeach
                                    </x-jds::list-box>
                                </div>
                                <div class="review-model-section">
                                    <x-jds::list-box id="review-composer-model-options" aria-label="Models" selection-mode="single" :default-selected-keys="['composer-2.5']" disallow-empty-selection>
                                        @foreach ($models as [$value, $name, $meta, $title, $description, $context, $note, $version])
                                            <x-jds::list-box.item :$value :text-value="trim($name.' '.$meta)" :data-model="$value" :data-name="$name" :data-meta="$meta">
                                                <span class="review-model-text"><span>{{ $name }}</span><span>{{ $meta }}</span></span>
                                                @if ($value === 'codex-5.3')<span class="review-model-edit">Edit</span>@endif
                                                <x-jds::list-box.item-indicator />
                                                <template>
                                                    <h3>{{ $title }}</h3>
                                                    <p>{{ $description }}</p>
                                                    <p>{{ $context }} context window</p>
                                                    <p class="review-model-note">{{ $note }}</p>
                                                    <p><em>Version: {{ $version }} reasoning effort</em></p>
                                                </template>
                                            </x-jds::list-box.item>
                                        @endforeach
                                    </x-jds::list-box>
                                    <p id="review-composer-model-empty" hidden>No models found</p>
                                </div>
                                <x-jds::button id="review-composer-add-models" class="review-model-add" variant="ghost" full-width aria-controls="review-composer-model-sources" aria-haspopup="listbox" aria-expanded="false">
                                    <span>Add Models</span>
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M5.47 2.97a.75.75 0 0 1 1.06 0l4.5 4.5a.75.75 0 0 1 0 1.06l-4.5 4.5a.75.75 0 1 1-1.06-1.06L9.44 8 5.47 4.03a.75.75 0 0 1 0-1.06" /></svg>
                                </x-jds::button>
                                <div id="review-composer-model-detail" class="review-model-flyout review-model-detail" popover="manual"></div>
                                <div id="review-composer-model-sources" class="review-model-flyout review-model-sources" popover="manual">
                                    <x-jds::list-box aria-label="Add models" selection-mode="single" disallow-empty-selection>
                                        @foreach ($modelSources as $value => $label)
                                            <x-jds::list-box.item :$value :text-value="$label">
                                                <span>{{ $label }}</span><x-jds::list-box.item-indicator />
                                            </x-jds::list-box.item>
                                        @endforeach
                                    </x-jds::list-box>
                                </div>
                            </x-jds::popover.dialog>
                        </x-jds::popover.content>
                    </x-jds::popover>
                    <x-jds::prompt-input.action aria-label="Voice input" tooltip="Voice input" class="review-composer-voice" variant="ghost">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd" d="M9.5 7V3.5a1.5 1.5 0 1 0-3 0V7a1.5 1.5 0 1 0 3 0M8 .5a3 3 0 0 0-3 3V7a3 3 0 0 0 6 0V3.5a3 3 0 0 0-3-3m.75 12.454A6 6 0 0 0 14 7v-.25a.75.75 0 0 0-1.5 0V7a4.5 4.5 0 1 1-9 0v-.25a.75.75 0 0 0-1.5 0V7c0 3.06 2.29 5.585 5.25 5.954v1.796a.75.75 0 0 0 1.5 0z" /></svg>
                    </x-jds::prompt-input.action>
                    <x-jds::prompt-input.send send-label="Send message" class="review-composer-send" />
                </x-jds::prompt-input.toolbar-end>
            </x-jds::prompt-input.toolbar>
        </x-jds::prompt-input.shell>
    </x-jds::prompt-input>

    <div class="review-composer-footer" style="display:flex;justify-content:space-between;gap:.75rem;color:var(--jds-muted)">
        <div style="display:flex;gap:1rem">
            <span style="display:inline-flex;align-items:center;gap:.375rem">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><circle cx="4" cy="3" r="1.4"/><circle cx="4" cy="13" r="1.4"/><circle cx="12" cy="5" r="1.4"/><path d="M4 4.5v7M12 6.5A4.5 4.5 0 0 1 7.5 11H4"/></svg>
                develop
            </span>
            <span style="display:inline-flex;align-items:center;gap:.375rem">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><rect x="2" y="3" width="12" height="8" rx="1.5"/><path d="M8 11v2m-3 0h6"/></svg>
                Local
            </span>
        </div>
        <div style="display:flex;align-items:center;gap:.5rem;font-variant-numeric:tabular-nums">
            <x-jds::progress-circle value="32" size="sm" color="default" aria-label="Task progress">
                <x-jds::progress-circle.track>
                    <x-jds::progress-circle.track-circle />
                    <x-jds::progress-circle.fill-circle />
                </x-jds::progress-circle.track>
            </x-jds::progress-circle>
            32%
        </div>
    </div>
</div>

<style>
    .review-composer-demo { padding:1rem; }
    .review-composer-footer { padding-inline:.5rem;font-size:.75rem; }
    #review-composer-pin-items[hidden], #review-composer-pin-items [hidden] { display:none; }
    .review-composer-model { min-width:0; }
    .review-composer-model .review-model-trigger {
        --jds-button-bg:transparent;
        --jds-button-bg-hover:var(--jds-default-hover);
        --jds-button-fg:var(--jds-foreground);
        --jds-button-height:2rem;
        max-width:180px;
        gap:.25rem;
        border-radius:999px;
        padding-inline:.5rem;
        font-size:.875rem;
        font-weight:400;
    }
    .review-composer-model .review-model-trigger[aria-expanded="true"] {
        --jds-button-bg-hover:transparent;
        background:transparent;
    }
    .review-model-trigger > svg { transition:rotate .15s ease-out; }
    .review-model-trigger[aria-expanded="true"] > svg { rotate:180deg; }
    .review-model-text { display:flex;min-width:0;align-items:center;gap:.25rem;font-weight:400; }
    .review-model-text > :first-child { overflow:hidden;text-overflow:ellipsis;white-space:nowrap; }
    .review-model-text > :nth-child(2), .review-model-trigger > svg, .review-model-edit { color:var(--jds-muted); }
    .review-model-text > :nth-child(2) { flex-shrink:0; }
    .review-model-text > :nth-child(2):empty { display:none; }
    .review-model-menu.jds-popover {
        width:min(320px,calc(100vw - 2rem));
        max-height:min(560px,var(--jds-popover-available-height,calc(100vh - 2rem)));
        border-radius:1rem;
        padding:0;
        overflow-x:hidden;
        overflow-y:auto;
        scrollbar-width:thin;
    }
    .review-model-menu [data-slot="popover-dialog"] { max-height:none;overflow:visible;padding:0; }
    .review-model-filters { display:flex;flex-direction:column;gap:.25rem;padding:.5rem;padding-block-start:0; }
    .review-model-search {
        width:100%;height:2.25rem;border:0;background:transparent;box-shadow:none;padding-inline:.5rem;
        font-size:.875rem;
    }
    .review-model-max { display:flex;height:2.5rem;justify-content:space-between;align-items:center;gap:1rem;padding-inline:.5rem;font-size:.875rem; }
    .review-model-max [data-selected="true"] > .jds-switch__control { background:var(--jds-success); }
    .review-model-section { border-top:1px solid var(--jds-separator); }
    .review-model-section [data-slot="list-box"], .review-model-sources [data-slot="list-box"] { padding:.5rem; }
    .review-model-section [data-slot="list-box-item"] { min-height:2.25rem; }
    #review-composer-modes [data-slot="list-box-item-indicator"] { display:none; }
    .review-model-menu [hidden] { display:none; }
    #review-composer-model-empty { padding:.5rem 1rem;color:var(--jds-muted);font-size:.875rem; }
    @media (prefers-reduced-motion:reduce) {
        .review-model-trigger > svg { transition:none; }
    }
    .review-model-edit { display:none;margin-inline-start:auto;font-size:.875rem;font-weight:400; }
    [data-model]:is(:hover,:focus-visible,[data-focused="true"]) > .review-model-edit { display:block; }
    .review-model-menu .review-model-add {
        --jds-button-bg-hover:var(--jds-default-hover);
        --jds-button-fg:var(--jds-muted);
        height:2.75rem;
        justify-content:space-between;
        border-radius:0 0 1rem 1rem;
        border-top:1px solid var(--jds-separator);
        padding-inline:1rem;
        font-size:.875rem;
        font-weight:400;
    }
    .review-model-flyout {
        position:fixed;
        inset:auto;
        box-sizing:border-box;
        max-width:calc(100vw - 2rem);
        max-height:min(440px,calc(100vh - 2rem));
        margin:0;
        overflow:auto;
        border:0;
        border-radius:1rem;
        color:var(--jds-overlay-foreground,var(--jds-foreground));
        background:var(--jds-overlay);
        box-shadow:var(--jds-overlay-shadow);
    }
    .review-model-detail { width:360px;padding:1.25rem;font-size:.875rem; }
    .review-model-detail h3 { margin:0;font-size:1.125rem;font-weight:600; }
    .review-model-detail p { margin:1.5rem 0 0;line-height:1.625; }
    .review-model-detail h3 + p { margin-top:.5rem; }
    .review-model-note { color:var(--jds-warning); }
    .review-model-sources { width:220px;padding:0; }
    #review-composer:not([data-draft="true"]) .review-composer-send { display:none; }
    #review-composer .review-composer-send,
    #review-composer:not([data-draft="true"]) .review-composer-voice {
        --jds-button-bg: var(--jds-foreground);
        --jds-button-fg: var(--jds-background);
        --jds-button-bg-hover: color-mix(in oklab,var(--jds-foreground) 90%,transparent);
    }
    @media (width >= 40rem) {
        .review-composer-demo { padding:1.25rem; }
        .review-composer-footer { padding-inline:1rem;font-size:.875rem; }
    }
    @media (width < 40rem) {
        .review-composer-model, .review-composer-commit { display:none; }
    }
    @media (width >= 420px) {
        #review-composer[data-expanded] .review-composer-model { display:block; }
    }
</style>

<script>
    const composer = document.getElementById('review-composer');
    composer.oninput = () => {
        composer.dataset.draft = String(Boolean(composer.value.trim()));
    };
    composer.onsubmit = event => {
        event.preventDefault();
        composer.value = '';
        composer.dataset.draft = 'false';
    };
    const modelSelector = document.getElementById('review-composer-model');
    const modelTrigger = document.getElementById('review-composer-model-trigger');
    const modelPanel = document.getElementById('review-composer-model-panel');
    const modelSearch = document.getElementById('review-composer-model-search');
    const modelOptions = document.getElementById('review-composer-model-options');
    const modelModes = document.getElementById('review-composer-modes');
    const modelDetail = document.getElementById('review-composer-model-detail');
    const addModels = document.getElementById('review-composer-add-models');
    const sources = document.getElementById('review-composer-model-sources');
    const sourceOptions = sources.querySelector('[role="listbox"]');
    const modelField = document.getElementById('review-composer-model-value');
    const modeField = document.getElementById('review-composer-mode-value');
    const sourceField = document.getElementById('review-composer-source-value');
    const toolbarStart = document.getElementById('review-composer-toolbar-start');
    const toolbarEnd = document.getElementById('review-composer-toolbar-end');
    const options = [...modelOptions.querySelectorAll('[data-model]')];
    let flyout, anchor, enterTimer, exitTimer;

    new MutationObserver(() => {
        const expanded = composer.hasAttribute('data-expanded');
        const toolbar = expanded ? toolbarStart : toolbarEnd;
        if (modelSelector.parentElement === toolbar) return;
        modelSelector.isOpen = false;
        if (expanded) toolbar.append(modelSelector);
        else toolbar.prepend(modelSelector);
        modelPanel.dataset.preferredPlacement = expanded ? 'bottom start' : 'bottom end';
    }).observe(composer, {attributes:true, attributeFilter:['data-expanded']});

    function sizeModelMenu() {
        const bounds = modelTrigger.getBoundingClientRect();
        const available = modelPanel.dataset.preferredPlacement === 'bottom end' ? bounds.right - 16 : innerWidth - bounds.left - 16;
        modelPanel.style.width = `${Math.min(innerWidth - 32, Math.max(220, Math.min(320, available)))}px`;
    }

    function closeFlyout() {
        clearTimeout(enterTimer);
        clearTimeout(exitTimer);
        flyout?.hidePopover();
        addModels.setAttribute('aria-expanded', 'false');
        anchor?.removeAttribute('aria-describedby');
        flyout = anchor = null;
    }

    function positionFlyout() {
        if (!flyout) return;
        const bounds = anchor.getBoundingClientRect();
        const offset = flyout === sources ? 8 : 12;
        const preferLeft = flyout === modelDetail && modelPanel.dataset.preferredPlacement === 'bottom end';
        const leftSpace = bounds.left - offset - 16;
        const rightSpace = innerWidth - bounds.right - offset - 16;
        const width = flyout.offsetWidth;
        const onLeft = preferLeft ? leftSpace >= width || leftSpace > rightSpace : rightSpace < width && leftSpace > rightSpace;
        const x = onLeft ? bounds.left - width - offset : bounds.right + offset;
        const y = flyout === sources ? bounds.bottom - flyout.offsetHeight : bounds.top + (bounds.height - flyout.offsetHeight) / 2;
        flyout.style.left = `${Math.max(16, Math.min(x, innerWidth - width - 16))}px`;
        flyout.style.top = `${Math.max(16, Math.min(y, innerHeight - flyout.offsetHeight - 16))}px`;
    }

    function showFlyout(panel, trigger) {
        if (flyout === panel && anchor === trigger) {
            clearTimeout(exitTimer);
            return;
        }
        closeFlyout();
        if (!modelSelector.isOpen) return;
        anchor = trigger;
        flyout = panel;
        if (panel === modelDetail) {
            panel.replaceChildren(trigger.querySelector('template').content.cloneNode(true));
            trigger.setAttribute('aria-describedby', panel.id);
        } else {
            addModels.setAttribute('aria-expanded', 'true');
        }
        panel.showPopover();
        positionFlyout();
    }

    function scheduleFlyout(panel, trigger, delay) {
        clearTimeout(enterTimer);
        clearTimeout(exitTimer);
        enterTimer = setTimeout(() => showFlyout(panel, trigger), delay);
    }

    function leaveFlyout() {
        clearTimeout(enterTimer);
        clearTimeout(exitTimer);
        exitTimer = setTimeout(closeFlyout, 100);
    }

    modelSelector.addEventListener('jds:popover-visibility', event => {
        if (event.detail.open) sizeModelMenu();
        else closeFlyout();
    });
    modelTrigger.addEventListener('focus', sizeModelMenu);
    modelTrigger.addEventListener('pointerdown', sizeModelMenu);
    window.addEventListener('resize', () => { sizeModelMenu(); positionFlyout(); });
    modelPanel.addEventListener('scroll', positionFlyout);

    modelSearch.addEventListener('input', () => {
        closeFlyout();
        const query = modelSearch.value.trim().toLowerCase();
        options.forEach(option => { option.hidden = !`${option.dataset.name} ${option.dataset.meta}`.toLowerCase().includes(query); });
        modelOptions.hidden = options.every(option => option.hidden);
        document.getElementById('review-composer-model-empty').hidden = !modelOptions.hidden;
    });

    for (const option of options) {
        option.addEventListener('pointerenter', event => {
            if (event.pointerType !== 'touch') scheduleFlyout(modelDetail, option, 250);
        });
        option.addEventListener('pointerleave', leaveFlyout);
        option.addEventListener('focus', () => scheduleFlyout(modelDetail, option, 250));
        option.addEventListener('blur', leaveFlyout);
    }
    addModels.addEventListener('pointerenter', event => {
        if (event.pointerType !== 'touch') scheduleFlyout(sources, addModels, 120);
    });
    addModels.addEventListener('pointerleave', leaveFlyout);
    addModels.addEventListener('click', () => {
        showFlyout(sources, addModels);
        (sources.querySelector('[tabindex="0"]') ?? sourceOptions).focus();
    });
    for (const panel of [modelDetail, sources]) {
        panel.addEventListener('pointerenter', () => clearTimeout(exitTimer));
        panel.addEventListener('pointerleave', () => {
            if (!panel.contains(document.activeElement)) leaveFlyout();
        });
    }
    sources.addEventListener('focusout', event => {
        if (!sources.contains(event.relatedTarget)) leaveFlyout();
    });
    modelPanel.addEventListener('keydown', event => {
        if (event.key !== 'Escape' || flyout !== sources) return;
        closeFlyout();
        if (sources.contains(event.target)) {
            event.preventDefault();
            addModels.focus();
        }
    });

    modelOptions.addEventListener('change', () => {
        const option = options.find(item => item.dataset.model === modelOptions.value);
        if (!option) return;
        const {model, name, meta} = option.dataset;
        modelField.value = model;
        document.getElementById('review-composer-model-name').textContent = name;
        document.getElementById('review-composer-model-meta').textContent = meta;
        modelTrigger.setAttribute('aria-label', `Model, ${name} ${meta}`.trim());
        modelSelector.isOpen = false;
    });
    modelModes.addEventListener('change', () => { modeField.value = modelModes.value; });
    sourceOptions.addEventListener('change', () => {
        sourceField.value = sourceOptions.value;
    });

    const pinSearch = document.getElementById('review-composer-pin-search');
    const pinList = document.getElementById('review-composer-pin-items');
    const pins = [...document.querySelectorAll('[data-pin-action]')];
    pinSearch.addEventListener('input', () => {
        const query = pinSearch.value.trim().toLowerCase();
        pins.forEach(option => {
            option.hidden = !option.dataset.pinAction.includes(query);
        });
        pinList.hidden = pins.every(option => option.hidden);
        document.getElementById('review-composer-no-pins').hidden = !pinList.hidden;
    });
</script>
