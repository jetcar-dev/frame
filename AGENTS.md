# AGENTS.md

Frame v3 저장소의 기여 지침입니다. Laravel 앱에서 Frame을 사용하는 프로젝트에는 [공개 AGENTS.md](apps/docs/content/agents.md)를 적용합니다.

## 저장소 개요

Frame v3는 Laravel Blade 컴포넌트 라이브러리입니다. 워크스페이스에 한국어 문서 앱과 Blade·스타일 패키지가 있습니다.

### 기술 스택

| 영역 | 기술 |
| --- | --- |
| 워크스페이스 | Node.js 22 이상, pnpm, Turborepo |
| 문서 앱 | Next.js, Fumadocs, MDX, TypeScript, Tailwind CSS v4 |
| Blade 예제 렌더러 | PHP 8.3 이상, Composer, Laravel |
| Frame 컴포넌트 | Laravel Blade, 일반 CSS, 필요한 브라우저 JavaScript |

pnpm 버전은 루트 `package.json`의 `packageManager`를, 의존성 버전은 각 `package.json`과 `pnpm-lock.yaml`을 확인합니다.

### 모노레포 구조

```text
apps/docs/
  content/docs/        한국어 MDX와 사이드바 순서(meta.json)
  content/agents.md    Frame 사용 프로젝트에 제공하는 AGENTS.md
  src/app/            Next.js 라우트, 문서 검색 및 내보내기
  src/components/     문서에 사용하는 UI를 둘 위치
  src/demos/          렌더링과 복사에 사용하는 Blade 예제
  src/lib/            문서 소스와 Markdown 출력
  blade/              Laravel Blade 예제 렌더러
  source.config.ts    Fumadocs MDX 컬렉션 설정
  turbo.json          문서 앱에만 적용되는 Turbo 설정
packages/blade/      Blade 컴포넌트와 브라우저 동작
packages/styles/     컴포넌트 CSS와 기본 테마
skills/frame/        Blade 작업 지침과 개발용 도구
composer.json        Laravel 앱에 제공하는 jetcar/frame 패키지
package.json         pnpm 버전과 루트 명령
pnpm-workspace.yaml  워크스페이스 범위와 설치 설정
pnpm-lock.yaml       워크스페이스 의존성 락파일
turbo.json           공통 작업 설정
```

## 개발 명령

저장소 루트에서 실행합니다.

| 작업 | 명령 |
| --- | --- |
| 락파일 기준으로 의존성 설치 | `pnpm install --frozen-lockfile` |
| Blade 예제 의존성 설치 | `composer install --working-dir=apps/docs/blade` |
| 의존성 변경 후 락파일 갱신 | `pnpm install` |
| 문서 개발 서버 | `pnpm dev` |
| 프로덕션 빌드 | `pnpm build` |
| 빌드 결과 실행 | `pnpm start` |

문서 기본 주소는 `http://localhost:3803/docs`입니다.

## 동작 검증

모든 구현과 수정은 완료를 보고하기 전에 변경 범위에 맞춰 검수합니다. 실제로 확인한 결과와 검증하지 못한 항목을 완료 보고에 적습니다.

문서와 Blade 예제를 검증합니다. 별도 테스트 러너는 등록되어 있지 않습니다.

| 변경 | 확인할 동작 |
| --- | --- |
| MDX와 탐색 | `pnpm build` 성공, 문서 URL과 사이드바 링크 일치 |
| 문서 라우트 | 개발 서버에서 대상 페이지와 존재하지 않는 페이지의 응답 |
| Blade 예제 | `php apps/docs/blade/render.php button.usage`의 HTML과 문서 미리보기 동작 |
| 자산 자동 연결 | `php apps/docs/blade/check-assets.php`의 사용 감지·페이지 제외·요청 격리·자산 응답 검증 |
| 검색과 출력 | 검색 결과의 URL, 사용 프로젝트용 `/AGENTS.md`, 디자인 기준 `/DESIGN.md`와 `/llms.txt`, `/llms-full.txt`의 관련 내용 |

### Blade 컴포넌트의 런타임 검증

| 검증 대상 | 확인할 계약 |
| --- | --- |
| Blade 렌더링 | 기본 속성, 슬롯 생략과 조합, 최종 HTML 요소, ID와 ARIA 참조, 공개 `data-slot`과 BEM 클래스, 호출자가 전달한 속성 |
| 폼과 상태 | 접근성 이름과 오류 메시지, 비활성·읽기 전용 상태, 실제 폼 제출 값과 리셋, 화면 상태와 ARIA 상태의 일치 |
| 브라우저 동작 | 키보드 이동과 활성화, 오버레이 닫기와 포커스 복귀, 포인터 캡처와 드래그, 스크롤과 레이아웃 측정, 전환 종료, 모션 감소 |

동작 테스트는 역할·접근성 이름·레이블·텍스트로 요소를 찾고, 공개 상태 속성과 포커스·선택·제출 결과를 단언합니다. `data-slot`이나 BEM 클래스는 공개 계약에 해당하는 항목만 검사합니다. 색상·크기·모션의 일치는 대상 기준과 같은 상태에서 실제 렌더링이나 계산된 스타일을 비교해 확인합니다.

