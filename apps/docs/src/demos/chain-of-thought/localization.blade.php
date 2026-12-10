<x-jds::chain-of-thought status="streaming" :status-labels="['complete' => '완료', 'active' => '진행 중', 'pending' => '대기', 'error' => '실패', 'interrupted' => '중단']">
    <x-jds::chain-of-thought.step status="complete"><x-jds::chain-of-thought.step-title>프로젝트 파일 확인</x-jds::chain-of-thought.step-title></x-jds::chain-of-thought.step>
    <x-jds::chain-of-thought.step status="active"><x-jds::chain-of-thought.step-title>로그인 화면 작성</x-jds::chain-of-thought.step-title><x-jds::chain-of-thought.step-description>이메일과 비밀번호 필드를 추가합니다.</x-jds::chain-of-thought.step-description></x-jds::chain-of-thought.step>
    <x-jds::chain-of-thought.step status="pending"><x-jds::chain-of-thought.step-title>검사 실행</x-jds::chain-of-thought.step-title></x-jds::chain-of-thought.step>
</x-jds::chain-of-thought>
