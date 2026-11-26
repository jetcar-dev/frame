<div class="jds-textfield" style="width: min(100%, 16rem);">
    <x-jds::label for="workspace-slug">Workspace URL</x-jds::label>
    <x-jds::input id="workspace-slug" placeholder="acme" aria-describedby="workspace-slug-hint" full-width />
    <x-jds::description id="workspace-slug-hint" class="workspace-hint">
        Lowercase letters and hyphens only. Used in app.example.com/acme
    </x-jds::description>
</div>

<style>
    .workspace-hint {
        line-height: 1.625;
        letter-spacing: .025em;
    }
</style>