포커스 트랩, 실제 치수·스크롤 측정, 포인터 캡처, 전환 종료에 의존하는 변경은 브라우저에서 확인합니다. 검증 결과에는 실행한 검사와 실제로 확인한 상태를 적습니다.

## Git 커밋 규칙

커밋은 `<type>(선택 scope): <한국어 설명>` 형식을 사용합니다. 제목은 30자 이내로 쓰고 마침표를 붙이지 않습니다. 예시는 `docs: 문서 탐색 구조 정리`입니다. 본문이 필요하면 한 줄을 비우고 무엇을 왜 바꿨는지 적습니다.

## 컴포넌트 아키텍처

아래 기준은 Frame Blade 컴포넌트 구현을 요청받은 작업에 적용합니다. 문서 틀, 컴포넌트 패키지, 미리보기 앱은 각각 요청된 범위에서 작업합니다.

Frame은 Blade, 일반 CSS와 필요한 브라우저 JavaScript로 컴포넌트를 구현합니다. 참조 구현이 지정된 작업에서는 해당 버전의 시각적 결과와 상호작용을 검수합니다. 구현 기술을 바꿀 때도 기본 스타일, 상태별 동작, 키보드 조작, 접근성 결과를 동일하게 유지합니다. 차이가 필요한 경우 작업 전에 사용자와 범위를 정합니다.

Frame Blade 컴포넌트를 설계하거나 수정·검수할 때는 [디자인 원칙](apps/docs/content/docs/getting-started/design-principles.mdx)의 구현·검수 기준에서 변경에 해당하는 행을 적용합니다. 기존 컴포넌트를 수정할 때는 그 컴포넌트의 공개 속성, 슬롯, 렌더링 결과를 먼저 확인합니다.

화면의 시각 및 상호작용 결정에는 [DESIGN.md 원본](apps/docs/content/docs/design.mdx)을 적용합니다. 색상과 파생 토큰, 간격·반경·그림자, 동작의 시각적 표현을 판단할 때 참조합니다. Blade 작업 절차와 공식 소스 조회 방법은 [Frame 스킬](skills/frame/SKILL.md)에서 확인합니다.

### 파일 구성과 새 컴포넌트

기존 구현과 작업에서 지정한 참조의 공개 API, 슬롯, 마크업, CSS, 상태를 먼저 확인합니다. Frame에서는 Blade 마크업, 스타일, 브라우저 동작을 역할별로 구분합니다. 패키지 경로와 등록 방식은 구현 시 확정한 구조를 따릅니다.

1. 대상 버전과 컴포넌트의 문서, 구현, 스타일 매핑, CSS 및 동작 테스트를 확인합니다.
2. 기본 variant와 크기, 슬롯 순서, 네이티브 HTML 및 ARIA 의미를 정리합니다. 기본 크기는 블록 클래스에 두고 크기 modifier에는 필요한 차이만 둡니다.
3. Blade 속성에서 공개 modifier 클래스로 매핑하고 선언은 컴포넌트 CSS에 둡니다. 공통 요소의 스타일을 먼저 불러오고 특화 스타일을 그 위에 적용합니다.
4. `packages/blade/src/JdsServiceProvider.php`에서 공개 Blade 태그를 등록하고 `packages/styles/index.css`에 CSS를 연결합니다. 브라우저 컨트롤러는 `packages/blade/index.js`에 연결합니다. 구현과 함께 사용 예제와 지원 컴포넌트 목록을 갱신합니다.
5. 서버 렌더링과 영향받는 브라우저 동작을 확인합니다.

### 복합 컴포넌트와 공개 API

루트와 하위 요소를 Blade로 조합할 수 있게 표현합니다. 예를 들어 Card의 Header, Title, Content, Footer는 독립적으로 배치할 수 있는 요소입니다. 공개 API는 실제로 등록된 Blade 태그, 속성, 슬롯을 기준으로 문서화합니다. 공통 Label, Description, FieldError 같은 요소가 있으면 여러 컴포넌트에서 조합해 씁니다.

호출자가 전달한 `id`, `class`, `aria-*`, `data-*`는 `$attributes`로 해당 의미를 가진 실제 HTML 요소에 전달합니다. 예를 들어 버튼 속성은 래퍼 대신 상호작용 요소에 연결합니다. 공개 하위 요소의 `data-slot` 이름과 레이블·패널의 ID 관계를 유지합니다.

브라우저 제어는 컴포넌트의 ID로 요소를 찾고 `value`, `status`, 불리언 속성처럼 문서화된 DOM 계약을 사용합니다. 사용자 조작에는 해당 요소의 네이티브 이벤트를 우선 사용하고, 컴포넌트별 추가 동작과 호환 이벤트는 레퍼런스에 적습니다. 폼 요소는 제출, 검증, 리셋과 비활성·읽기 전용 상태를 함께 확인합니다.

### 스타일링과 테마

