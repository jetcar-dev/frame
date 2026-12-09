@php
    $users = [
        [4586932, 'Kate Moore', 'kate@acme.com', 'Chief Executive Officer', 'Active', 'portrait-5.webp', 'KM'],
        [5273849, 'John Smith', 'john@acme.com', 'Chief Technology Officer', 'Active', 'portrait-2.webp', 'JS'],
        [7492836, 'Sara Johnson', 'sara@acme.com', 'Chief Marketing Officer', 'On Leave', 'portrait-1.webp', 'SJ'],
        [8293746, 'Michael Brown', 'michael@acme.com', 'Chief Financial Officer', 'Active', 'portrait-3.webp', 'MB'],
        [1234567, 'Emily Davis', 'emily@acme.com', 'Product Manager', 'Inactive', 'portrait-4.webp', 'ED'],
    ];
    $columns = ['id' => 'Worker ID', 'name' => 'Member', 'role' => 'Role', 'status' => 'Status'];
    $statusColors = ['Active' => 'success', 'On Leave' => 'warning', 'Inactive' => 'danger'];
    $actions = [
        ['View', 'tertiary', 'M1.5 8s2.3-4 6.5-4 6.5 4 6.5 4-2.3 4-6.5 4-6.5-4-6.5-4Z M10 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z'],
        ['Edit', 'tertiary', 'M3 10.5 10.5 3l2.5 2.5L5.5 13H3v-2.5Z M9 4.5 11.5 7'],
        ['Delete', 'danger-soft', 'M2.5 4.5h11 M6 4.5V3h4v1.5 M4 4.5l.5 8.5h7l.5-8.5 M6.5 7v3.5 M9.5 7v3.5'],
    ];
    usort($users, fn (array $first, array $second) => strcasecmp($first[1], $second[1]));
@endphp

<style>
    .member-table__worker-id::after {
        display: none;
    }

    .member-table__cell-content {
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .member-table__profile {
        display: flex;
        align-items: center;
        gap: .75rem;
    }

    .member-table__profile-text {
        display: grid;
        font-size: .75rem;
    }

    .member-table__actions {
        display: flex;
        justify-content: end;
        gap: .25rem;
    }
</style>

<x-jds::table style="width: 100%;">
    <x-jds::table.scroll-container>
        <x-jds::table.content aria-label="Table with custom cells" selection-mode="multiple" sort-column="name" sort-direction="ascending" style="min-width: 800px;">
            <x-jds::table.header>
                <x-jds::table.column style="padding-inline-end: 0; width: 2rem;">
                    <x-jds::checkbox slot="selection" aria-label="Select all" />
                </x-jds::table.column>
                @foreach ($columns as $key => $label)
                    <x-jds::table.column :column-key="$key" :is-row-header="$key === 'id'" :class="$key === 'id' ? 'member-table__worker-id' : ''" allows-sorting>
                        <x-jds::table.sortable-column-header>{{ $label }}</x-jds::table.sortable-column-header>
                    </x-jds::table.column>
                @endforeach
                <x-jds::table.column style="text-align: end;">Actions</x-jds::table.column>
            </x-jds::table.header>
            <x-jds::table.body>
                @foreach ($users as [$id, $name, $email, $role, $status, $image, $initials])
                    <x-jds::table.row :row-key="$id">
                        <x-jds::table.cell style="padding-inline-end: 0;">
                            <x-jds::checkbox slot="selection" :aria-label="'Select '.$name" variant="secondary" />
                        </x-jds::table.cell>
                        <x-jds::table.cell :sort-value="$id" is-row-header>
                            <div class="member-table__cell-content">
                                <span style="font-weight: 500;">#{{ $id }}</span>
                                <x-jds::button :aria-label="'Copy ID #'.$id" size="sm" variant="ghost" is-icon-only>
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true" style="color: var(--jds-muted);">
                                        <rect x="5.5" y="5.5" width="7.5" height="7.5" rx="1.25"/>
                                        <path d="M4 10.5H3.5a1 1 0 0 1-1-1v-6a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1V4"/>
                                    </svg>
                                </x-jds::button>
                            </div>
                        </x-jds::table.cell>
                        <x-jds::table.cell :sort-value="$name">
                            <div class="member-table__profile">
                                <x-jds::avatar size="sm">
                                    <x-jds::avatar.image :src="'/images/avatar/'.$image" />
                                    <x-jds::avatar.fallback>{{ $initials }}</x-jds::avatar.fallback>
                                </x-jds::avatar>
                                <span class="member-table__profile-text">
                                    <span>{{ $name }}</span>
                                    <span style="color: var(--jds-muted);">{{ $email }}</span>
                                </span>
                            </div>
                        </x-jds::table.cell>
                        <x-jds::table.cell style="min-width: 13rem;">{{ $role }}</x-jds::table.cell>
                        <x-jds::table.cell style="min-width: 6.25rem;">
                            <x-jds::chip :color="$statusColors[$status]" size="sm" variant="soft">{{ $status }}</x-jds::chip>
                        </x-jds::table.cell>
                        <x-jds::table.cell>
                            <div class="member-table__actions">
                                @foreach ($actions as [$action, $variant, $path])
                                    <x-jds::button :aria-label="$action.' '.$name" :variant="$variant" size="sm" is-icon-only>
                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="{{ $path }}"/>
                                        </svg>
                                    </x-jds::button>
                                @endforeach
                            </div>
                        </x-jds::table.cell>
                    </x-jds::table.row>
                @endforeach
            </x-jds::table.body>
        </x-jds::table.content>
    </x-jds::table.scroll-container>
</x-jds::table>
