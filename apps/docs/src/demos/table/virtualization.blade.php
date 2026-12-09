@php
    $firstNames = ['Emma', 'Liam', 'Olivia', 'Noah', 'Ava', 'James', 'Sophia', 'Oliver', 'Isabella', 'Lucas', 'Mia', 'Ethan', 'Charlotte', 'Mason', 'Amelia', 'Logan', 'Harper', 'Alexander', 'Ella', 'Benjamin'];
    $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez', 'Anderson', 'Taylor', 'Thomas', 'Jackson', 'White', 'Harris', 'Clark', 'Lewis', 'Robinson', 'Walker'];
    $roles = ['Software Engineer', 'Senior Engineer', 'Staff Engineer', 'Product Manager', 'Designer', 'Data Analyst', 'QA Engineer', 'DevOps Engineer', 'Marketing Manager', 'Sales Representative'];
    $rowCount = 1000;
@endphp

<style>
    .virtual-team-table {
        width: 100%;
        min-width: 700px;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .virtual-team-table thead {
        position: sticky;
        inset-block-start: 0;
        z-index: 1;
        background: var(--jds-surface-secondary);
    }

    .virtual-team-table .jds-table__row,
    .virtual-team-table .jds-table__column {
        height: 42px;
    }

    .virtual-team-table .jds-table__cell {
        height: 42px;
        padding-block: .625rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .virtual-team-table .virtual-team-table__spacer td {
        padding: 0;
        border: 0;
    }
</style>

<x-jds::table style="width: 100%;">
    <x-jds::table.scroll-container id="virtual-team-scroll" role="region" aria-label="Team members scroll area" tabindex="0" style="height: 300px; overflow: auto; overflow-anchor: none;">
        <table class="jds-table__content virtual-team-table" aria-label="Virtualized table with 1,000 rows" aria-colcount="3" aria-rowcount="{{ $rowCount + 1 }}">
            <colgroup>
                <col style="width: 25%;">
                <col style="width: 33%;">
                <col style="width: 42%;">
            </colgroup>
            <thead class="jds-table__header">
                <tr aria-rowindex="1">
                    <th class="jds-table__column" scope="col">Name</th>
                    <th class="jds-table__column" scope="col">Role</th>
                    <th class="jds-table__column" scope="col">Email</th>
                </tr>
            </thead>
            <tbody class="jds-table__body"></tbody>
        </table>
    </x-jds::table.scroll-container>
</x-jds::table>

<script>
    (() => {
        const firstNames = {{ \Illuminate\Support\Js::from($firstNames) }};
        const lastNames = {{ \Illuminate\Support\Js::from($lastNames) }};
        const roles = {{ \Illuminate\Support\Js::from($roles) }};
        const rowCount = {{ $rowCount }};
        const viewport = document.getElementById('virtual-team-scroll');
        const body = viewport.querySelector('tbody');
        const rowHeight = 42;
        const overscan = 4;
        let renderedStart = -1;
        let renderedEnd = -1;
        let frame = 0;

        function spacer(count) {
            const row = document.createElement('tr');
            row.className = 'virtual-team-table__spacer';
            row.setAttribute('aria-hidden', 'true');
            const cell = row.insertCell();
            cell.colSpan = 3;
            cell.style.height = `${count * rowHeight}px`;
            return row;
        }

        function memberRow(index) {
            const firstName = firstNames[index % firstNames.length];
            const lastName = lastNames[Math.floor(index / firstNames.length) % lastNames.length];
            const row = document.createElement('tr');
            row.className = 'jds-table__row';
            row.setAttribute('aria-rowindex', index + 2);

            const name = document.createElement('th');
            name.className = 'jds-table__cell';
            name.scope = 'row';
            name.textContent = `${firstName} ${lastName}`;
            row.append(name);

            const role = row.insertCell();
            role.className = 'jds-table__cell';
            role.textContent = roles[index % roles.length];

            const email = row.insertCell();
            email.className = 'jds-table__cell';
            email.textContent = `${firstName.toLowerCase()}.${lastName.toLowerCase()}@acme.com`;
            return row;
        }

        function renderRows() {
            frame = 0;
            const height = viewport.clientHeight;
            if (!height) return;

            const windowSize = Math.ceil(height / rowHeight) + 2 * overscan;
            const lastStart = Math.max(0, rowCount - windowSize);
            const first = Math.max(0, Math.floor(viewport.scrollTop / rowHeight) - overscan);
            const atEnd = viewport.scrollHeight > height && viewport.scrollTop + height >= viewport.scrollHeight - 1;
            const start = atEnd ? lastStart : Math.min(first, lastStart);
            const end = Math.min(start + windowSize, rowCount);
            if (start === renderedStart && end === renderedEnd) return;

            renderedStart = start;
            renderedEnd = end;
            const visible = document.createDocumentFragment();
            if (start > 0) visible.append(spacer(start));
            for (let index = start; index < end; index += 1) {
                visible.append(memberRow(index));
            }
            if (end < rowCount) visible.append(spacer(rowCount - end));
            body.replaceChildren(visible);
        }

        function scheduleRender() {
            if (!frame) frame = requestAnimationFrame(renderRows);
        }

        viewport.addEventListener('scroll', scheduleRender, {passive: true});
        new ResizeObserver(scheduleRender).observe(viewport);
        renderRows();
    })();
</script>