- 테마의 의미 기반 토큰과 컴포넌트의 variant 매핑을 구분합니다. 예를 들어 `accent`는 색상 토큰이고 `primary`는 버튼 variant입니다.
- 라이트·다크 모드는 동일한 토큰 이름을 사용합니다. `data-jds-theme`와 `packages/styles/themes/default/variables.css`에서 모드별 색상을 적용합니다.
- Frame은 BEM 구조를 사용하며 공개 CSS 클래스에는 `jds-`를 붙입니다. 예를 들어 블록은 `jds-button`, 하위 요소는 `jds-accordion__trigger`, 변형은 `jds-button--primary`입니다.
- 패키지가 제공하는 Blade 컴포넌트는 `jds` 네임스페이스에 등록합니다. 문서와 앱에서는 `<x-jds::button>`처럼 호출합니다.
- 배포하는 Frame Blade 컴포넌트의 마크업과 스타일은 공개 BEM 클래스, 일반 CSS, CSS 변수로 작성합니다. 컴포넌트 동작이나 스타일을 위해 소비자에게 Tailwind 설치 또는 빌드를 요구하지 않습니다. 문서 앱에서는 Tailwind를 사용할 수 있습니다.
- Laravel 앱은 `jetcar/frame`을 Composer로 설치합니다. `web` 그룹의 HTML 응답에 Frame 컴포넌트가 렌더링되면 패키지 CSS와 브라우저 모듈을 자동으로 연결합니다. 페이지별로 `@frameAssets(false)`를 적용할 수 있습니다.
- 문서 앱에서 Tailwind 유틸리티를 조건에 따라 선택할 때는 유틸리티 이름 전체를 소스에 적습니다.

### 상호작용과 애니메이션

원본이 지원하는 네이티브 선택자와 상태 속성을 함께 적용합니다. 예를 들어 버튼 hover는 `@media (hover: hover)`에서 `:hover`와 `[data-hovered="true"]`를 사용하며, 누름은 `:active`와 `[data-pressed="true"]`를 사용합니다. 브라우저 컨트롤러에서 포커스를 관리하는 대상은 `[data-focus-visible="true"]`를 사용하고, 원본과 같이 `:focus-visible:not([data-focused])`로 네이티브 폴백을 제한합니다. 필드처럼 포커스 규칙이 다른 컴포넌트는 해당 스타일을 따릅니다.

애니메이션은 `data-entering`·`data-exiting`의 적용 시점, 재생 시간, 지연, easing, 배율, 이동 거리와 방향, 불투명도를 대상 배포본에 맞춥니다. 시스템의 모션 감소 설정과 `data-reduce-motion`도 해당 동작에 포함합니다.

## 문서와 외부 참조

- 한국어 문서는 `apps/docs/content/docs/`에 작성하고, 탐색 순서는 같은 경로의 `meta.json`에서 관리합니다.
- 문서 URL은 `/docs`를 기준으로 작성합니다. 언어 코드가 붙은 경로를 추가하지 않습니다.
- 문서 앱 내부 import는 `@/`로 `apps/docs/src/`를, `@generated/`로 Fumadocs가 생성한 `apps/docs/.source/`를 참조합니다.
- `/DESIGN.md`, `/llms.txt`, `/llms-full.txt`는 문서 원본에서 생성합니다. 내용을 변경할 때는 MDX를 수정합니다. `.source`, `.next`, `.turbo`는 생성물입니다.
- 문서 서버의 `/AGENTS.md`와 미리보기는 `apps/docs/content/agents.md`에서 읽습니다. 저장소 개발 명령과 내부 경로는 저장소 루트의 `AGENTS.md`에 둡니다.
- App Router 코드를 수정할 때는 설치된 Next.js 버전의 가이드를 확인합니다. 공개 예제에는 문서화된 설치 방식으로 호출할 수 있는 Blade 태그와 자산을 사용합니다.
- 컴포넌트를 문서화할 때는 실제로 제공하는 속성, 슬롯, 접근성 동작을 기준으로 설명합니다. 미리보기를 추가할 때는 Blade 파일 하나를 렌더링과 복사 코드에 함께 사용합니다.
- 기본 사용법과 변형·상태 예제에는 패키지의 색상과 상태 스타일을 적용합니다. 미리보기 배치에 지정한 여백과 모서리 반경이 패키지 기본값과 다르면 문서에 명시합니다. 사용자 정의를 보여주는 예제에는 해당 CSS를 복사 코드에 포함합니다.
- 설명은 Frame Blade에서 독자가 실제로 할 일을 먼저 보여주고, API 이름은 코드와 동일하게 적습니다.
- 기존 컴포넌트의 예제를 옮길 때는 해당 버전의 공식 문서에 연결된 데모 소스를 기준으로 예제 순서, 제목, 항목, 기본 선택값, 배치와 상호작용을 검수합니다. Blade API 때문에 같은 예제를 제공하기 어려우면 해당 차이를 문서에 적습니다.
- 문서의 본문은 Pretendard, 코드는 JetBrains Mono를 사용합니다. 기존 자간과 행간을 유지하고, 제목과 본문 크기, 라이트·다크 모드의 글자 대비, 모바일 표와 API 이름의 줄바꿈을 브라우저에서 확인합니다.
- Frame의 기본 동작을 설명하는 예제는 컴포넌트와 같은 값을 사용합니다. 가이드 예제와 Frame의 기본값이 다르면 Frame 기준을 설명하고, 가이드의 값은 사용자 정의 예제로 표시합니다.

