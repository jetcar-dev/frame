@php
    $users = [
        [1, 'Kate Moore', 'CEO', 'Active', 'kate@acme.com'],
        [2, 'John Smith', 'CTO', 'Active', 'john@acme.com'],
        [3, 'Sara Johnson', 'CMO', 'On Leave', 'sara@acme.com'],
        [4, 'Michael Brown', 'CFO', 'Active', 'michael@acme.com'],
        [5, 'Emily Davis', 'Product Manager', 'Inactive', 'emily@acme.com'],
        [6, 'Davis Wilson', 'Lead Designer', 'Active', 'davis@acme.com'],
        [7, 'Olivia Martinez', 'Frontend Engineer', 'Active', 'olivia@acme.com'],
        [8, 'James Taylor', 'Backend Engineer', 'Active', 'james@acme.com'],
        [9, 'Sophia Anderson', 'QA Engineer', 'On Leave', 'sophia@acme.com'],
        [10, 'Liam Thomas', 'DevOps Engineer', 'Active', 'liam@acme.com'],
        [11, 'Lucas Martinez', 'Product Manager', 'Active', 'lucas@acme.com'],
        [12, 'Emma Johnson', 'Frontend Engineer', 'Active', 'emma@acme.com'],
        [13, 'Noah Davis', 'Backend Engineer', 'Active', 'noah@acme.com'],
        [14, 'Ava Wilson', 'Lead Designer', 'Active', 'ava@acme.com'],
        [15, 'Oliver Martinez', 'Frontend Engineer', 'Active', 'oliver@acme.com'],
        [16, 'Isabella Johnson', 'Backend Engineer', 'Active', 'isabella@acme.com'],
        [17, 'Mia Davis', 'Lead Designer', 'Active', 'mia@acme.com'],
        [18, 'William Wilson', 'Frontend Engineer', 'Active', 'william@acme.com'],
    ];
    $statusColors = ['Active' => 'success', 'On Leave' => 'warning', 'Inactive' => 'danger'];
@endphp

<x-jds::table style="width: 100%;">
    <x-jds::table.scroll-container style="height: 280px;">
        <x-jds::table.content id="table-async-demo" aria-label="Async loading table" style="min-width: 600px;">
            <x-jds::table.header style="position: sticky; inset-block-start: 0; z-index: 1; background: var(--jds-surface-secondary);">
                <x-jds::table.column is-row-header>Name</x-jds::table.column>
                <x-jds::table.column>Role</x-jds::table.column>
                <x-jds::table.column>Status</x-jds::table.column>
                <x-jds::table.column>Email</x-jds::table.column>
            </x-jds::table.header>
            <x-jds::table.body>
                @foreach (array_slice($users, 0, 6) as [$id, $name, $role, $status, $email])
                    <x-jds::table.row :row-key="$id">
                        <x-jds::table.cell is-row-header>{{ $name }}</x-jds::table.cell>
                        <x-jds::table.cell>{{ $role }}</x-jds::table.cell>
                        <x-jds::table.cell>
                            <x-jds::chip :color="$statusColors[$status]" size="sm" variant="soft">{{ $status }}</x-jds::chip>
                        </x-jds::table.cell>
                        <x-jds::table.cell>{{ $email }}</x-jds::table.cell>
                    </x-jds::table.row>
                @endforeach
                <x-jds::table.load-more :columns="4">
                    <x-jds::table.load-more-content>
                        <x-jds::spinner aria-label="Loading more team members" size="md" />
                    </x-jds::table.load-more-content>
                </x-jds::table.load-more>
            </x-jds::table.body>
        </x-jds::table.content>
    </x-jds::table.scroll-container>
</x-jds::table>

<template id="table-async-more">
    @foreach (array_slice($users, 6) as [$id, $name, $role, $status, $email])
        <x-jds::table.row :row-key="$id">
            <x-jds::table.cell is-row-header>{{ $name }}</x-jds::table.cell>
            <x-jds::table.cell>{{ $role }}</x-jds::table.cell>
            <x-jds::table.cell>
                <x-jds::chip :color="$statusColors[$status]" size="sm" variant="soft">{{ $status }}</x-jds::chip>
            </x-jds::table.cell>
            <x-jds::table.cell>{{ $email }}</x-jds::table.cell>
        </x-jds::table.row>
    @endforeach
</template>

<script>
    (() => {
        const table = document.getElementById('table-async-demo');
        const remaining = Array.from(document.getElementById('table-async-more').content.children);
        let loading = false;

        table.addEventListener('loadmore', ({target: sentinel}) => {
            if (loading || remaining.length === 0) return;

            loading = true;
            table.setAttribute('aria-busy', 'true');
            // Replace this delay and template with a request to your next-page endpoint.
            setTimeout(() => {
                const next = remaining.splice(0, 6);
                if (remaining.length > 0) next.push(sentinel.cloneNode(true));
                sentinel.replaceWith(...next);
                table.removeAttribute('aria-busy');
                loading = false;
            }, 1500);
        });
    })();
</script>
