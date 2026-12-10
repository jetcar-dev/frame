@php($columns = [
    ['id' => 'project', 'header' => 'Project', 'isRowHeader' => true, 'width' => '23.5%'],
    ['id' => 'owner', 'header' => 'Owner', 'width' => '22.5%'],
    ['id' => 'files', 'header' => 'Files', 'align' => 'center', 'width' => '19%'],
    ['id' => 'updated', 'header' => 'Last Updated'],
])
<style>
    .demo-projects { display:grid; gap:1rem; width:100%; max-width:56rem; min-width:0; }
    .demo-projects > h3 { margin:0; font-size:1.25rem; font-weight:700; line-height:1.75rem; }
    .demo-projects .jds-table__empty > td { padding:0; }
    .demo-projects .jds-empty-state { min-height:20.75rem; margin-inline:auto; justify-content:center; }
    .demo-projects .jds-empty-state__media { border:1px solid var(--jds-border); }
</style>
<section class="demo-projects" aria-labelledby="projects-title">
    <h3 id="projects-title">Projects</h3>
    <x-jds::data-grid :columns="$columns" :rows="[]" aria-labelledby="projects-title">
        <x-slot:empty>
            <x-jds::empty-state size="sm">
                <x-jds::empty-state.header>
                    <x-jds::empty-state.media variant="icon" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"><path d="M2 12V4a1 1 0 0 1 1-1h3l2 2h4a1 1 0 0 1 1 1v1M2 12l2-4a1 1 0 0 1 1-1h8a1 1 0 0 1 .9 1.4l-1.7 3.5a2 2 0 0 1-1.8 1.1H3a1 1 0 0 1-1-1Z"/></svg>
                    </x-jds::empty-state.media>
                    <x-jds::empty-state.title>No Projects Yet</x-jds::empty-state.title>
                    <x-jds::empty-state.description>Get started by creating your first project. You can always import existing projects later.</x-jds::empty-state.description>
                </x-jds::empty-state.header>
                <x-jds::empty-state.content>
                    <x-jds::button variant="outline" onclick="this.closest('section').querySelector('dialog').showModal()">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><path d="M8 2.5v11m-5.5-5.5h11"/></svg>
                        Create Project
                    </x-jds::button>
                </x-jds::empty-state.content>
            </x-jds::empty-state>
        </x-slot:empty>
    </x-jds::data-grid>
    <dialog aria-label="Create Project">
        <form method="dialog" style="display:grid;gap:1rem">
            <x-jds::text-field name="project"><x-jds::label>Project Name</x-jds::label><x-jds::input required /></x-jds::text-field>
            <x-jds::button type="submit">Create</x-jds::button>
        </form>
    </dialog>
</section>
