<div class="text-input-types">
    <div class="jds-textfield">
        <x-jds::label for="text-type">텍스트</x-jds::label>
        <x-jds::input id="text-type" type="text" placeholder="이름" full-width />
    </div>
    <div class="jds-textfield">
        <x-jds::label for="search-type">검색</x-jds::label>
        <x-jds::input id="search-type" type="search" placeholder="검색어" full-width />
    </div>
    <div class="jds-textfield">
        <x-jds::label for="tel-type">전화번호</x-jds::label>
        <x-jds::input id="tel-type" type="tel" placeholder="010-1234-5678" full-width />
    </div>
    <div class="jds-textfield">
        <x-jds::label for="url-type">웹 주소</x-jds::label>
        <x-jds::input id="url-type" type="url" placeholder="https://example.com" full-width />
    </div>
</div>

<style>
    .text-input-types {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 10rem), 1fr));
        gap: .75rem;
        width: min(100%, 23rem);
    }

</style>
