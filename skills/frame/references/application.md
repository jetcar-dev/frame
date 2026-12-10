# Laravel application recipes

Use these when the task involves forms, asynchronous operations, selection, overlays, or data tables. Read the matching component page for additional variants and API details. Examples belong inside a complete Laravel page whose Frame assets are enabled. Put the page's module script at the end of `<body>`, after the Frame entry automatically inserted into `<head>`. Do not put Frame-dependent setup in an earlier head module and assume it has already initialized.

## Native POST form and server validation

Use the app's real action URL. The `/profile` handler below is an application endpoint: it must validate and save data. Frame renders controls and validation messages; it does not implement that handler.

```blade
<form id="profile-form" method="POST" action="/profile">
    @csrf
    <x-jds::text-field
        id="profile-email"
        name="email"
        is-required
        :default-value="old('email', $email ?? '')"
        :validation-errors="$errors->get('email')"
    >
        <x-jds::label>이메일</x-jds::label>
        <x-jds::input type="email" autocomplete="email" />
        <x-jds::description>주문 알림을 받을 주소입니다.</x-jds::description>
        <x-jds::field-error />
    </x-jds::text-field>

    <x-jds::checkbox
        id="profile-notifications"
        name="notifications"
        value="1"
        :checked="(bool) old('notifications', false)"
    >이메일 알림 받기</x-jds::checkbox>

    <x-jds::button id="profile-save" type="submit" loading-text="저장 중…">저장</x-jds::button>
    <x-jds::button type="reset" variant="tertiary">초기화</x-jds::button>
    <p id="profile-status" role="status"></p>
</form>
```

The TextField ID and `name` are forwarded to its input. Its Label, Description, and FieldError are associated with that control. Passing `validation-errors` marks it invalid and lets the empty FieldError display those errors. For a normal POST, Laravel validation redirects back with the error bag and old input. Retain `@csrf`; the package does not bypass CSRF protection.

Checkbox's ID targets a native checkbox input. `checkbox.checked` and `checkbox.disabled` are booleans. An unchecked checkbox contributes no entry to `FormData`; on the server use `$request->boolean('notifications')` rather than assuming a submitted false string. Adding a hidden fallback with the same name changes the browser's `FormData.get()` result, so do not add one without handling repeated keys deliberately.

Do not add loading JavaScript to a normal POST just to make it look asynchronous. A plain form submission navigates according to the application's response.

## Asynchronous submission and loading recovery

If the application explicitly needs asynchronous submission, attach this module to the form above. The endpoint must return an appropriate JSON/status response when sent `Accept: application/json`.

```html
<script type="module">
    const form = document.getElementById('profile-form');
    const button = document.getElementById('profile-save');
    const status = document.getElementById('profile-status');
    const email = document.getElementById('profile-email');

    email.addEventListener('input', () => email.setCustomValidity(''));
    form.addEventListener('reset', () => email.setCustomValidity(''));

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (button.isPending) return;

        const data = new FormData(form);
        button.isPending = true;
        status.textContent = '';

        try {
            const response = await fetch(form.action, {
                method: form.method,
                body: data,
                headers: {Accept: 'application/json'},
            });
            if (response.status === 422) {
                const {errors} = await response.json();
                if (errors?.email?.[0]) {
                    email.setCustomValidity(errors.email[0]);
                    email.reportValidity();
                }
                status.textContent = '입력값을 확인해 주세요.';
                return;
            }
            if (!response.ok) throw new Error('저장하지 못했습니다. 다시 시도해 주세요.');
            status.textContent = '저장했습니다.';
        } catch (error) {
            status.textContent = error.message;
        } finally {
            button.isPending = false;
        }
    });
</script>
```

Read values before setting pending. Pending temporarily changes a submit button's type to prevent repeated submissions; setting it in the button's click handler can suppress the initial submit event. The public property updates spinner, label, and ARIA state; do not add a spinner or maintain `aria-busy` yourself.

The status element reports request results. For this TextField, an initially empty FieldError uses the input's native `validationMessage`. The code maps the JSON email error through `setCustomValidity()` and `reportValidity()`, which lets Frame update the message, invalid state, and description association. Clear custom validity on edit and reset so the next submission is not blocked by the old error. Do not assign the error element's text directly while it is in this native-message mode: the controller will replace that text.

JSON validation responses do not update server-rendered `validation-errors` props automatically. Map other fields using their documented API and the app's error-handling pattern; do not generalize this text input recipe to every component. Use the native POST recipe when asynchronous behavior is unnecessary.

## Select's value, events, and submitted names

```blade
<form id="channel-form">
    <x-jds::select
        id="notification-channels"
        name="channels"
        selection-mode="multiple"
        :default-value="['email']"
    >
        <x-jds::label>알림 수단</x-jds::label>
        <x-jds::select.trigger>
            <x-jds::select.value />
            <x-jds::select.indicator />
        </x-jds::select.trigger>
        <x-jds::select.popover>
            <x-jds::list-box>
                <x-jds::list-box.item value="email" text-value="이메일">
                    이메일
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
                <x-jds::list-box.item value="sms" text-value="문자">
                    문자
                    <x-jds::list-box.item-indicator />
                </x-jds::list-box.item>
            </x-jds::list-box>
        </x-jds::select.popover>
    </x-jds::select>
    <x-jds::button type="reset" variant="tertiary">초기화</x-jds::button>
</form>
```

