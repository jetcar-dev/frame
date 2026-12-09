<div style="box-sizing: border-box; width: min(100%, 37.5rem); padding: 1.5rem; display: grid; gap: 1.5rem;">
<x-jds::item-card-group variant="transparent">
<x-jds::item-card-group.header style="display: flex; align-items: center; justify-content: space-between; margin-bottom: .25rem; padding-inline: .375rem;"><x-jds::item-card-group.title>Source Control</x-jds::item-card-group.title><x-jds::dropdown><x-jds::button size="sm" variant="outline" >Add Provider <x-jds::item-card.glyph name="chevron-down" size="12" /></x-jds::button><x-jds::dropdown.popover><x-jds::dropdown.menu aria-label="Providers"><x-jds::dropdown.item id="github-provider">GitHub</x-jds::dropdown.item><x-jds::dropdown.item id="gitlab-provider">GitLab</x-jds::dropdown.item></x-jds::dropdown.menu></x-jds::dropdown.popover></x-jds::dropdown></x-jds::item-card-group.header>
<x-jds::item-card-group style="overflow: hidden;">
<x-jds::item-card title="GitHub" description="Connected as @jrgarciadev to repositories in organizations: heroui-inc" icon-name="logo-github">
    <x-slot:action><x-jds::button size="sm" variant="outline" >Manage <x-jds::item-card.glyph name="chevron-down" size="12" /></x-jds::button></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="GitLab" description="Connect GitLab for Cloud Agents, Bugbot and enhanced codebase context" icon-name="logo-gitlab">
    <x-slot:action><x-jds::button size="sm" variant="outline" >Connect <x-jds::item-card.glyph name="arrow-up-right-from-square" size="12" /></x-jds::button></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="GitHub Enterprise" description="Register a GitHub Enterprise App via Manifest" icon-name="logo-github" as="button" feedback="ripple" onclick="console.log(this.textContent.trim())">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="GitLab Self Hosted" description="Register a self-hosted GitLab instance" icon-name="logo-gitlab" as="button" feedback="ripple" onclick="console.log(this.textContent.trim())">
    <x-slot:action><x-jds::item-card.glyph name="chevron-right" size="16" /></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
</x-jds::item-card-group>
<x-jds::item-card-group variant="transparent">
<x-jds::item-card-group.header style="padding-inline: .375rem; margin-bottom: .25rem;"><x-jds::item-card-group.title>Integrations</x-jds::item-card-group.title></x-jds::item-card-group.header>
<x-jds::item-card-group style="overflow: hidden;">
<x-jds::item-card title="Slack" description="Work with Cloud Agents from Slack" icon-name="logo-slack">
    <x-slot:action><x-jds::button size="sm" variant="outline" >Connect <x-jds::item-card.glyph name="arrow-up-right-from-square" size="12" /></x-jds::button></x-slot:action>
</x-jds::item-card>
<x-jds::separator />
<x-jds::item-card title="Linear" description="Connect a Linear workspace to delegate issues to Cloud Agents" icon-name="logo-linear">
    <x-slot:action><x-jds::button size="sm" variant="outline" >Connect <x-jds::item-card.glyph name="arrow-up-right-from-square" size="12" /></x-jds::button></x-slot:action>
</x-jds::item-card>
</x-jds::item-card-group>
</x-jds::item-card-group>
</div>
