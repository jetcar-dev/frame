# AGENTS.md

Laravel 애플리케이션에서 Frame v3 Blade 컴포넌트를 사용하는 작업 지침입니다.

## 작업 전에 확인할 문서

- 프로젝트에 설치된 `jetcar/frame` 버전을 확인합니다. 문서와 설치한 버전이 다르면 설치된 Blade 태그, 브라우저 스크립트와 CSS를 기준으로 확인합니다.
- 문서 인덱스에서 필요한 컴포넌트와 가이드의 Markdown을 찾아 예제와 API 표를 읽습니다. 여러 컴포넌트를 함께 다룰 때는 전체 문서를 확인할 수 있습니다. [문서 인덱스](https://frame.jetcar.co.kr/llms.txt), [예시로 볼 Button 문서](https://frame.jetcar.co.kr/llms/components/button.md), [전체 문서](https://frame.jetcar.co.kr/llms-full.txt)
- 색상, 타이포그래피, 간격, 반경, 상태와 모션을 결정할 때는 프로젝트의 [DESIGN.md](./DESIGN.md)를 확인합니다. Frame 기본값은 [Frame DESIGN.md](https://frame.jetcar.co.kr/DESIGN.md)에서 확인합니다.
- 패키지 설치와 자동 자산 연결을 확인합니다. 반복해서 수행하는 Blade 작업에는 `frame` 스킬을 사용할 수 있습니다. [설치 가이드](https://frame.jetcar.co.kr/docs/getting-started/installation), [Frame 스킬](https://frame.jetcar.co.kr/docs/getting-started/agent-skills)
- 에이전트가 앱 전역 스타일을 조정하거나 이름 있는 테마를 만들 때는 Frame의 CSS 레이어와 테마 작업 순서를 확인합니다. [Theming with Agents](https://frame.jetcar.co.kr/docs/getting-started/theming-for-agents)

## 탐색, 컬렉션과 데이터 화면

- 문서 내 링크와 현재 섹션은 [Floating TOC](https://frame.jetcar.co.kr/llms/components/floating-toc.md), 링크 목적지의 보조 정보는 [Hover Card](https://frame.jetcar.co.kr/llms/components/hover-card.md)를 참고합니다. 마우스 호버에만 핵심 작업을 숨기지 않습니다.
- 계층형 파일은 [File Tree](https://frame.jetcar.co.kr/llms/components/file-tree.md), 넘겨 보는 콘텐츠는 [Carousel](https://frame.jetcar.co.kr/llms/components/carousel.md)을 사용하고, 키보드와 터치 동작도 검사합니다.
- [Data Grid](https://frame.jetcar.co.kr/llms/components/data-grid.md)의 실제 표 ID에서 `search`, `filters`, `page`, `pageSize`, `visibleColumns`를 사용합니다. 검색·필터·페이징은 서버에서 렌더링한 평면 행에 적용하며, 계층·가상 스크롤·서버 조회에는 해당 예제의 방식을 사용합니다. `table.rows`는 네이티브 행 컬렉션입니다.
- [Table](https://frame.jetcar.co.kr/llms/components/table.md)과 Data Grid의 세로 구분선은 `show-column-dividers` 또는 boolean 속성 `showColumnDividers`로 켭니다. 별도 셀 CSS를 작성할 필요가 없습니다.
- 카드·행의 이동을 영구 저장할 때는 [Kanban](https://frame.jetcar.co.kr/llms/components/kanban.md)·[Data Grid](https://frame.jetcar.co.kr/llms/components/data-grid.md)의 DOM 이벤트를 서버 저장 로직에 연결합니다.
- [Map](https://frame.jetcar.co.kr/llms/components/map.md) 좌표는 `[경도, 위도]` 순서입니다. 애플리케이션에서 마커를 열 때는 마커에 `id`를 주고 지도 요소의 `openMarker(id)`를 호출합니다. 지도 리소스는 기본적으로 외부에서 로드하며 외부 연결이 제한되면 자체 호스팅 옵션을 확인합니다.

## 화면 구성

- 차트에는 계열과 데이터를 Blade로 전달합니다. [Area Chart](https://frame.jetcar.co.kr/llms/components/area-chart.md), [Bar Chart](https://frame.jetcar.co.kr/llms/components/bar-chart.md), [Composed Chart](https://frame.jetcar.co.kr/llms/components/composed-chart.md), [Line Chart](https://frame.jetcar.co.kr/llms/components/line-chart.md), [Pie Chart](https://frame.jetcar.co.kr/llms/components/pie-chart.md), [Radar Chart](https://frame.jetcar.co.kr/llms/components/radar-chart.md), [Radial Chart](https://frame.jetcar.co.kr/llms/components/radial-chart.md)를 참고합니다. [Chart Tooltip](https://frame.jetcar.co.kr/llms/components/chart-tooltip.md)은 포인터·키보드 조작에 자동 반응합니다. 코드에서 선택할 때는 차트 요소의 `select(index)`, `clear()`, `activeIndex`와 `jds:chart:change` 이벤트를 사용합니다.
- 숫자 서식에는 [Number Value](https://frame.jetcar.co.kr/llms/components/number-value.md), 증감 표식에는 [Trend Chip](https://frame.jetcar.co.kr/llms/components/trend-chip.md), 지표 카드와 지표 묶음에는 [KPI](https://frame.jetcar.co.kr/llms/components/kpi.md)·[KPI Group](https://frame.jetcar.co.kr/llms/components/kpi-group.md)을 사용합니다.

- `<x-jds::button>`, `<x-jds::card.header>`처럼 레퍼런스에 공개된 Blade 태그, 속성, 하위 요소와 슬롯을 사용합니다. 기본 변형과 크기를 먼저 적용하고 작업에 필요한 항목을 추가합니다.
- Frame Blade 뷰가 렌더링된 Laravel `web` 그룹의 HTML 응답에서 실제 `</head>` 앞에 CSS와 JavaScript를 자동으로 연결합니다. JSON, `</head>`가 없는 HTML 조각, `jds-` 클래스만 직접 사용한 페이지는 자동 연결 대상에서 제외됩니다. 해당 페이지의 자동 연결을 끄려면 Blade 뷰에서 `@frameAssets(false)`를 지정합니다.
- 한 작업 영역의 주 동작에는 `primary`, 대안에는 `secondary`, 닫기나 건너뛰기에는 `tertiary`, 파괴적 동작에는 `danger`를 사용합니다. 이동에는 `a[href]`를 사용합니다. Frame Button은 기본 `type="button"`을 사용하므로 폼 제출 버튼에는 `type="submit"`을 지정합니다.
- 라이트·다크 모드는 루트의 `data-jds-theme`로 적용하고 `--jds-background`와 `--jds-foreground`처럼 배경과 전경 토큰을 짝지어 사용합니다. 컴포넌트 스타일은 공개 `jds-` BEM 클래스로 확장할 수 있습니다.
- POST 폼에 `@csrf`를 넣고, 필드에는 제출용 `name`과 접근 가능한 레이블을 지정합니다. PHP에서 계산한 불리언과 배열은 `:is-disabled="$isLocked"`나 `:validation-errors="$errors->get('email')"`처럼 바인딩합니다. 레이블의 `for`와 입력의 실제 `id`, 도움말과 오류의 ID 참조를 유지합니다. 래퍼를 추가할 때는 해당 컴포넌트가 정의한 속성 전달 위치를 따릅니다.

## 브라우저 동작

- Frame 모듈이 초기화된 뒤 공개 API가 있는 요소를 실제 ID로 찾습니다. 예를 들어 Select 루트의 `value`, `disabled`, `change`, Modal 루트의 `isOpen`, Button의 `isPending`을 사용합니다. CSS 클래스와 상태 선택자는 모양을 조정할 때 사용합니다. 값이 변경되면 제출 데이터, ARIA와 화면 상태를 함께 확인합니다.
- 비동기 폼은 `submit`에서 제출을 가로채고 `FormData`를 만든 뒤 제출 버튼의 `isPending`을 켭니다. 성공과 실패 모두에서 상태를 복원합니다. 복수 Select는 브라우저 제출에 `name[]`를 사용하므로 `FormData.getAll('name[]')`으로 읽습니다. [Button](https://frame.jetcar.co.kr/llms/components/button.md), [Select](https://frame.jetcar.co.kr/llms/components/select.md)
- 상호작용 요소의 접근 가능한 이름, 키보드 활성화, 포커스 표시를 확인합니다. 오버레이의 닫기와 포커스 복귀, 폼의 제출값과 리셋, 관련 상태와 모션 감소는 변경이 영향을 주는 경우 실제 브라우저에서 확인합니다.
