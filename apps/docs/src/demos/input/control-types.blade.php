<div class="native-input-types">
    <div class="native-input-row">
        <x-jds::label for="color-type">강조 색상</x-jds::label>
        <x-jds::input id="color-type" type="color" value="#0485f7" />
    </div>
    <div class="native-input-row">
        <x-jds::label for="range-type">볼륨</x-jds::label>
        <x-jds::input id="range-type" type="range" min="0" max="100" value="50" />
    </div>
    <div class="native-input-row">
        <x-jds::label for="checkbox-type">알림 받기</x-jds::label>
        <x-jds::input id="checkbox-type" type="checkbox" checked />
    </div>
    <fieldset>
        <legend>배송 방법</legend>
        <x-jds::label><x-jds::input type="radio" name="delivery" value="standard" checked /> 일반</x-jds::label>
        <x-jds::label><x-jds::input type="radio" name="delivery" value="express" /> 빠른 배송</x-jds::label>
    </fieldset>
    <div class="jds-textfield">
        <x-jds::label for="file-type">첨부 파일</x-jds::label>
        <x-jds::input id="file-type" type="file" full-width />
    </div>
</div>

<style>
    .native-input-types { display: grid; gap: .75rem; width: min(100%, 22rem); font-size: .875rem; }
    .native-input-row { display: flex; gap: .5rem; align-items: center; }
    .native-input-types fieldset { margin: 0; }
    .native-input-types .jds-input:is([type="color"], [type="checkbox"], [type="radio"], [type="range"]) { padding: 0; }
</style>