외부 참조가 정해진 작업은 해당 버전의 공개 API, 실제 배포 스타일과 동작을 확인합니다. 공개 사용자 문서는 Frame의 API와 사용법을 설명합니다. 포함한 외부 코드·자산의 출처와 라이선스 고지는 소스 또는 `NOTICE`에 유지합니다.

## 현재 컴포넌트

- Area Chart — `<x-jds::area-chart>`. 사용 예제와 공개 API는 [Area Chart 레퍼런스](apps/docs/content/docs/components/area-chart.mdx)에서 확인합니다.
- Bar Chart — `<x-jds::bar-chart>`. 사용 예제와 공개 API는 [Bar Chart 레퍼런스](apps/docs/content/docs/components/bar-chart.mdx)에서 확인합니다.
- Chart Tooltip — `<x-jds::chart-tooltip>`. 사용 예제와 공개 API는 [Chart Tooltip 레퍼런스](apps/docs/content/docs/components/chart-tooltip.mdx)에서 확인합니다.
- Composed Chart — `<x-jds::composed-chart>`. 사용 예제와 공개 API는 [Composed Chart 레퍼런스](apps/docs/content/docs/components/composed-chart.mdx)에서 확인합니다.
- Line Chart — `<x-jds::line-chart>`. 사용 예제와 공개 API는 [Line Chart 레퍼런스](apps/docs/content/docs/components/line-chart.mdx)에서 확인합니다.
- Pie Chart — `<x-jds::pie-chart>`. 사용 예제와 공개 API는 [Pie Chart 레퍼런스](apps/docs/content/docs/components/pie-chart.mdx)에서 확인합니다.
- Radar Chart — `<x-jds::radar-chart>`. 사용 예제와 공개 API는 [Radar Chart 레퍼런스](apps/docs/content/docs/components/radar-chart.mdx)에서 확인합니다.
- Radial Chart — `<x-jds::radial-chart>`. 사용 예제와 공개 API는 [Radial Chart 레퍼런스](apps/docs/content/docs/components/radial-chart.mdx)에서 확인합니다.
- Trend Chip — `<x-jds::trend-chip>`. 사용 예제와 공개 API는 [Trend Chip 레퍼런스](apps/docs/content/docs/components/trend-chip.mdx)에서 확인합니다.
- Number Value — `<x-jds::number-value>`. 사용 예제와 공개 API는 [Number Value 레퍼런스](apps/docs/content/docs/components/number-value.mdx)에서 확인합니다.
- KPI — `<x-jds::kpi>`. 사용 예제와 공개 API는 [KPI 레퍼런스](apps/docs/content/docs/components/kpi.mdx)에서 확인합니다.
- KPI Group — `<x-jds::kpi-group>`. 사용 예제와 공개 API는 [KPI Group 레퍼런스](apps/docs/content/docs/components/kpi-group.mdx)에서 확인합니다.

- Floating TOC — `<x-jds::floating-toc>`. 읽고 있는 섹션 표시와 문서 내 이동은 [Floating TOC 레퍼런스](apps/docs/content/docs/components/floating-toc.mdx)에서 확인합니다.
- Hover Card — `<x-jds::hover-card>`. 호버·포커스로 열리는 링크와 프로필 미리보기는 [Hover Card 레퍼런스](apps/docs/content/docs/components/hover-card.mdx)에서 확인합니다.
- File Tree — `<x-jds::file-tree>`. 폴더 펼침과 파일 탐색은 [File Tree 레퍼런스](apps/docs/content/docs/components/file-tree.mdx)에서 확인합니다.
- Carousel — `<x-jds::carousel>`. 슬라이드 이동과 탐색은 [Carousel 레퍼런스](apps/docs/content/docs/components/carousel.mdx)에서 확인합니다.
- Kanban — `<x-jds::kanban>`. 열과 카드 구성, 카드 이동은 [Kanban 레퍼런스](apps/docs/content/docs/components/kanban.mdx)에서 확인합니다.
- Data Grid — `<x-jds::data-grid>`. 행 선택, 정렬과 열 관리는 [Data Grid 레퍼런스](apps/docs/content/docs/components/data-grid.mdx)에서 확인합니다.
- Map — `<x-jds::map>`. 지도 스타일, 위치 팝업과 경로는 [Map 레퍼런스](apps/docs/content/docs/components/map.mdx)에서 확인합니다.