```html
<script type="module">
    const form = document.getElementById('channel-form');
    const select = document.getElementById('notification-channels');

    select.addEventListener('change', () => {
        console.log(select.value);
        console.log(new FormData(form).getAll('channels[]'));
    });

    // When an application action needs to update the selection:
    // select.value = ['sms'];
    // select.disabled = true;
</script>
```

Select's ID refers to its public controller root. Use its documented `value`, `selectedOptions`, `disabled`, `required`, and `isOpen` rather than locating its private hidden select. Single selection uses a string or `null`; multiple selection uses an array of strings.

For multiple selection, Frame adds `[]` to a nonempty name that lacks it. With `name="channels"`, use `FormData.getAll('channels[]')`; Laravel receives `channels` as an array. If no items are selected, there is no selected option to submit.

Setting a different value programmatically fires `change` as well as updating the UI and submitted values. Do not repeatedly change selection inside that handler. Reset restores the default after the native reset event and does not emit `change`; if the app must read the reset value, read it in a microtask after reset.

## DataGrid view state and table dividers

Use [Data Grid](https://frame.jetcar.co.kr/llms/components/data-grid.md) for column definitions and row data; use [Table](https://frame.jetcar.co.kr/llms/components/table.md) for composed table markup. Both expose their JavaScript API on the actual table with the supplied ID. The following assumes `$columns` defines `name`, `email`, and `role`, and `$rows` contains the corresponding data.

```blade
<x-jds::input id="user-search" aria-label="사용자 검색" type="search" />
<x-jds::data-grid id="users" aria-label="사용자" :columns="$columns" :rows="$rows" show-column-dividers />
<p id="user-count" role="status"></p>
```

```javascript
const grid = document.getElementById('users');
const search = document.getElementById('user-search');
const count = document.getElementById('user-count');

grid.addEventListener('viewchange', () => {
    count.textContent = `${grid.filteredRowCount}명 · ${grid.page}/${grid.totalPages}`;
});
search.addEventListener('input', () => { grid.search = search.value; });
grid.pageSize = 10;

// Independent examples for application actions:
// grid.filters = {role: ['Admin', 'Owner']};
// grid.page = 2;
// grid.visibleColumns = ['name', 'email'];
// grid.showColumnDividers = false;
```

Search, filters, and pagination are opt-in for flat, server-rendered rows. They do not fetch data or implement server pagination, and their setters reject tree grids. For virtualized or async data, follow the relevant component example instead. Search is case-insensitive; filter keys are column IDs, values match exactly ignoring case, arrays mean OR, and columns mean AND. Clear search with `''`, filters with `{}`, and pagination with `pageSize = 0`. Search/filter/page-size changes reset to page 1; page numbers clamp to the available range.

`visibleColumns = null` restores all columns; the Blade column definition determines their order. `columnschange` reports changes. `rowCount`, `filteredRowCount`, `visibleRowCount`, and `totalPages` are read-only. Native `table.rows` remains an HTMLCollection, not an array-data setter.

Table and DataGrid both accept boolean `show-column-dividers` (default false) and DOM `showColumnDividers`; packaged CSS draws header/body dividers. Use `selectedKeys`, `sortDescriptor`, and `expandedKeys` for documented selection, sorting, and expansion state. Assigning those properties updates silently; user interaction emits `selectionchange`, `sortchange`, or `expandedchange`. DataGrid `reorder` only fires after an actual order change and provides `{rowKey, index, rowKeys}`. Subscribe to either that event or the compatibility alias `jds:data-grid-reorder`, not both. Persist changes through the application's own endpoint; DOM movement alone does not save data.

## Modal composition and open state

```blade
<x-jds::modal id="profile-modal">
    <x-jds::button variant="secondary">프로필 보기</x-jds::button>
    <x-jds::modal.backdrop>
        <x-jds::modal.container>
            <x-jds::modal.dialog>
                <x-jds::modal.close-trigger />
                <x-jds::modal.header>
                    <x-jds::modal.heading>프로필</x-jds::modal.heading>
                </x-jds::modal.header>
                <x-jds::modal.body>프로필 내용을 확인하세요.</x-jds::modal.body>
                <x-jds::modal.footer>
                    <x-jds::button slot="close" variant="tertiary">닫기</x-jds::button>
                </x-jds::modal.footer>
            </x-jds::modal.dialog>
        </x-jds::modal.container>
    </x-jds::modal.backdrop>
</x-jds::modal>
```

The nested button opens the default uncontrolled Modal; close triggers and allowed dismissal gestures close it. For an application-driven action after initialization:

```javascript
const modal = document.getElementById('profile-modal');
modal.isOpen = true;
// After a successful operation:
modal.isOpen = false;
```

Do not add `:is-open="false"` merely to express the default closed state. Passing `is-open` opts into controlled behavior: user gestures emit an `openchange` request, and the application must accept or reject it by setting `isOpen`.

```javascript
// Only when the Blade root explicitly uses controlled is-open:
modal.addEventListener('openchange', (event) => {
    modal.isOpen = event.detail;
});
```

Do not manipulate `hidden`, the inner dialog, or transition data attributes to open/close the overlay. Keep its heading and use the public root API so animation, scroll lock, Escape, and focus restoration remain coordinated. `slot="close"` only dismisses the overlay; it does not save or delete data. Run the real action first and close on success when the user must see failures inside the dialog.
