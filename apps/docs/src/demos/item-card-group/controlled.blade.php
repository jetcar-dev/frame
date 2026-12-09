<div style="box-sizing: border-box; width: min(100%, 31.25rem); padding: 1.5rem;">
    <x-jds::item-card-group title="계정 설정" style="overflow: hidden;">
        <x-jds::item-card id="settings-profile" as="button" feedback="ripple" title="프로필" description="내 정보를 수정합니다" icon-name="person">
            <x-slot:action><x-jds::item-card.glyph name="chevron-right" /></x-slot:action>
        </x-jds::item-card>
        <x-jds::separator />
        <x-jds::item-card title="알림" description="새 소식을 받습니다" icon-name="bell">
            <x-slot:action>
                <x-jds::switch id="settings-notifications" name="notifications" value="1" aria-label="알림" />
            </x-slot:action>
        </x-jds::item-card>
    </x-jds::item-card-group>
    <p id="settings-status" role="status" style="margin: 1rem 0;">항목을 누르거나 알림을 켜 보세요.</p>
    <x-jds::button id="settings-reset" variant="secondary" size="sm">초기화</x-jds::button>
</div>

<script>
    const profile = document.getElementById('settings-profile');
    const notifications = document.getElementById('settings-notifications');
    const status = document.getElementById('settings-status');
    const reset = document.getElementById('settings-reset');

    profile.onclick = () => {
        status.textContent = '프로필을 선택했습니다.';
    };

    notifications.onchange = () => {
        status.textContent = notifications.checked ? '알림이 켜졌습니다.' : '알림이 꺼졌습니다.';
    };

    reset.onclick = () => {
        notifications.checked = false;
        status.textContent = '설정을 초기화했습니다.';
    };
</script>