- Chat Conversation — `<x-jds::chat-conversation>`. [레퍼런스](apps/docs/content/docs/components/chat-conversation.mdx)에서 확인합니다.
- Chat List View — `<x-jds::chat-list-view>`. [레퍼런스](apps/docs/content/docs/components/chat-list-view.mdx)에서 확인합니다.
- Chat Loader — `<x-jds::chat-loader>`. [레퍼런스](apps/docs/content/docs/components/chat-loader.mdx)에서 확인합니다.
- Chat Message — `<x-jds::chat-message>`. [레퍼런스](apps/docs/content/docs/components/chat-message.mdx)에서 확인합니다.
- Chat Message Actions — `<x-jds::chat-message-actions>`. [레퍼런스](apps/docs/content/docs/components/chat-message-actions.mdx)에서 확인합니다.
- Chat Source — `<x-jds::chat-source>`. [레퍼런스](apps/docs/content/docs/components/chat-source.mdx)에서 확인합니다.
- Chat Tool — `<x-jds::chat-tool>`. [레퍼런스](apps/docs/content/docs/components/chat-tool.mdx)에서 확인합니다.
- Markdown — `<x-jds::markdown>`. [레퍼런스](apps/docs/content/docs/components/markdown.mdx)에서 확인합니다.
- Model Selector — `<x-jds::model-selector>`. [레퍼런스](apps/docs/content/docs/components/model-selector.mdx)에서 확인합니다.
- Prompt Input — `<x-jds::prompt-input>`. [레퍼런스](apps/docs/content/docs/components/prompt-input.mdx)에서 확인합니다.
- Prompt Suggestion — `<x-jds::prompt-suggestion>`. [레퍼런스](apps/docs/content/docs/components/prompt-suggestion.mdx)에서 확인합니다.
- Reasoning — `<x-jds::reasoning>`. [레퍼런스](apps/docs/content/docs/components/reasoning.mdx)에서 확인합니다.
- Text Shimmer — `<x-jds::text-shimmer>`. [레퍼런스](apps/docs/content/docs/components/text-shimmer.mdx)에서 확인합니다.

- Chain Of Thought — `<x-jds::chain-of-thought>`, `<x-jds::reasoning>`. 작업 단계, 상태 표시와 자동 펼침·접힘은 [Chain Of Thought 레퍼런스](apps/docs/content/docs/components/chain-of-thought.mdx)에서 확인합니다.

- Approval Card — `<x-jds::approval-card>`. 단계별 답변, 작업 승인과 JS 이벤트는 [Approval Card 레퍼런스](apps/docs/content/docs/components/approval-card.mdx)에서 확인합니다.
- Chat Attachment — `<x-jds::chat-attachment>`. 파일 미리보기, 첨부 목록과 메시지 작성 입력은 [Chat Attachment 레퍼런스](apps/docs/content/docs/components/chat-attachment.mdx)에서 확인합니다.

- Stepper — `<x-jds::stepper>`. 가로·세로 단계 표시와 진행률·단계 이동은 [Stepper 레퍼런스](apps/docs/content/docs/components/stepper.mdx)에서 확인합니다.

- Empty State — `<x-jds::empty-state>`. 제목, 미디어와 다음 작업은 [Empty State 레퍼런스](apps/docs/content/docs/components/empty-state.mdx)에서 확인합니다.

- Drawer — `<x-jds::drawer>`. 네 방향 배치와 닫기 동작은 [Drawer 레퍼런스](apps/docs/content/docs/components/drawer.mdx)에서 확인합니다.
- AlertDialog — `<x-jds::alert-dialog>`. 확인 작업, 상태 아이콘과 닫기 동작은 [AlertDialog 레퍼런스](apps/docs/content/docs/components/alert-dialog.mdx)에서 확인합니다.
- Popover — `<x-jds::popover>`. 트리거 위치, 화살표와 포커스는 [Popover 레퍼런스](apps/docs/content/docs/components/popover.mdx)에서 확인합니다.
- Sheet — `<x-jds::sheet>`. 네 방향 배치, 드래그와 정지 지점은 [Sheet 레퍼런스](apps/docs/content/docs/components/sheet.mdx)에서 확인합니다.
- Toast — `<x-jds::toast.provider>`. 작업 알림, 스택, 자동 종료와 비동기 상태는 [Toast 레퍼런스](apps/docs/content/docs/components/toast.mdx)에서 확인합니다.
- Tooltip — `<x-jds::tooltip>`. 호버와 키보드 포커스, 화살표와 배치는 [Tooltip 레퍼런스](apps/docs/content/docs/components/tooltip.mdx)에서 확인합니다.
- Modal — `<x-jds::modal>`. 크기, 위치, 내부·외부 스크롤은 [Modal 레퍼런스](apps/docs/content/docs/components/modal.mdx)에서 확인합니다.

- Resizable — `<x-jds::resizable>`. 구분선으로 패널 크기를 조절합니다. [레퍼런스](apps/docs/content/docs/components/resizable.mdx)
- Inline Select — `<x-jds::inline-select>`. 텍스트 사이에 작은 선택 메뉴를 표시합니다. [레퍼런스](apps/docs/content/docs/components/inline-select.mdx)
- Checkbox Button Group — `<x-jds::checkbox-button-group>`. 카드나 버튼에서 여러 옵션을 선택합니다. [레퍼런스](apps/docs/content/docs/components/checkbox-button-group.mdx)
- Radio Button Group — `<x-jds::radio-button-group>`. 카드나 버튼에서 한 가지 옵션을 선택합니다. [레퍼런스](apps/docs/content/docs/components/radio-button-group.mdx)
- Number Stepper — `<x-jds::number-stepper>`. 증감 버튼으로 수량을 조절합니다. [레퍼런스](apps/docs/content/docs/components/number-stepper.mdx)
- Cell Slider — `<x-jds::cell-slider>`. 설정 행에서 범위 값을 고릅니다. [레퍼런스](apps/docs/content/docs/components/cell-slider.mdx)
- Rating — `<x-jds::rating>`. 별점과 소수 평점을 표시하거나 입력받습니다. [레퍼런스](apps/docs/content/docs/components/rating.mdx)
- Pressable Feedback — `<x-jds::pressable-feedback>`. 누름, 리플, 길게 누르기와 진행 효과를 제공합니다. [레퍼런스](apps/docs/content/docs/components/pressable-feedback.mdx)

