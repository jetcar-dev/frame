@php
    $columns = [
        ['id' => 'name', 'header' => 'Name', 'isRowHeader' => true],
        ['id' => 'job', 'header' => 'Title'],
        ['id' => 'email', 'header' => 'Email'],
        ['id' => 'role', 'header' => 'Role'],
        ['id' => 'action', 'header' => new \Illuminate\Support\HtmlString('<span class="jds-data-grid__status">작업</span>'), 'align' => 'end',
            'cell' => fn ($row) => new \Illuminate\Support\HtmlString(\Illuminate\View\Compilers\BladeCompiler::render(
                '<x-jds::button size="sm" variant="ghost" class="demo-members-edit" data-edit-member="{{ $name }}" aria-label="{{ $name }} Edit">Edit</x-jds::button>', $row))],
    ];
    $rows = [
        ['id' => 1, 'name' => 'Lindsay Walton', 'job' => 'Front-end Developer', 'email' => 'lindsay.walton@example.com', 'role' => 'Member'],
        ['id' => 2, 'name' => 'Courtney Henry', 'job' => 'Designer', 'email' => 'courtney.henry@example.com', 'role' => 'Admin'],
        ['id' => 3, 'name' => 'Tom Cook', 'job' => 'Director of Product', 'email' => 'tom.cook@example.com', 'role' => 'Member'],
        ['id' => 4, 'name' => 'Whitney Francis', 'job' => 'Copywriter', 'email' => 'whitney.francis@example.com', 'role' => 'Admin'],
        ['id' => 5, 'name' => 'Leonard Krasner', 'job' => 'Senior Designer', 'email' => 'leonard.krasner@example.com', 'role' => 'Owner'],
        ['id' => 6, 'name' => 'Floyd Miles', 'job' => 'Principal Designer', 'email' => 'floyd.miles@example.com', 'role' => 'Member'],
    ];
@endphp

<style>
    .demo-members { display:grid; gap:1.5rem; width:100%; max-width:64rem; min-width:0; }
    .demo-members header { display:flex; align-items:center; justify-content:space-between; gap:1rem; }
    .demo-members h3,.demo-members p { margin:0; }
    .demo-members h3 { font-size:1.25rem; font-weight:600; line-height:1.75rem; }
    .demo-members p { margin-block-start:.25rem; color:var(--jds-muted); font-size:.875rem; line-height:1.25rem; }
    .demo-members .demo-members-edit { min-height:1.25rem; height:1.25rem; padding:0 .25rem; }
</style>

<section class="demo-members" aria-labelledby="members-title">
    <header>
        <div>
            <h3 id="members-title">Users</h3>
            <p>A list of all the users in your account including their name, title, email and role.</p>
        </div>
        <x-jds::button size="sm" variant="secondary" data-edit-member="">Add user</x-jds::button>
    </header>
    <x-jds::data-grid variant="secondary" :columns="$columns" :rows="$rows" aria-labelledby="members-title" />
    <dialog aria-labelledby="member-editor-title">
        <form method="dialog" style="display:grid;gap:1rem">
            <h3 id="member-editor-title">Users</h3>
            <x-jds::text-field name="name"><x-jds::label>Name</x-jds::label><x-jds::input required /></x-jds::text-field>
            <x-jds::button type="submit">Done</x-jds::button>
        </form>
    </dialog>
</section>

<script>
    (() => {
        const section = document.currentScript.previousElementSibling;
        const dialog = section.querySelector('dialog');
        section.addEventListener('click', event => {
            const button = event.target.closest('[data-edit-member]');
            if (!button) return;
            const name = button.dataset.editMember;
            dialog.querySelector('h3').textContent = name ? name + ' Edit' : 'Add user';
            dialog.querySelector('input').value = name;
            dialog.showModal();
        });
    })();
</script>