- Accordion — `<x-jds::accordion>`. 항목의 단일·복수 펼침과 패널 구성은 [Accordion 레퍼런스](apps/docs/content/docs/components/accordion.mdx)에서 확인합니다.
- Breadcrumbs — `<x-jds::breadcrumbs>`. 탐색 경로, 현재 페이지와 구분선은 [Breadcrumbs 레퍼런스](apps/docs/content/docs/components/breadcrumbs.mdx)에서 확인합니다.
- Disclosure — `<x-jds::disclosure>`. 단일 패널의 펼침 및 버튼 조합은 [Disclosure 레퍼런스](apps/docs/content/docs/components/disclosure.mdx)에서 확인합니다.
- DisclosureGroup — `<x-jds::disclosure-group>`. 단일·복수 펼침과 상태 제어는 [DisclosureGroup 레퍼런스](apps/docs/content/docs/components/disclosure-group.mdx)에서 확인합니다.
- Pagination — `<x-jds::pagination>`. 페이지 번호, 이전·다음과 결과 요약은 [Pagination 레퍼런스](apps/docs/content/docs/components/pagination.mdx)에서 확인합니다.
- Tabs — `<x-jds::tabs>`. 방향과 키보드 선택, 스크롤 동작은 [Tabs 레퍼런스](apps/docs/content/docs/components/tabs.mdx)에서 확인합니다.

- Alert — `<x-jds::alert>`. 상태 아이콘과 콘텐츠 구성은 [Alert 레퍼런스](apps/docs/content/docs/components/alert.mdx)에서 확인합니다.
- Autocomplete — `<x-jds::autocomplete>`. 검색과 단일·복수 선택은 [Autocomplete 레퍼런스](apps/docs/content/docs/components/autocomplete.mdx)에서 확인합니다.
- Avatar — `<x-jds::avatar>`. 이미지와 대체 콘텐츠 구성은 [Avatar 레퍼런스](apps/docs/content/docs/components/avatar.mdx)에서 확인합니다.
- AvatarGroup — `<x-jds::avatar-group>`. 아바타의 겹침과 Grid 배치, 초과 개수는 [AvatarGroup 레퍼런스](apps/docs/content/docs/components/avatar-group.mdx)에서 확인합니다.
- Badge — `<x-jds::badge>`. 앵커, 배치와 상태 표시는 [Badge 레퍼런스](apps/docs/content/docs/components/badge.mdx)에서 확인합니다.
- Button — `<x-jds::button>`. 지원 속성과 예제는 [Button 레퍼런스](apps/docs/content/docs/components/button.mdx)에서 확인합니다.
- ButtonGroup — `<x-jds::button-group>`. 방향, 구분선과 버튼 속성 상속은 [ButtonGroup 레퍼런스](apps/docs/content/docs/components/button-group.mdx)에서 확인합니다.
- Card — `<x-jds::card>`. 지원 속성과 예제는 [Card 레퍼런스](apps/docs/content/docs/components/card.mdx)에서 확인합니다.
- Checkbox — `<x-jds::checkbox>`. 지원 속성과 예제는 [Checkbox 레퍼런스](apps/docs/content/docs/components/checkbox.mdx)에서 확인합니다.
- CheckboxGroup — `<x-jds::checkbox-group>`. 복수 선택과 폼 검증은 [CheckboxGroup 레퍼런스](apps/docs/content/docs/components/checkbox-group.mdx)에서 확인합니다.
- Chip — `<x-jds::chip>`. 상태, 분류와 아이콘 조합은 [Chip 레퍼런스](apps/docs/content/docs/components/chip.mdx)에서 확인합니다.
- CloseButton — `<x-jds::close-button>`. 지원 속성과 예제는 [CloseButton 레퍼런스](apps/docs/content/docs/components/close-button.mdx)에서 확인합니다.
- ComboBox — `<x-jds::combo-box>`. 입력, 검색과 폼 제출은 [ComboBox 레퍼런스](apps/docs/content/docs/components/combo-box.mdx)에서 확인합니다.
- Description — `<x-jds::description>`. 지원 속성과 예제는 [Description 레퍼런스](apps/docs/content/docs/components/description.mdx)에서 확인합니다.
- Dropdown — `<x-jds::dropdown>`. 동작 메뉴, 단일·복수 선택과 하위 메뉴는 [Dropdown 레퍼런스](apps/docs/content/docs/components/dropdown.mdx)에서 확인합니다.
- Context Menu — `<x-jds::context-menu>`. 우클릭, 길게 누르기와 하위 메뉴는 [Context Menu 레퍼런스](apps/docs/content/docs/components/context-menu.mdx)에서 확인합니다.
- FieldError — `<x-jds::field-error>`. 지원 속성과 예제는 [FieldError 레퍼런스](apps/docs/content/docs/components/field-error.mdx)에서 확인합니다.
- ErrorMessage — `<x-jds::error-message>`. 선택 상태와 연동한 오류 문구는 [ErrorMessage 레퍼런스](apps/docs/content/docs/components/error-message.mdx)에서 확인합니다.
- Separator — `<x-jds::separator>`. 지원 속성과 예제는 [Separator 레퍼런스](apps/docs/content/docs/components/separator.mdx)에서 확인합니다.
- Skeleton — `<x-jds::skeleton>`. 자리 표시자의 형태와 애니메이션은 [Skeleton 레퍼런스](apps/docs/content/docs/components/skeleton.mdx)에서 확인합니다.
- Slider — `<x-jds::slider>`. 단일·범위 선택과 눈금 구성은 [Slider 레퍼런스](apps/docs/content/docs/components/slider.mdx)에서 확인합니다.
- Spinner — `<x-jds::spinner>`. 크기, 색상, 상태 이름은 [Spinner 레퍼런스](apps/docs/content/docs/components/spinner.mdx)에서 확인합니다.
- Loader — `<x-jds::loader>`. 로딩·AI 작업을 위한 인디케이터와 상태 라벨은 [Loader 레퍼런스](apps/docs/content/docs/components/loader.mdx)에서 확인합니다.
- Code Block — `<x-jds::code-block>`. 코드 표시, 선택적 구문 강조와 복사는 [Code Block 레퍼런스](apps/docs/content/docs/components/code-block.mdx)에서 확인합니다.
- Surface — `<x-jds::surface>`. 지원 속성과 기본 스타일은 [Surface 레퍼런스](apps/docs/content/docs/components/surface.mdx)에서 확인합니다.
- Switch — `<x-jds::switch>`. 상태, 슬롯과 폼 동작은 [Switch 레퍼런스](apps/docs/content/docs/components/switch.mdx)에서 확인합니다.
- Input — `<x-jds::input>`. 지원 속성과 예제는 [Input 레퍼런스](apps/docs/content/docs/components/input.mdx)에서 확인합니다.
- InputGroup — `<x-jds::input-group>`. 조합과 입력 상태는 [InputGroup 레퍼런스](apps/docs/content/docs/components/input-group.mdx)에서 확인합니다.
- InputOTP — `<x-jds::input-otp>`. 인증 코드 입력, 붙여넣기와 폼 제출은 [InputOTP 레퍼런스](apps/docs/content/docs/components/input-otp.mdx)에서 확인합니다.
- Kbd — `<x-jds::kbd>`. 키 기호와 단축키 조합은 [Kbd 레퍼런스](apps/docs/content/docs/components/kbd.mdx)에서 확인합니다.
- Label — `<x-jds::label>`. 지원 속성과 예제는 [Label 레퍼런스](apps/docs/content/docs/components/label.mdx)에서 확인합니다.
- Link — `<x-jds::link>`. 링크 이동과 아이콘 구성은 [Link 레퍼런스](apps/docs/content/docs/components/link.mdx)에서 확인합니다.
- ListBox — `<x-jds::list-box>`. 단일·복수 선택, 옵션 그룹과 목록 동작은 [ListBox 레퍼런스](apps/docs/content/docs/components/list-box.mdx)에서 확인합니다.
- List View — `<x-jds::list-view>`. 행 선택, 개별 동작과 일괄 작업은 [List View 레퍼런스](apps/docs/content/docs/components/list-view.mdx)에서 확인합니다.
- TagGroup — `<x-jds::tag-group>`. 태그 선택과 제거는 [TagGroup 레퍼런스](apps/docs/content/docs/components/tag-group.mdx)에서 확인합니다.
- Table — `<x-jds::table>`. 데이터 정렬, 선택, 열 너비 조절은 [Table 레퍼런스](apps/docs/content/docs/components/table.mdx)에서 확인합니다.
- Timeline — `<x-jds::timeline>`. 시간순 사건, 상태 표식과 중앙축 배치는 [Timeline 레퍼런스](apps/docs/content/docs/components/timeline.mdx)에서 확인합니다.
- Widget — `<x-jds::widget>`. 차트·표·지표를 담는 표면, 헤더와 범례는 [Widget 레퍼런스](apps/docs/content/docs/components/widget.mdx)에서 확인합니다.
- Item Card — `<x-jds::item-card>`. 설정 행, 보조 동작과 클릭 피드백은 [Item Card 레퍼런스](apps/docs/content/docs/components/item-card.mdx)에서 확인합니다.
- Item Card Group — `<x-jds::item-card-group>`. 목록·그리드 배치와 섹션 구성은 [Item Card Group 레퍼런스](apps/docs/content/docs/components/item-card-group.mdx)에서 확인합니다.
- Meter — `<x-jds::meter>`. 값 범위와 표시 형식은 [Meter 레퍼런스](apps/docs/content/docs/components/meter.mdx)에서 확인합니다.
- NumberField — `<x-jds::number-field>`. 증감 버튼, 숫자 서식과 폼 제출은 [NumberField 레퍼런스](apps/docs/content/docs/components/number-field.mdx)에서 확인합니다.
- ProgressBar — `<x-jds::progress-bar>`. 값 범위와 진행률을 알 수 없는 상태는 [ProgressBar 레퍼런스](apps/docs/content/docs/components/progress-bar.mdx)에서 확인합니다.
- ProgressCircle — `<x-jds::progress-circle>`. 원형 진행률, 회전 동작, SVG 구성은 [ProgressCircle 레퍼런스](apps/docs/content/docs/components/progress-circle.mdx)에서 확인합니다.
- RadioGroup — `<x-jds::radio-group>`. Radio의 구성과 선택 동작은 [RadioGroup 레퍼런스](apps/docs/content/docs/components/radio-group.mdx)에서 확인합니다.
- Select — `<x-jds::select>`. 단일·복수 선택, 옵션 목록과 폼 제출은 [Select 레퍼런스](apps/docs/content/docs/components/select.mdx)에서 확인합니다.
- Cell Select — `<x-jds::cell-select>`. 설정 행의 라벨, 선택값과 옵션 목록은 [Cell Select 레퍼런스](apps/docs/content/docs/components/cell-select.mdx)에서 확인합니다.
- Cell Switch — `<x-jds::cell-switch>`. 행 전체를 눌러 바꾸는 스위치 설정은 [Cell Switch 레퍼런스](apps/docs/content/docs/components/cell-switch.mdx)에서 확인합니다.
- Drop Zone — `<x-jds::drop-zone>`. 파일 선택·드래그·유효성 검사와 업로드 상태는 [Drop Zone 레퍼런스](apps/docs/content/docs/components/drop-zone.mdx)에서 확인합니다.
- SearchField — `<x-jds::search-field>`. 검색, 지우기와 입력 검증은 [SearchField 레퍼런스](apps/docs/content/docs/components/search-field.mdx)에서 확인합니다.
- ScrollShadow — `<x-jds::scroll-shadow>`. 스크롤 방향과 가려진 콘텐츠 표시는 [ScrollShadow 레퍼런스](apps/docs/content/docs/components/scroll-shadow.mdx)에서 확인합니다.
- TextArea — `<x-jds::textarea>`. 지원 속성과 예제는 [TextArea 레퍼런스](apps/docs/content/docs/components/text-area.mdx)에서 확인합니다.
- TextField — `<x-jds::text-field>`. 지원 속성과 조합 예제는 [TextField 레퍼런스](apps/docs/content/docs/components/text-field.mdx)에서 확인합니다.
- Calendar — `<x-jds::calendar>`. 날짜 선택, 월·주·일 보기와 연도 선택은 [Calendar 레퍼런스](apps/docs/content/docs/components/calendar.mdx)에서 확인합니다.
- DateField — `<x-jds::date-field>`. 날짜 구간 입력, 지역별 날짜 형식과 폼 제출은 [DateField 레퍼런스](apps/docs/content/docs/components/date-field.mdx)에서 확인합니다.
- DatePicker — `<x-jds::date-picker>`. 날짜 입력과 달력 선택을 조합하는 방법은 [DatePicker 레퍼런스](apps/docs/content/docs/components/date-picker.mdx)에서 확인합니다.
- DateRangePicker — `<x-jds::date-range-picker>`. 시작·종료 날짜 입력, 달력 선택과 폼 제출은 [DateRangePicker 레퍼런스](apps/docs/content/docs/components/date-range-picker.mdx)에서 확인합니다.
- RangeCalendar — `<x-jds::range-calendar>`. 범위 선택, 예약 불가 날짜와 폼 제출은 [RangeCalendar 레퍼런스](apps/docs/content/docs/components/range-calendar.mdx)에서 확인합니다.
- TimeField — `<x-jds::time-field>`. 시간 구간 입력, 표시 형식, 폼 제출은 [TimeField 레퍼런스](apps/docs/content/docs/components/time-field.mdx)에서 확인합니다.
- ToggleButton — `<x-jds::toggle-button>`. 선택 상태와 제어 방식은 [ToggleButton 레퍼런스](apps/docs/content/docs/components/toggle-button.mdx)에서 확인합니다.
- ToggleButtonGroup — `<x-jds::toggle-button-group>`. 단일·복수 선택과 방향키 이동은 [ToggleButtonGroup 레퍼런스](apps/docs/content/docs/components/toggle-button-group.mdx)에서 확인합니다.
- Segment — `<x-jds::segment>`. 단일 옵션 선택과 이동하는 선택 표시는 [Segment 레퍼런스](apps/docs/content/docs/components/segment.mdx)에서 확인합니다.
- Toolbar — `<x-jds::toolbar>`. 방향키 탐색과 버튼 그룹 조합은 [Toolbar 레퍼런스](apps/docs/content/docs/components/toolbar.mdx)에서 확인합니다.
- Action Bar — `<x-jds::action-bar>`. 선택 상태에 따라 여는 작업 모음은 [Action Bar 레퍼런스](apps/docs/content/docs/components/action-bar.mdx)에서 확인합니다.

## 놓치기 쉬운 점

1. `pnpm build`는 문서 앱을 빌드하고 Blade 예제를 렌더링합니다. 먼저 문서의 Composer 의존성을 설치합니다.
2. `@generated/`가 가리키는 `.source/`는 Fumadocs가 생성합니다. 컬렉션 경로를 바꿀 때는 `source.config.ts`와 문서 출력에서 읽는 경로를 함께 확인합니다.
3. 문서 앱이 React를 사용하더라도 Frame 컴포넌트의 공개 API와 검증 대상은 Blade입니다.
