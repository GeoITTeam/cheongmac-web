<?php
include_once('../head.php');
include_once('./modal_medical.php');
include_once('../page_chk.php');
?>

<?php include_once('../page_top.php') ?>

<link rel="stylesheet" as="style" crossorigin href="https://cdn.jsdelivr.net/gh/ungveloper/web-fonts/Suite/font-face.css" />
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/medical.css"/>

<div class="medicalField">
    <!-- #1 -->
    <!-- S -- 2025-08-22 수정: 골반정맥질환이란? -->
    <section style="display: none;"></section>
    <section class="pelvic">
        <div class="content">
            <div class="mainTitle">
                <div class="titleBox">
                    <div class="title">
                        <h1>골반정맥질환이란?</h1>
                    </div>
                    <p>골반 부위 정맥의 혈액 순환 장애로 골반, 음부, 고환에 정맥류를 일으키는 질환</p>
                </div>
            </div>
            <div class="description">
                <div class="inner">
                    <div id="new-overview">
                        <div class="image">
                            <div>
                                <img class="left" src="https://cheongmac.blob.core.windows.net/medical/pelvic_01_01.png" alt="pelvic_01_01" />
                            </div>
                        </div>
                        <div class="content">
                            <h2>골반에 정맥류가? 당신이 몰랐던 혈관 문제</h2>
                            <div class="division"></div>
                            <p>골반 부위 정맥의 판막이 약해지거나 특정 정맥이 장내 구조물에 눌리면서 혈류가 원활하게 흐르지 못해 발생합니다.
                                이로 인해 골반 내부에 혈액이 정체되어 골반 내에 있는 모든 장기에 다양한 증상이 나타날 수 있습니다.
                                남성과 여성 모두에서 발생할 수 있으며, 혈관이 눌리거나 발병 부위에 따라 질환이 다음과 같이 분류됩니다.</p>
                        </div>
                    </div>

                    <div class="notice">
                        <span><span class="firstLetter">골반<span> 속 다양한 정맥질환은 <b>발생된 부위</b>와 <b>원인이 되는 정맥</b>에 따라 분류됩니<span class="lastLetter">다.</span></span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-22 수정: 골반정맥질환이란? -->

    <!-- #2 -->
    <!-- S -- 2025-08-22 추가: 골반정맥질환 상단 네비게이션 -->
    <style>
        .medicalField .mainTitle h1 { line-height: 1.4; }
        .pelvicNavs { padding-top: 0 !important; margin-top: -60px; background: url("https://cheongmac.blob.core.windows.net/medical/pelvicNavs_bg.png") no-repeat center center/cover; }
        .pelvicNavs .navs { position: relative; display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .pelvicNavs .navs a { position: relative; width: 100%; aspect-ratio: 16 / 9; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 32px; overflow: hidden; }
        .pelvicNavs .navs a .bg { position: absolute; left: 0; top: 0; width: 100%; height: 100%; transition: all 0.15s ease; }
        .pelvicNavs .navs a:nth-of-type(1) { z-index: 5; }
        .pelvicNavs .navs a:nth-of-type(2) { z-index: 4; }
        .pelvicNavs .navs a:nth-of-type(3) { z-index: 3; }
        .pelvicNavs .navs a:nth-of-type(4) { z-index: 2; }
        .pelvicNavs .navs a:nth-of-type(1) .bg { background: url("https://cheongmac.blob.core.windows.net/medical/pelvicNavs_nav_bg_1.png") no-repeat center center/cover; }
        .pelvicNavs .navs a:nth-of-type(2) .bg { background: url("https://cheongmac.blob.core.windows.net/medical/pelvicNavs_nav_bg_2.png") no-repeat center center/cover; }
        .pelvicNavs .navs a:nth-of-type(3) .bg { background: url("https://cheongmac.blob.core.windows.net/medical/pelvicNavs_nav_bg_3.png") no-repeat center center/cover; }
        .pelvicNavs .navs a:nth-of-type(4) .bg { background: url("https://cheongmac.blob.core.windows.net/medical/pelvicNavs_nav_bg_4.png") no-repeat center center/cover; }
        .pelvicNavs .navs a:hover .bg { scale: 1.1; }
        .pelvicNavs .navs a .title { display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 32px; color: #FFFFFF; z-index: 1; }
        .pelvicNavs .navs a .title h3 { font-weight: bold; font-size: 33px; }
        .pelvicNavs .navs a .title button { padding: 12px 20px; display: flex; align-items: center; gap: 4px; border: 1px solid #FFFFFF; background: rgba(255, 255, 255, 0.42); }
        .pelvicNavs .navs a:hover .title button { background: #F26F3D; }
        .pelvicNavs .navs a .title button h4 { font-weight: bold; font-size: 20px; }
        .pelvicNavs .navs a .title button span { display: inline-block; width: 24px; height: 24px; background: url("https://cheongmac.blob.core.windows.net/medical/pelvicNavs_navs_icon_chevron_right.svg") no-repeat center center/cover; }

        @media screen and (max-width: 1140px) {
            .pelvicNavs .navs { grid-template-columns: repeat(1, 1fr); gap: 20px; }
            .pelvicNavs .navs a { aspect-ratio: 16 / 7; }
            .pelvicNavs .navs a .title { gap: 14px; }
            .pelvicNavs .navs a .title h3 { font-size: 19px; }
            .pelvicNavs .navs a .title button { padding: 4px 8px; }
            .pelvicNavs .navs a .title button h4 { font-size: 12px; }
            .pelvicNavs .navs a .title button span { width: 16px; height: 16px; }
        }

        /* sticky navs */
        #pelvicStickyNavs { position: sticky; top: 0; padding: 0; border-bottom: 1px solid #dddddd; transition: top 0.25s linear; z-index: 5; display: none; }
        #pelvicStickyNavs.visible { display: flex; }
        #pelvicStickyNavs.tiny { top: 0; }
        #pelvicStickyNavs nav { display: flex; align-items: center; gap: 12px; }
        #pelvicStickyNavs nav::-webkit-scrollbar { display: none !important; }
        #pelvicStickyNavs nav a { position: relative; padding: 20px 24px; font-size: 18px; }
        #pelvicStickyNavs nav a[aria-current="true"], #pelvicStickyNavs nav a.is-active { background: #FFFFFF; font-weight: bold; color: #F26F3D; }
        #pelvicStickyNavs nav a[aria-current="true"]::before, #pelvicStickyNavs nav a.is-active:before { content: "📍 "; position: relative; }

        @media screen and (max-width: 1140px) {
            #pelvicStickyNavs nav { width: 100%; overflow-x: scroll; }
            #pelvicStickyNavs nav a { padding: 12px 16px; font-size: 14px; white-space: nowrap; }
        }
    </style>
    <section class="pelvicNavs">
        <div class="content">
            <div class="description">
                <div class="inner">
                    <div class="navs">
                        <a href="#pelvicCongestion">
                            <div class="title">
                                <h3>골반정맥류</h3>
                                <button>
                                    <h4>자세히 보기</h4>
                                    <span></span>
                                </button>
                            </div>
                            <div class="bg"></div>
                        </a>
                        <a href="#varicocele">
                            <div class="title">
                                <h3>정계정맥류</h3>
                                <button>
                                    <h4>자세히 보기</h4>
                                    <span></span>
                                </button>
                            </div>
                            <div class="bg"></div>
                        </a>
                        <a href="#mayThurner">
                            <div class="title">
                                <h3>메이터너증후군</h3>
                                <button>
                                    <h4>자세히 보기</h4>
                                    <span></span>
                                </button>
                            </div>
                            <div class="bg"></div>
                        </a>
                        <a href="#nutcracker">
                            <div class="title">
                                <h3>호두까기증후군</h3>
                                <button>
                                    <h4>자세히 보기</h4>
                                    <span></span>
                                </button>
                            </div>
                            <div class="bg"></div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script></script>
    <section id="pelvicStickyNavs">
        <nav class="pelvic-nav" aria-label="골반 정맥 질환 내비게이션">
            <a data-target="pelvicCongestion" href="#pelvicCongestion">골반정맥류</a>
            <a data-target="varicocele"       href="#varicocele">정계정맥류</a>
            <a data-target="mayThurner"       href="#mayThurner">메이터너증후군</a>
            <a data-target="nutcracker"       href="#nutcracker">호두까기증후군</a>
        </nav>
    </section>
    <script>
        (function () {
            const section = document.querySelector('.pelvicNavs');
            if (!section) return;
            const container = section.querySelector('.navs');
            const items = container ? Array.from(container.querySelectorAll('a')) : [];
            if (!container || items.length === 0) return;

            let hasPlayed = false;
            section.style.visibility = 'hidden';

            // ★ 지연 시간 변수 (밀리초 단위)
            const STAGGER_DELAY = 150; // 원하는 값으로 수정 (예: 150ms)

            function setCenterOffsets() {
                const cRect = container.getBoundingClientRect();
                const cX = cRect.left + cRect.width / 2;
                const cY = cRect.top + cRect.height / 2;

                items.forEach((el) => {
                    const r = el.getBoundingClientRect();
                    const iX = r.left + r.width / 2;
                    const iY = r.top + r.height / 2;
                    const dx = cX - iX;
                    const dy = cY - iY;

                    el.style.transform = `translate(${dx}px, ${dy}px) scale(0.5)`;
                    el.style.transition = 'transform 0.6s cubic-bezier(.2,.7,.2,1)';
                    el.style.transitionDelay = '0ms';
                });
            }

            function playOnce() {
                if (hasPlayed) return;
                hasPlayed = true;

                items.forEach((el, idx) => {
                    // ★ 변수 활용
                    const delay = idx * STAGGER_DELAY;
                    el.style.transitionDelay = `${delay}ms`;
                    el.style.transform = 'translate(0, 0) scale(1)';
                });

                const maxDelay = (items.length - 1) * STAGGER_DELAY;
                const duration = 600;
                setTimeout(() => {
                    observer.disconnect();
                    window.removeEventListener('resize', onResize, { passive: true });
                }, maxDelay + duration + 50);
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting && !hasPlayed) {
                        playOnce();
                    }
                });
            }, { threshold: 0.25 });

            function onResize() {
                if (hasPlayed) return;
                cancelAnimationFrame(rid);
                rid = requestAnimationFrame(() => setCenterOffsets());
            }

            let rid = 0;
            requestAnimationFrame(() => {
                setCenterOffsets();
                section.style.visibility = 'visible';
                observer.observe(section);
            });
            window.addEventListener('resize', onResize, { passive: true });
        })();
    </script>
    <script>
        (function () {
            var sticky = document.getElementById('pelvicStickyNavs');
            if (!sticky) return;

            var classTarget = sticky; // 예: document.querySelector('.pelvicNavs') || sticky;

            var sentinel = document.createElement('div');
            sentinel.setAttribute('aria-hidden', 'true');
            sentinel.style.cssText = 'position:relative;width:1px;height:1px;margin:0;padding:0;opacity:0;';
            sticky.parentNode.insertBefore(sentinel, sticky);

            var io = new IntersectionObserver(function (entries) {
                var entry = entries[0];
                switch (entry.isIntersecting) {
                    case false:
                        classTarget.classList.add('visible');
                        break;
                    default:
                        classTarget.classList.remove('visible');
                }
            }, { root: null, threshold: 0 });

            io.observe(sentinel);
        })();
    </script>
    <script>
        (function () {
            // ----------------------------
            // 설정
            // ----------------------------
            var NAV_SELECTOR = '#pelvicStickyNavs .pelvic-nav a';
            var NAV_CONTAINER_SELECTOR = '#pelvicStickyNavs .pelvic-nav';
            var SECTION_IDS = ['pelvicCongestion', 'varicocele', 'mayThurner', 'nutcracker'];

            // ----------------------------
            // 상태
            // ----------------------------
            var linkMap = {};
            var headerHeight = $('#header').outerHeight(); // fallback
            var ranges = [];       // [{id, start, end}]
            var ticking = false;   // rAF 스로틀

            // ----------------------------
            // 유틸: 모바일 판정(1140 이하)
            // ----------------------------
            function isMobile() {
                return window.matchMedia && window.matchMedia('(max-width: 1140px)').matches;
            }

            // ----------------------------
            // 유틸: 헤더 높이
            // ----------------------------
            function getHeaderHeight() {
                // 전역 $header(jQuery) 기준. 없으면 sticky nav 높이 혹은 fallback.
                switch (true) {
                    case typeof window !== 'undefined' && window.$header && window.$header.length > 0:
                        return Number(window.$header.outerHeight()) || 75;
                    default:
                        var sticky = document.getElementById('pelvicStickyNavs');
                        return sticky ? (sticky.getBoundingClientRect().height || 75) : 75;
                }
            }

            // ----------------------------
            // 유틸: 모바일에서 활성 링크가 nav 가로 스크롤 중앙으로 오게 스크롤
            // ----------------------------
            function scrollNavToActive(linkEl) {
                var nav = document.querySelector(NAV_CONTAINER_SELECTOR);
                switch (true) {
                    case !nav:
                    case !linkEl:
                    case !isMobile():
                        return;
                    default:
                        // 방법 1: 표준 scrollIntoView (가로만, 세로 영향 최소화)
                        try {
                            linkEl.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                            return;
                        } catch (_e) {
                            // 방법 2: 수동 계산 (fallback)
                            var targetLeft = linkEl.offsetLeft - (nav.clientWidth - linkEl.clientWidth) / 2;
                            if (targetLeft < 0) targetLeft = 0;
                            nav.scrollTo({ left: targetLeft, behavior: 'smooth' });
                            return;
                        }
                }
            }

            // ----------------------------
            // 구간(ranges) 재계산
            // 각 섹션의 "시작 y"는 offsetTop - headerHeight - GAP
            // end는 다음 섹션의 start (마지막 섹션은 문서 끝)
            // ----------------------------
            function recalcRanges() {
                headerHeight = getHeaderHeight();
                var GAP = 1; // 경계 오차 방지용 미세 보정

                var list = SECTION_IDS
                    .map(function (id) {
                        var el = document.getElementById(id);
                        if (!el) return null;
                        var start = el.offsetTop - headerHeight - GAP; // 문서 기준 절대값
                        return { id: id, start: start, el: el };
                    })
                    .filter(Boolean);

                ranges = list.map(function (item, idx) {
                    var next = list[idx + 1];
                    var end = next ? next.start : Number.POSITIVE_INFINITY;
                    return { id: item.id, start: item.start, end: end };
                });
            }

            // ----------------------------
            // 현재 스크롤 위치로 활성 섹션 선택
            // ----------------------------
            function pickActiveByScrollY() {
                var y = window.scrollY; // 문서 기준 스크롤 상단 Y
                var currentId = null;

                for (var i = 0; i < ranges.length; i++) {
                    var r = ranges[i];
                    if (y >= r.start && y < r.end) {
                        currentId = r.id;
                        break;
                    }
                }

                if (currentId) setActive(currentId);
            }

            // ----------------------------
            // active 토글 (switch)
            // ----------------------------
            function setActive(id) {
                Object.keys(linkMap).forEach(function (k) {
                    var a = linkMap[k];
                    a.classList.remove('is-active');
                    a.setAttribute('aria-current', 'false');
                });

                var activeLink = null;

                switch (id) {
                    case 'pelvicCongestion':
                        activeLink = linkMap.pelvicCongestion;
                        if (activeLink) {
                            activeLink.classList.add('is-active');
                            activeLink.setAttribute('aria-current', 'true');
                        }
                        break;
                    case 'varicocele':
                        activeLink = linkMap.varicocele;
                        if (activeLink) {
                            activeLink.classList.add('is-active');
                            activeLink.setAttribute('aria-current', 'true');
                        }
                        break;
                    case 'nutcracker':
                        activeLink = linkMap.nutcracker;
                        if (activeLink) {
                            activeLink.classList.add('is-active');
                            activeLink.setAttribute('aria-current', 'true');
                        }
                        break;
                    case 'mayThurner':
                        activeLink = linkMap.mayThurner;
                        if (activeLink) {
                            activeLink.classList.add('is-active');
                            activeLink.setAttribute('aria-current', 'true');
                        }
                        break;
                }

                // ✅ 모바일이면 활성 링크로 가로 스크롤 이동
                scrollNavToActive(activeLink);
            }

            // ----------------------------
            // 내비 링크 매핑 + 클릭 스크롤
            // ----------------------------
            document.querySelectorAll(NAV_SELECTOR).forEach(function (a) {
                var target = a.dataset.target;
                if (SECTION_IDS.indexOf(target) !== -1) linkMap[target] = a;

                a.addEventListener('click', function (e) {
                    var id = e.currentTarget.dataset.target;
                    if (!id) return;
                    var el = document.getElementById(id);
                    if (!el) return;
                    e.preventDefault();

                    // 헤더 높이에 맞춘 정밀 스크롤
                    var targetY = el.offsetTop - getHeaderHeight();
                    window.scrollTo({ top: targetY, behavior: 'instant' });

                    setActive(id); // 즉시 피드백
                });
            });

            // ----------------------------
            // 스크롤 핸들러 (rAF 스로틀)
            // ----------------------------
            function onScroll() {
                if (ticking) return;
                ticking = true;
                requestAnimationFrame(function () {
                    pickActiveByScrollY();
                    ticking = false;
                });
            }

            // ----------------------------
            // 리사이즈/레이아웃 변화 시 재계산
            // ----------------------------
            function onResizeOrImagesLoaded() {
                recalcRanges();
                pickActiveByScrollY();
            }

            // 이미지 로딩 등으로 offsetTop이 변할 수 있으니 load 후에도 재계산
            window.addEventListener('load', onResizeOrImagesLoaded);
            window.addEventListener('resize', onResizeOrImagesLoaded);
            window.addEventListener('scroll', onScroll, { passive: true });

            // 초기화
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function () {
                    recalcRanges();
                    pickActiveByScrollY();
                });
            } else {
                recalcRanges();
                pickActiveByScrollY();
            }
        })();
    </script>
    <!-- E -- 2025-08-22 추가: 골반정맥질환 상단 네비게이션 -->

    <!-- #3 -->
    <!-- S -- 2025-08-22 추가: 골반정맥류란? -->
    <style></style>
    <style>
        #pelvicCongestion .twoChild { display: flex; gap: 80px; }
        #pelvicCongestion .twoChild > div { flex: 1; }

        @media screen and (max-width: 1140px) {
            #pelvicCongestion .twoChild { flex-direction: column; gap: 36px; overflow: hidden; }
        }
    </style>
    <section id="pelvicCongestion">
        <div class="content">
            <div class="mainTitle anime_maintitle">
                <div class="titleBox">
                    <div class="title">
                        <h1>골반정맥류란?</h1>
                    </div>
                    <p>여성에게서 흔히 나타나는 만성 골반통의 원인으로 난소 정맥의 기능 손상으로 발생하는 질환</p>
                </div>
            </div>
            <div class="description anime_maintitle">
                <div class="inner">
                    <div id="new-overview">
                        <div class="image">
                            <div>
                                <img class="left" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_01_01.png" alt="pelvicCongestion_01_01" />
                            </div>
                        </div>
                        <div class="content">
                            <h2>골반 주변의 알 수 없는 통증, 혈관 질환?</h2>
                            <div class="division"></div>
                            <p>주로 신체 하부인 골반 아래로 혈류가 정체되어 나타나는 증상으로 의학적인 명칭으로는 ‘골반울혈증후군’이라고 합니다.
                                골반, 아랫배, 사타구니, 허리, 외음부 등에 다양한 증상을 일으키며 통증의 범위가 넓고 다양하기 때문에 여성 질환, 신경 질환 또는 근골격계 질환, 소화기 또는 비뇨기과 질환들과 혼동되기 쉬워 발견하기 어려운 질병입니다.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-22 추가: 골반정맥류란? -->

    <!-- #4 -->
    <!-- S -- 2025-08-22 수정: 골반정맥류 증상 -->
    <section class="symptom">
        <div class="content">
            <div class="mainTitle">
                <div class="title anime_maintitle">
                    <h1>골반정맥류 증상</h1>
                </div>
                <p class="anime_maintitle">골반 통증같이 신체 하부에 증상이 생기지만, 허리·비뇨기·소화기·두통 등 다양한 부위 증상이 동반될 수 있습니다.</p>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="items"></div>
                </div>
            </div>
        </div>
    </section>
    <script>
        const symptomData = [
            {
                id: 1,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_02_01.png",
                title: "만성 통증",
                desc: "하복부, 골반, 옆구리 등 지속적 통증"
            },
            {
                id: 2,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_02_02.png",
                title: "하지정맥류 유사 증상",
                desc: "하지의 무거움, 부종, 경련 등"
            },
            {
                id: 3,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_02_03.png",
                title: "두드러진 정맥",
                desc: "음부, 엉덩이, 후대퇴부에 보이는 정맥"
            },
            {
                id: 4,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_02_04.png",
                title: "비뇨기계 증상",
                desc: "잦은 배뇨나 야간 배뇨, 방광염 등"
            },
            {
                id: 5,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_02_05.png",
                title: "생식기계 증상",
                desc: "생리통, 잦은 질염, 성교통"
            },
            {
                id: 6,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_02_06.png",
                title: "그 외 증상들",
                desc: "변비, 소화불량, 신경통 유사 증상"
            },
        ]
    </script>
    <script>
        const itemsContainer = document.querySelector('.symptom .items');

        if ( itemsContainer && symptomData.length > 0 ) {
            symptomData.forEach(symptom => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'item anime_maintitle';

                const imageDiv = document.createElement('div');
                imageDiv.className = 'image';
                imageDiv.style.background = `url(${symptom.imageUrl}) no-repeat center center/cover`;

                const titleSpan = document.createElement('span');
                titleSpan.className = 'itemTitle';
                titleSpan.textContent = symptom.title;

                const descSpan = document.createElement('span');
                descSpan.className = 'itemDesc';
                descSpan.textContent = symptom.desc;

                itemDiv.appendChild(imageDiv);
                itemDiv.appendChild(titleSpan);
                itemDiv.appendChild(descSpan);

                itemsContainer.appendChild(itemDiv);
            });
        }
    </script>
    <!-- E -- 2025-08-22 수정: 골반정맥류 증상 -->

    <!-- #5 -->
    <!-- S -- 2025-08-22 수정: 골반정맥류 진단  -->
    <section class="diagnosis">
        <div class="content">
            <div class="mainTitle">
                <div class="title anime_maintitle">
                    <h1>골반정맥류 진단</h1>
                </div>
                <p class="anime_maintitle">진단은 초음파 검사 및 혈관 CT를 통해서 발병 부위를 면밀히 파악하고 관찰할 수 있습니다.</p>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="detail">
                        <div class="swiper diagnosisSwiperSlide">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="item anime_img">
                                        <img src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_03_01.png" alt="pelvicCongestion_03_01" />
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="item anime_img">
                                        <img src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_03_02.png" alt="pelvicCongestion_03_02" />
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="item anime_img">
                                        <img src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_03_03.png" alt="pelvicCongestion_03_03" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="addition">
                        <img src="https://cheongmac.blob.core.windows.net/medical/icon_checkCircle.png" alt="icon_checkCircle" />
                        <h1>정확한 진단만이 올바른 치료로 이어지고 재발 없는 치료의 결과로 나타납니다.</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-22 수정: 골반정맥류 진단  -->

    <!-- #6 -->
    <!-- S -- 2025-08-22 수정: 골반정맥류 치료법 -->
    <section class="treatment colorInvert">
        <div class="content">
            <div class="mainTitle">
                <div class="titleBox">
                    <div class="title anime_maintitle">
                        <h1>골반정맥류 치료법</h1>
                    </div>
                    <p class="anime_maintitle">울혈이 일어난 난소정맥의 혈류를 차단하여, 정상 정맥의 원활한 혈액 순환으로 통증과 증상을 개선합니다.</p>
                </div>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="infoBox anime_maintitle">
                        <div class="titleBox">
                            <div class="symbolBox">
                                <img src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_04_01.svg" />
                            </div>
                            <div class="main">
                                <span>코일 색전술</span>
                            </div>
                            <div class="sub">
                                <span>〔coil embolization〕</span>
                            </div>
                        </div>

                        <div class="descBox"><span>오른쪽 팔을 통해 카테터를 삽입하여 역류하는 정맥에 백금코일을 이용해 혈류를 차단하는 시술</span></div>

                        <div class="imageBox">
                            <div class="imageBoxLayout">
                                <div>
                                    <img src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_04_02.png" />
                                </div>
                                <ul>
                                    <li>
                                        <span>1</span>
                                        <span>오른쪽 팔을 통해 카테터를 삽입 후 상완정맥으로 진입</span>
                                    </li>
                                    <li>
                                        <span>2</span>
                                        <span>상완정맥을 통해 하대정맥, 신정맥, 난소정맥을 통과</span>
                                    </li>
                                    <li>
                                        <span>3</span>
                                        <span>역류 부위와 정맥류 부위를 조영술로 확인</span>
                                    </li>
                                    <li>
                                        <span>4</span>
                                        <span>역류 정맥에 코일 삽입하여 역류 차단</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="mobileImageBox anime_maintitle">
                        <div class="mobileImageBoxLayout">
                            <div>
                                <img src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_04_02.png" />
                            </div>
                            <ul>
                                <li>
                                    <span>1</span>
                                    <span>오른쪽 팔을 통해 카테터를 삽입 후 상완정맥으로 진입</span>
                                </li>
                                <li>
                                    <span>2</span>
                                    <span>상완정맥을 통해 하대정맥, 신정맥, 난소정맥을 통과</span>
                                </li>
                                <li>
                                    <span>3</span>
                                    <span>역류 부위와 정맥류 부위를 조영술로 확인</span>
                                </li>
                                <li>
                                    <span>4</span>
                                    <span>역류 정맥에 코일 삽입하여 역류 차단</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-22 수정: 골반정맥류 치료법 -->

    <!-- #7 -->
    <!-- S -- 2025-08-22 수정: 청맥의 색전술 치료 -->
    <section class="slogan pelvicSlogan">
        <div class="messageBox">
            <h1 class="anime_maintitle">청맥의 색전술 치료</h1>
            <p class="anime_maintitle">자궁 적출이나 개복 수술 없이도 효과와 안전성이 입증된 치료법입니다.</p>
        </div>

        <div class="items">
            <div class="item anime_maintitle">
                <div class="icon">
                    <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_05_01.svg" alt="pelvicCongestion_05_01" />
                </div>
                <div class="desc">
                    <span>시술시간</span>
                    <span>약 20~30분</span>
                </div>
            </div>
            <div class="item anime_maintitle">
                <div class="icon">
                    <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_05_02.svg" alt="pelvicCongestion_05_02" />
                </div>
                <div class="desc">
                    <span>전신마취</span>
                    <span>필요 없음</span>
                </div>
            </div>
            <div class="item anime_maintitle">
                <div class="icon">
                    <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_05_03.svg" alt="pelvicCongestion_05_03" />
                </div>
                <div class="desc">
                    <span>절개 없는</span>
                    <span>무통증 시술</span>
                </div>
            </div>
            <div class="item anime_maintitle">
                <div class="icon">
                    <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_05_04.svg" alt="pelvicCongestion_05_04" />
                </div>
                <div class="desc">
                    <span>시술 후</span>
                    <span>빠른 일상 복귀</span>
                </div>
            </div>
        </div>

        <div class="blend"></div>
        <div class="bg"></div>
    </section>
    <!-- E -- 2025-08-22 수정: 청맥의 색전술 치료 -->

    <!-- #8 -->
    <!-- S -- 2025-08-25 수정: 청맥의 원데이 치료 (제거 결정으로 display: hidden 처리) -->
    <section style="display: none;" class="vascularOneDayTreatment vascularOneDayTreatment1">
        <div class="content">
            <div class="mainTitle">
                <div class="titleBox">
                    <div class="title anime_maintitle">
                        <h1>청맥의 원데이 치료</h1>
                    </div>
                    <p class="anime_maintitle">검사와 시술, 수술까지 해결하는 시스템으로 하루에 안전하고 편안한 치료가 가능합니다.</p>
                </div>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="swiper vascularOneDayTreatmentSlide">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide item _1 active anime_img" data-index="1">
                                <img src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_06_01.png" alt="pelvicCongestion_06_01" />
                            </div>
                            <div class="swiper-slide item _2 anime_img" data-index="2">
                                <img src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_06_02.png" alt="pelvicCongestion_06_02" />
                            </div>
                            <div class="swiper-slide item _3 anime_img" data-index="3">
                                <img src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_06_03.png" alt="pelvicCongestion_06_03" />
                            </div>
                            <div class="swiper-slide item _4 anime_img" data-index="4">
                                <img src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_06_04.png" alt="pelvicCongestion_06_04" />
                            </div>
                        </div>
                    </div>
                    <div class="method">
                        <div class="item _1 active anime_maintitle">
                            <span class="title">1. 상 담</span>
                            <span class="line"></span>
                            <span class="desc">전문의 1대1 상담을 통해 연령, 성별, 가족력, 증상 등을 고려하여 맞춤형 검사 계획이 이루어 집니다.</span>
                        </div>
                        <div class="item _2 anime_maintitle">
                            <span class="title">2. 검 사</span>
                            <span class="line"></span>
                            <span class="desc">기초검사 및  혈액검사, 초음파 검사로  주요 병변을 파악하고 검사결과에 따라 정밀검사를 진행합니다.</span>
                        </div>
                        <div class="item _3 anime_maintitle">
                            <span class="title">3. 시 술</span>
                            <span class="line"></span>
                            <span class="desc">골반 내 혈관 조영술을 이용해 확진과 동시에 치료가 가능하여 색전술로 역류되는 정맥을 차단합니다.</span>
                        </div>
                        <div class="item _4 anime_maintitle">
                            <span class="title">4. 관 리</span>
                            <span class="line"></span>
                            <span class="desc">당일 퇴원 후 지속적인 추적 관리 통한 정기 검진 시스템을 구축하여 환자의 안전한 일상을 보장합니다.</span>
                        </div>
                    </div>
                    <div class="innerContents">
                        <ul class="steps anime_maintitle">
                            <li class="item _1 active" data-index="1">
                                <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_06_05.svg" alt="pelvicCongestion_06_05" />
                                <h2>상담</h2>
                                <span class="checkIcon"></span>
                            </li>
                            <li class="item _2" data-index="2">
                                <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_06_06.svg" alt="pelvicCongestion_06_06" />
                                <h2>검사</h2>
                                <span class="checkIcon"></span>
                            </li>
                            <li class="item _3" data-index="3">
                                <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_06_07.svg" alt="pelvicCongestion_06_07" />
                                <h2>시술</h2>
                                <span class="checkIcon"></span>
                            </li>
                            <li class="item _4" data-index="4">
                                <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_06_08.svg" alt="pelvicCongestion_06_08" />
                                <h2>관리</h2>
                                <span class="checkIcon"></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-25 수정: 청맥의 원데이 치료 (제거 결정으로 display: hidden 처리) -->

    <!-- #9 -->
    <!-- S -- 2025-08-25 수정: 골반정맥류 자주하는 질문 TOP 4 -->
    <section id="pelvicCongestionFAQ" class="qNa type_1">
        <div class="content">
            <div class="mainTitle">
                <div class="titleBox alignCenter anime_maintitle">
                    <h1>자주하는 질문 TOP 4</h1>
                </div>
                <p class="anime_maintitle">골반정맥류와 관련해 궁금하고 걱정되는 고민들</p>
            </div>
        </div>
        <div class="detail anime_maintitle">
            <div class="description">
                <div class="content">
                    <div class="column">
                        <div class="mobileDevice withoutManDoctor">
                            <div class="statusBar">
                                <span class="time"></span>
                                <div class="icons">
                                    <svg width="18" height="14" viewBox="0 0 18 14">
                                        <rect y="9" width="3" height="5" rx="0.8"/>
                                        <rect x="4.7998" y="6" width="3" height="8" rx="0.8"/>
                                        <rect x="9.6001" y="3" width="3" height="11" rx="0.8"/>
                                        <rect x="14.3999" width="3" height="14" rx="0.8"/>
                                    </svg>
                                    <svg width="18" height="14" viewBox="0 0 18 14">
                                        <path d="M11.1428 11.6998C11.1428 11.9644 11.0907 12.2263 10.9893 12.4707C10.8879 12.715 10.7393 12.9371 10.552 13.1241C10.3647 13.3112 10.1423 13.4595 9.89755 13.5608C9.65281 13.662 9.39051 13.7141 9.12561 13.7141C8.59163 13.7126 8.08006 13.4997 7.70302 13.1221C7.32599 12.7445 7.11426 12.233 7.11426 11.6998C7.11426 11.1666 7.32599 10.6551 7.70302 10.2776C8.08006 9.89998 8.59163 9.6871 9.12561 9.68555C9.66061 9.68555 10.1737 9.89777 10.552 10.2755C10.9303 10.6533 11.1428 11.1656 11.1428 11.6998V11.6998Z"/>
                                        <path d="M12.5974 9.01441C12.2712 9.01225 11.9588 8.88294 11.7269 8.65409C11.3417 8.26832 10.884 7.96221 10.3799 7.75334C9.87587 7.54447 9.33541 7.43693 8.78959 7.43693C8.24376 7.43693 7.70331 7.54447 7.19924 7.75334C6.69518 7.96221 6.23742 8.26832 5.85227 8.65409C5.73841 8.76787 5.60318 8.85812 5.45431 8.9197C5.30544 8.98128 5.14588 9.01297 4.98472 9.01297C4.82355 9.01297 4.66395 8.98128 4.51508 8.9197C4.36622 8.85812 4.23099 8.76787 4.11713 8.65409C3.88641 8.42372 3.75684 8.11138 3.75684 7.78575C3.75684 7.46012 3.88641 7.14782 4.11713 6.91744C4.72989 6.30421 5.45814 5.81784 6.26002 5.48634C7.06189 5.15485 7.92157 4.98476 8.78959 4.98585C9.65855 4.98431 10.5193 5.15416 11.3222 5.48566C12.1251 5.81715 12.8543 6.30376 13.468 6.91744C13.6987 7.14782 13.8283 7.46012 13.8283 7.78575C13.8283 8.11138 13.6987 8.42372 13.468 8.65409C13.2361 8.88294 12.9236 9.01225 12.5974 9.01441Z"/>
                                        <path d="M15.9366 5.657C15.7716 5.6572 15.6082 5.62528 15.4558 5.56306C15.3034 5.50085 15.165 5.40955 15.0486 5.29447C13.3884 3.66474 11.1387 2.74949 8.79331 2.74949C6.44789 2.74949 4.19827 3.66474 2.53802 5.29447C2.30242 5.526 1.98301 5.65606 1.64999 5.65606C1.31698 5.65606 0.997589 5.526 0.761989 5.29447C0.52993 5.0622 0.399902 4.74958 0.399902 4.4239C0.399902 4.09822 0.52993 3.78556 0.761989 3.55329C2.89241 1.46087 5.77983 0.285645 8.79029 0.285645C11.8007 0.285645 14.6882 1.46087 16.8186 3.55329C16.9349 3.66755 17.0273 3.80325 17.0902 3.95263C17.1532 4.10202 17.1856 4.26218 17.1856 4.4239C17.1856 4.58562 17.1532 4.74575 17.0902 4.89513C17.0273 5.04452 16.9349 5.18022 16.8186 5.29447C16.7044 5.41073 16.5673 5.50287 16.4156 5.5652C16.264 5.62753 16.101 5.65877 15.9366 5.657V5.657Z"/>
                                    </svg>
                                    <svg width="25" height="10" viewBox="0 0 25 10">
                                        <path d="M21.2019 9.36431H1.32634C1.17653 9.36431 1.02821 9.33474 0.889804 9.27725C0.751396 9.21977 0.625624 9.1355 0.519691 9.02928C0.413758 8.92307 0.329709 8.79696 0.272378 8.65819C0.215048 8.51941 0.185547 8.3707 0.185547 8.22049V1.77957C0.185547 1.62936 0.215048 1.48061 0.272378 1.34183C0.329709 1.20306 0.413758 1.07699 0.519691 0.970773C0.625624 0.864559 0.751396 0.780287 0.889804 0.722804C1.02821 0.665321 1.17653 0.635742 1.32634 0.635742H21.2019C21.5045 0.635742 21.7946 0.756264 22.0085 0.970773C22.2225 1.18528 22.3427 1.4762 22.3427 1.77957V8.22049C22.3427 8.52385 22.2225 8.81477 22.0085 9.02928C21.7946 9.24379 21.5045 9.36431 21.2019 9.36431Z"/>
                                        <path d="M23.116 2.6499H23.0142V7.3499H23.116C23.4451 7.3499 23.7608 7.17836 23.9935 6.87302C24.2263 6.56769 24.357 6.15357 24.357 5.72176V4.27168C24.3557 3.84097 24.2244 3.42849 23.9918 3.12453C23.7592 2.82057 23.4443 2.6499 23.116 2.6499V2.6499Z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="menuBar">
                                <div class="chevronLeft">
                                    <svg width="8" height="14" viewBox="0 0 8 14">
                                        <path d="M6.96852 0.165954L0.1858 6.57785C0.0666717 6.69047 0 6.84152 0 6.99879C0 7.15607 0.0666717 7.30712 0.1858 7.41974L6.96852 13.834C7.02401 13.8866 7.09036 13.9283 7.16364 13.9568C7.23693 13.9853 7.31567 14 7.39522 14C7.47477 14 7.55351 13.9853 7.62679 13.9568C7.70008 13.9283 7.76643 13.8866 7.82192 13.834C7.93609 13.7263 8 13.5818 8 13.4312C8 13.2806 7.93609 13.136 7.82192 13.0283L1.44365 6.99879L7.82192 0.970456C7.93569 0.862805 7.99936 0.718474 7.99936 0.568205C7.99936 0.417937 7.93569 0.273606 7.82192 0.165954C7.76643 0.113434 7.70008 0.0716909 7.62679 0.0431879C7.55351 0.0146849 7.47477 0 7.39522 0C7.31567 0 7.23693 0.0146849 7.16364 0.0431879C7.09036 0.0716909 7.02401 0.113434 6.96852 0.165954Z" />
                                    </svg>
                                </div>
                                <div class="interlocutor">
                                    <a href='tel:051-804-1119'>
                                        <h1>부산 청맥병원</h1>
                                        <p>
                                            <span>051-804-1119</span>
                                            <svg width="6" height="6" viewBox="0 0 6 6">
                                                <path d="M2.75297 5.12055C2.7805 5.16053 2.81733 5.19322 2.86029 5.2158C2.90325 5.23838 2.95106 5.25017 2.99959 5.25017C3.04813 5.25017 3.09594 5.23838 3.1389 5.2158C3.18186 5.19322 3.21869 5.16053 3.24621 5.12055L5.94642 1.22025C5.97768 1.17526 5.99601 1.12257 5.99942 1.0679C6.00283 1.01323 5.99119 0.958665 5.96577 0.910142C5.94035 0.86162 5.90212 0.820992 5.85523 0.792673C5.80834 0.764353 5.75458 0.749426 5.6998 0.749512H0.299382C0.244731 0.749738 0.191175 0.764857 0.144474 0.793244C0.0977731 0.821631 0.059694 0.862212 0.0343318 0.910623C0.00896956 0.959033 -0.00271616 1.01344 0.000531281 1.068C0.00377872 1.12255 0.0218365 1.17519 0.0527626 1.22025L2.75297 5.12055Z" fill="#555B62"/>
                                            </svg>
                                        </p>
                                    </a>
                                </div>
                                <div class="menus">
                                    <svg width="14" height="14" viewBox="0 0 14 14">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.1812 5.72678C10.1812 6.31174 10.0659 6.89097 9.84209 7.4314C9.61824 7.97183 9.29013 8.46288 8.8765 8.8765C8.46288 9.29013 7.97183 9.61824 7.4314 9.84209C6.89097 10.0659 6.31174 10.1812 5.72678 10.1812C5.14183 10.1812 4.5626 10.0659 4.02217 9.84209C3.48174 9.61824 2.99069 9.29013 2.57706 8.8765C2.16344 8.46288 1.83533 7.97183 1.61147 7.4314C1.38762 6.89097 1.27241 6.31174 1.27241 5.72678C1.27241 4.54541 1.74171 3.41242 2.57706 2.57706C3.41242 1.74171 4.54541 1.27241 5.72678 1.27241C6.90816 1.27241 8.04115 1.74171 8.8765 2.57706C9.71186 3.41242 10.1812 4.54541 10.1812 5.72678ZM9.30174 10.2015C8.15813 11.1152 6.7081 11.5562 5.24944 11.4342C3.79079 11.3121 2.43424 10.6361 1.45839 9.54513C0.48255 8.45412 -0.0385124 7.03088 0.00222008 5.56769C0.0429526 4.1045 0.642388 2.71245 1.67742 1.67742C2.71245 0.642388 4.1045 0.0429526 5.56769 0.00222008C7.03088 -0.0385124 8.45412 0.48255 9.54513 1.45839C10.6361 2.43424 11.3121 3.79079 11.4342 5.24944C11.5562 6.7081 11.1152 8.15813 10.2015 9.30174L13.8134 12.9123C13.8726 12.9715 13.9195 13.0417 13.9515 13.119C13.9835 13.1963 14 13.2792 14 13.3629C14 13.4465 13.9835 13.5294 13.9515 13.6067C13.9195 13.684 13.8726 13.7542 13.8134 13.8134C13.7542 13.8726 13.684 13.9195 13.6067 13.9515C13.5294 13.9835 13.4465 14 13.3629 14C13.2792 14 13.1963 13.9835 13.119 13.9515C13.0417 13.9195 12.9715 13.8726 12.9123 13.8134L9.30301 10.2015H9.30174Z" />
                                    </svg>
                                    <svg width="14" height="13" viewBox="0 0 14 13">
                                        <path d="M0 0H14V1.27556H0V0ZM0 5.74H14V7.01556H0V5.74ZM0 11.48H14V12.7556H0V11.48Z" />
                                    </svg>
                                </div>
                            </div>
                            <div id="pelvicCongestionMessageArea" class="messageArea">
                                <div class="message a">
                                    <div class="thumbnail"></div>
                                    <div class="item">
                                        <span class="name">청맥병원</span>
                                        <div class="txt">
                                            <div class="spinner init"><span></span><span></span><span></span></div>
                                            <div class="initAnswer">
                                                <img src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_07_01.png" alt="pelvicCongestion_07_01" />
                                                <p>안녕하세요 청맥병원입니다.
                                                    그동안 골반정맥류에 대해 궁금하셨던 부분들을 시원하게 풀어드릴께요!

                                                    아래에 자주 묻는 질문들을 클릭하셔서 골반정맥류에 대한 오해와 진실을 알아보세요.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <ul class="qNaList pelvicCongestionFAQList m"></ul>
                        </div>
                    </div>
                    <div class="column">
                        <ul class="qNaList pelvicCongestionFAQList pc woman"></ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        const pelvicCongestionFAQData = [
            {
                "id": 0,
                "q": "1. 발병률은 어떻게 되나요?",
                "a": "전체 인구의 1/3 정도에서 골반 정맥 또는 생식기계 정맥의 이상이 발생할 수 있으며,\n이로 인해 증상을 야기하는 정도는 10~15%가 해당됩니다."
            },
            {
                "id": 1,
                "q": "2. 여성 발병률이 더 높은 편인가요?",
                "a": "골반정맥류는 여성 10명 중 3~4명에게서 나타날 정도로 발병률이 높은 질환입니다.\n특히 출산 경험이 있는 여성이 겪는 만성골반통의 대표적인 원인이기도 합니다."
            },
            {
                "id": 2,
                "q": "3. 당장 치료하지 않으면 위험한가요?",
                "a": "당장 치료하지 않는다고 해서 생명에 위협이 되는 질환은 아니지만 삶의 질을 저하하는 큰 요인이 될 수 있습니다.\n따라서 원인 모를 하복부, 골반, 회음부, 허리 등의 통증이 있다면 전문 혈관 외과를 방문하는 것을 권장드립니다."
            },
            {
                "id": 3,
                "q": "4. 치료 후 당일 퇴원이 가능한가요?",
                "a": "수술 후 담당 의료진이 환자의 상태와 회복 경과를 확인한 뒤 입원 필요성과 퇴원 시점을 결정합니다."
            },
        ];

        const pelvicCongestionFAQ = document.querySelector('#pelvicCongestionFAQ');
        const pelvicCongestionFAQList = document.querySelectorAll('.pelvicCongestionFAQList');
        if ( pelvicCongestionFAQList && pelvicCongestionFAQData ) {
            pelvicCongestionFAQList.forEach((faqList) => {
                pelvicCongestionFAQData.forEach((e) => {
                    const newLi = document.createElement('li');
                    const newLip = document.createElement('p');
                    newLi.setAttribute("onclick", `pelvicCongestionMessageAdd(${e.id})`);
                    newLip.innerText =  e.q;
                    newLi.appendChild(newLip);
                    faqList.appendChild(newLi);
                });
            });
        }

        const pelvicCongestionMessageArea = document.querySelector('#pelvicCongestionMessageArea');

        const pelvicCongestionMessageAdd = (index) => {
            if (pelvicCongestionMessageArea) {
                // prevent duplicate mouse clicks
                if (isLoading) {
                    return;
                }
                isLoading = true;

                // first question check
                if (isFirstAddition) {
                    $(pelvicCongestionMessageArea).append(`
        <div class="date">
            <div class="info">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M13.125 1.30973L9.62194 1.30974V0.437603C9.62194 0.195827 9.42616 0 9.18444 0C8.94272 0 8.74694 0.195827 8.74694 0.437603V1.30953H5.24694V0.437603C5.24694 0.195827 5.05116 0 4.80944 0C4.56772 0 4.37194 0.195827 4.37194 0.437603V1.30953H0.875C0.391781 1.30953 0 1.7014 0 2.18473V13.1248C0 13.6081 0.391781 14 0.875 14H13.125C13.6082 14 14 13.6081 14 13.1248V2.18473C14 1.7016 13.6082 1.30973 13.125 1.30973V1.30973ZM13.125 13.1248H0.875V2.18473H4.37194V2.62562C4.37194 2.86738 4.56772 3.06322 4.80944 3.06322C5.05116 3.06322 5.24694 2.86738 5.24694 2.62562V2.18495H8.74694V2.62583C8.74694 2.86761 8.94272 3.06344 9.18444 3.06344C9.42616 3.06344 9.62194 2.86761 9.62194 2.62583V2.18495H13.125V13.1248ZM10.0625 6.99856H10.9375C11.179 6.99856 11.375 6.80252 11.375 6.56096V5.68576C11.375 5.4442 11.179 5.24815 10.9375 5.24815H10.0625C9.821 5.24815 9.625 5.4442 9.625 5.68576V6.56096C9.625 6.80252 9.821 6.99856 10.0625 6.99856ZM10.0625 10.4992H10.9375C11.179 10.4992 11.375 10.3033 11.375 10.0616V9.18636C11.375 8.9448 11.179 8.74876 10.9375 8.74876H10.0625C9.821 8.74876 9.625 8.9448 9.625 9.18636V10.0616C9.625 10.3036 9.821 10.4992 10.0625 10.4992ZM7.4375 8.74876H6.5625C6.321 8.74876 6.125 8.9448 6.125 9.18636V10.0616C6.125 10.3033 6.321 10.4992 6.5625 10.4992H7.4375C7.679 10.4992 7.875 10.3033 7.875 10.0616V9.18636C7.875 8.94502 7.679 8.74876 7.4375 8.74876ZM7.4375 5.24815H6.5625C6.321 5.24815 6.125 5.4442 6.125 5.68576V6.56096C6.125 6.80252 6.321 6.99856 6.5625 6.99856H7.4375C7.679 6.99856 7.875 6.80252 7.875 6.56096V5.68576C7.875 5.44398 7.679 5.24815 7.4375 5.24815ZM3.9375 5.24815H3.0625C2.821 5.24815 2.625 5.4442 2.625 5.68576V6.56096C2.625 6.80252 2.821 6.99856 3.0625 6.99856H3.9375C4.179 6.99856 4.375 6.80252 4.375 6.56096V5.68576C4.375 5.44398 4.179 5.24815 3.9375 5.24815ZM3.9375 8.74876H3.0625C2.821 8.74876 2.625 8.9448 2.625 9.18636V10.0616C2.625 10.3033 2.821 10.4992 3.0625 10.4992H3.9375C4.179 10.4992 4.375 10.3033 4.375 10.0616V9.18636C4.375 8.94502 4.179 8.74876 3.9375 8.74876Z" fill="white"/></svg>
                <span>${nowYear}년 ${nowMonth}월 ${nowDate}일 ${week[now.getDay()]}요일</span>
            </div>
        </div>
      `);
                }

                try {
                    // add question
                    $(pelvicCongestionMessageArea).append(`
        <div class="message q">
            <div class="thumbnail"></div>
            <div class="item">
                <div class="txt">
                    <div class="answer"><span>${pelvicCongestionFAQData[index].q}</span></div>
                </div>
            </div>
        </div>
      `);

                    // move to added question height
                    pelvicCongestionMessageBoxScrollDown();

                    // add answer spinner
                    setTimeout(() => {
                        $(pelvicCongestionMessageArea).append(`
          <div class="message a">
              <div class="thumbnail"></div>
              <div class="item">
                  <span class="name">청맥병원</span>
                  <div class="txt lastItem">
                      <div class="spinner"><span></span><span></span><span></span></div>
                  </div>
              </div>
          </div>
        `);

                        // move to added question height
                        pelvicCongestionMessageBoxScrollDown();
                    }, 600);

                    // replace spinners with answers
                    setTimeout(() => {
                        $('.message .spinner').remove();

                        const answerText = pelvicCongestionFAQData[index].a;
                        let answerHtml = `<div class="answer"><span>${answerText}</span></div>`;

                        // check if the answer contains a link
                        const urlRegex = /(https?:\/\/[^\s]+)/g;
                        const match = answerText.match(urlRegex);
                        if (match) {
                            const url = match[0];
                            answerHtml = answerText.replace(url, `<a href="${url}" target="_blank">${url}</a>`);
                            answerHtml = `<div class="answer"><span>${answerHtml}</span></div>`;
                        }

                        $('.message .lastItem').append(answerHtml);
                    }, 2000);

                    // .lastITem class remove & preparing for additional question events
                    setTimeout(() => {
                        const lastItem = document.querySelector('.lastItem');
                        lastItem.classList.remove('lastItem');

                        pelvicCongestionMessageBoxScrollDown();

                        isFirstAddition = false;
                        isLoading = false;
                    }, 2010);

                    // question disabled
                    const selectedButtonRealIndex = index + 1;
                    $(`#pelvicCongestionFAQ .qNaList li:nth-child(${selectedButtonRealIndex})`).attr('onclick', '').attr("disabled", true);
                } catch (e) {
                    console.error(e);
                }
            }
        }

        const pelvicCongestionMessageBoxScrollDown = () => {
            if ( pelvicCongestionMessageArea ) {
                setTimeout(() => {
                    pelvicCongestionMessageArea.scrollTop = document.body.scrollHeight + 4;
                }, 100);
            }
        }
    </script>
    <!-- E -- 2025-08-25 수정: 골반울혈증후군 자주하는 질문 TOP 4 -->

    <!-- #10 -->
    <!-- S -- 2025-08-25 추가: 정계정맥류란? -->
    <style>
        #varicocele .twoChild { display: flex; gap: 80px; }
        #varicocele .twoChild > div { flex: 1; }

        @media screen and (max-width: 1140px) {
            #varicocele .twoChild { flex-direction: column; gap: 36px; overflow: hidden; }
        }
    </style>
    <section id="varicocele">
        <div class="content">
            <div class="mainTitle anime_maintitle">
                <div class="titleBox">
                    <div class="title">
                        <h1>정계정맥류란?</h1>
                    </div>
                    <p>고환 상부 정맥의 판막이 망가져 혈액이 역류하여 혈관이 비정상적으로 늘어나 발생하는 질환</p>
                </div>
            </div>
            <div class="description anime_maintitle">
                <div class="inner">
                    <div id="new-overview">
                        <div class="image">
                            <div>
                                <img class="left" src="https://cheongmac.blob.core.windows.net/medical/varicocele_01_01.png" alt="varicocele_01_01" />
                            </div>
                        </div>
                        <div class="content">
                            <h2>남성 인구 전체의 10~15%에게 나타나는 흔한 질병</h2>
                            <div class="division"></div>
                            <p>음낭 속 정맥에 피가 고이면서 혈관이 구불구불 늘어난 상태입니다.
                                주로 왼쪽 고환에 발생하고, 음낭의 묵직함, 불쾌감 통증 등의 증상이 나타나기도 하지만 대부분의 경우 특별한 자각 증상이 없는 경우가 많습니다.
                                시간이 지날수록 고환의 온도가 상승하고 정자 수 저하로 남성 불임의 원인이 될 수 있고, 혈류 장애로 인해 남성 호르몬 분비 및 성기능 저하에도 영향을 줄 수 있습니다.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-25 추가: 정계정맥류란? -->

    <!-- #11 -->
    <!-- S -- 2025-08-25 추가: 정계정맥류 증상 -->
    <section id="varicoceleSymptoms" class="symptom">
        <div class="content">
            <div class="mainTitle">
                <div class="title anime_maintitle">
                    <h1>정계정맥류 증상</h1>
                </div>
                <p class="anime_maintitle">초기에는 대부분 증상이 없지만, 진행되면 다음과 같은 증상이 나타날 수 있습니다.</p>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="items"></div>
                </div>
            </div>
        </div>
    </section>
    <script>
        const varicoceleSymptomsData = [
            {
                id: 1,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/varicocele_02_01.png",
                title: "고환 주위 불편함",
                desc: "고환이나 사타구니 쪽에 막연한 불편함"
            },
            {
                id: 2,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/varicocele_02_02.png",
                title: "음낭 묵직함",
                desc: "음낭이 묵직하고 불편한 느낌"
            },
            {
                id: 3,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/varicocele_02_03.png",
                title: "고환 통증",
                desc: "장시간 서 있거나 운동 후 더 심해짐"
            },
            {
                id: 4,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/varicocele_02_04.png",
                title: "음낭 혈관 돌출",
                desc: "음낭 피부로 혈관이 만져지거나 보임"
            },
            {
                id: 5,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/varicocele_02_05.png",
                title: "양쪽 고환 크기 차이",
                desc: "주로 좌측 고환이 작아짐"
            },
            {
                id: 6,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/varicocele_02_06.png",
                title: "음낭 쳐짐",
                desc: "음낭이 한쪽으로 늘어난 듯한 모양"
            },
        ]

        const varicoceleSymptomsContainer = document.querySelector('#varicoceleSymptoms .items');
        if ( varicoceleSymptomsContainer && varicoceleSymptomsData.length > 0 ) {
            varicoceleSymptomsData.forEach(symptom => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'item anime_maintitle';

                const imageDiv = document.createElement('div');
                imageDiv.className = 'image';
                imageDiv.style.background = `url(${symptom.imageUrl}) no-repeat center center/cover`;

                const titleSpan = document.createElement('span');
                titleSpan.className = 'itemTitle';
                titleSpan.textContent = symptom.title;

                const descSpan = document.createElement('span');
                descSpan.className = 'itemDesc';
                descSpan.textContent = symptom.desc;

                itemDiv.appendChild(imageDiv);
                itemDiv.appendChild(titleSpan);
                itemDiv.appendChild(descSpan);

                varicoceleSymptomsContainer.appendChild(itemDiv);
            });
        }
    </script>
    <!-- E -- 2025-08-25 추가: 정계정맥류 증상 -->

    <!-- #12 -->
    <!-- S -- 2025-08-25 추가: 정계정맥류가 위험한 이유 -->
    <style>
        #varicoceleReason .contentLayout { display: flex; flex-direction: column; gap: 100px; }
        #varicoceleReason .contentLayout .contentChild { display: flex; align-items: center; gap: 132px; }
        #varicoceleReason .contentLayout .contentChild:nth-of-type(even) { flex-direction: row-reverse; }
        #varicoceleReason .contentLayout .contentChild > div { flex: 1; }
        #varicoceleReason .contentLayout .contentChild > div:last-of-type { display: flex; flex-direction: column; align-items: center; gap: 16px; }
        #varicoceleReason .contentLayout .contentChild > div .title { display: flex; align-items: center; gap: 10px; }
        #varicoceleReason .contentLayout .contentChild > div .title img { width: 56px; aspect-ratio: 1 / 1; }
        #varicoceleReason .contentLayout .contentChild > div .title h1 { font-weight: bold; font-size: 29px; color: #EF6134; }
        #varicoceleReason .contentLayout .contentChild > div p { text-align: center; }

        @media screen and (max-width: 1600px) {
            #varicoceleReason .contentLayout .contentChild > div .title h1 { font-size: 24px; }
        }

        @media screen and (max-width: 1140px) {
            #varicoceleReason .contentLayout { gap: 24px; }
            #varicoceleReason .contentLayout .contentChild { padding-bottom: 24px; flex-direction: column; gap: 16px; border-radius: 20px; background: #F9FAFD; box-shadow: 5px 5px 10px rgba(11, 6, 74, 0.1); overflow: hidden; }
            #varicoceleReason .contentLayout .contentChild:nth-of-type(even) { flex-direction: inherit; }
            #varicoceleReason .contentLayout .contentChild > div:last-of-type { padding: 0 24px; }
            #varicoceleReason .contentLayout .contentChild > div .title { flex-direction: column; gap: 16px; }
            #varicoceleReason .contentLayout .contentChild > div .title img { width: 36px; }
            #varicoceleReason .contentLayout .contentChild > div .title h1 { font-size: 18px; }
        }
    </style>
    <section id="varicoceleReason">
        <div class="content">
            <div class="mainTitle anime_maintitle">
                <div class="titleBox">
                    <div class="title">
                        <h1>정계정맥류가 위험한 이유</h1>
                    </div>
                    <p>정계정맥류는 단순한 정맥 확장이 아닙니다. 두 가지 측면에서 주의가 필요합니다.</p>
                </div>
            </div>
            <div class="description anime_maintitle">
                <div class="inner">
                    <div class="contentLayout">
                        <div class="contentChild">
                            <div>
                                <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_03_01.png" alt="varicocele_03_01" />
                            </div>
                            <div>
                                <div class="title">
                                    <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_03_03.png" alt="varicocele_03_03" />
                                    <h1>남성 누구에게나 생길 수 있는 질환</h1>
                                </div>
                                <p>정계정맥류는 청소년기부터 성인까지 특별한 위험 요인이 없어도 누구에게나 발생할 수 있습니다.
                                    청소년기에 발생하여 성인이 되어서 발견하는 경우가 대부분이고 신체적 구조 특징으로 좌측 음낭에서 주로 발생합니다.
                                    양쪽에서 발생하는 경우도 있습니다.</p>
                            </div>
                        </div>
                        <div class="contentChild">
                            <div>
                                <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_03_02.png" alt="varicocele_03_02" />
                            </div>
                            <div>
                                <div class="title">
                                    <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_03_04.png" alt="varicocele_03_04" />
                                    <h1>남성 난임의 주요 원인</h1>
                                </div>
                                <p>혈액이 고여 고환 온도를 상승시켜 정자 수를 감소시키고 정자 운동성을 저하합니다.
                                    실제 남성 난임 환자의 약 30~40%에서 정계정맥류가 발견되기도 하며, 정계정맥류를 치료 후 정액 수치가 호전되어 임신율이 개선될 수 있습니다.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-25 추가: 정계정맥류가 위험한 이유 -->

    <!-- #13 -->
    <!-- S -- 2025-08-25 추가: 정계정맥류 진단 -->
    <section class="diagnosis">
        <div class="content">
            <div class="mainTitle">
                <div class="title anime_maintitle">
                    <h1>정계정맥류 진단</h1>
                </div>
                <p class="anime_maintitle">진단은 전문의 진찰과 초음파 검사, 혈관 CT를 통해서 문제 혈관을 찾습니다.</p>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="detail">
                        <div class="swiper diagnosisSwiperSlide">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="item anime_img">
                                        <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_04_01.png" alt="varicocele_04_01" />
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="item anime_img">
                                        <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_04_02.png" alt="varicocele_04_02" />
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="item anime_img">
                                        <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_04_03.png" alt="varicocele_04_03" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="addition">
                        <img src="https://cheongmac.blob.core.windows.net/medical/icon_checkCircle.png" alt="icon_checkCircle" />
                        <h1>정확한 진단만이 올바른 치료로 이어지고 재발 없는 치료의 결과로 나타납니다.</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-25 추가: 정계정맥류 진단 -->

    <!-- #14 -->
    <!-- S -- 2025-08-25 추가: 정계정맥류 치료법 -->
    <section class="treatment colorInvert">
        <div class="content">
            <div class="mainTitle">
                <div class="titleBox">
                    <div class="title anime_maintitle">
                        <h1>정계정맥류 치료법</h1>
                    </div>
                    <p class="anime_maintitle">울혈이 일어난 고환정맥의 혈류를 차단하여, 정상 정맥 경로를 통한 배출로 혈류를 회복시킵니다.   </p>
                </div>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="infoBox anime_maintitle">
                        <div class="titleBox">
                            <div class="symbolBox">
                                <img src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_04_01.svg" />
                            </div>
                            <div class="main">
                                <span>코일 색전술</span>
                            </div>
                            <div class="sub">
                                <span>〔coil embolization〕</span>
                            </div>
                        </div>

                        <div class="descBox"><span>오른쪽 팔을 통해 카테터를 삽입하여 역류하는 정맥에 백금 코일을 이용해 혈류를 차단하는 시술</span></div>

                        <div class="imageBox">
                            <div class="imageBoxLayout">
                                <div>
                                    <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_05_01.png" />
                                </div>
                                <ul>
                                    <li>
                                        <span>1</span>
                                        <span>오른쪽 팔을 통해 카테터를 삽입 후 상행대정맥으로 진입</span>
                                    </li>
                                    <li>
                                        <span>2</span>
                                        <span>상행대정맥을 통해 신장정맥, 고환정맥을 통과</span>
                                    </li>
                                    <li>
                                        <span>3</span>
                                        <span>역류 부위와 정맥류 부위를 조영술로 확인</span>
                                    </li>
                                    <li>
                                        <span>4</span>
                                        <span>역류하는 정맥에 코일 삽입하여 비정상 혈류를 차단</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="mobileImageBox anime_maintitle">
                        <div class="mobileImageBoxLayout">
                            <div>
                                <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_05_01.png" />
                            </div>
                            <ul>
                                <li>
                                    <span>1</span>
                                    <span>오른쪽 팔을 통해 카테터를 삽입 후 상행대정맥으로 진입</span>
                                </li>
                                <li>
                                    <span>2</span>
                                    <span>상행대정맥을 통해 신장정맥, 고환정맥을 통과</span>
                                </li>
                                <li>
                                    <span>3</span>
                                    <span>역류 부위와 정맥류 부위를 조영술로 확인</span>
                                </li>
                                <li>
                                    <span>4</span>
                                    <span>역류하는 정맥에 코일 삽입하여 비정상 혈류를 차단</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-25 추가: 정계정맥류 치료법 -->

    <!-- #15 -->
    <!-- S -- 2025-08-25 추가: 청맥의 색전술 치료 -->
    <section class="slogan pelvicSlogan">
        <div class="messageBox">
            <h1 class="anime_maintitle">청맥의 색전술 치료</h1>
            <p class="anime_maintitle">절개를 통한 직접 수술 없이 혈관 내로 접근하는 최소침습적 치료입니다.</p>
        </div>

        <div class="items">
            <div class="item anime_maintitle">
                <div class="icon">
                    <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_05_01.svg" alt="pelvicCongestion_05_01" />
                </div>
                <div class="desc">
                    <span>시술시간</span>
                    <span>약 20~30분</span>
                </div>
            </div>
            <div class="item anime_maintitle">
                <div class="icon">
                    <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_05_02.svg" alt="pelvicCongestion_05_02" />
                </div>
                <div class="desc">
                    <span>전신마취</span>
                    <span>필요 없음</span>
                </div>
            </div>
            <div class="item anime_maintitle">
                <div class="icon">
                    <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_05_03.svg" alt="pelvicCongestion_05_03" />
                </div>
                <div class="desc">
                    <span>절개 없는</span>
                    <span>무통증 시술</span>
                </div>
            </div>
            <div class="item anime_maintitle">
                <div class="icon">
                    <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_05_04.svg" alt="pelvicCongestion_05_04" />
                </div>
                <div class="desc">
                    <span>시술 후</span>
                    <span>빠른 일상 복귀</span>
                </div>
            </div>
        </div>

        <div class="blend"></div>
        <div class="bg jeon"></div>
    </section>
    <!-- E -- 2025-08-25 추가: 청맥의 색전술 치료 -->

    <!-- #16 -->
    <!-- S -- 2025-08-25 추가: 청맥의 원데이 치료 (제거 결정으로 display: hidden 처리) -->
    <section style="display: none;" class="vascularOneDayTreatment vascularOneDayTreatment2">
        <div class="content">
            <div class="mainTitle">
                <div class="titleBox">
                    <div class="title anime_maintitle">
                        <h1>청맥의 원데이 치료</h1>
                    </div>
                    <p class="anime_maintitle">검사와 시술, 수술까지 해결하는 시스템으로 하루에 안전하고 편안한 치료가 가능합니다.</p>
                </div>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="swiper vascularOneDayTreatmentSlide2">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide item _1 active anime_img" data-index="1">
                                <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_07_01.png" alt="varicocele_07_01" />
                            </div>
                            <div class="swiper-slide item _2 anime_img" data-index="2">
                                <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_07_02.png" alt="varicocele_07_02" />
                            </div>
                            <div class="swiper-slide item _3 anime_img" data-index="3">
                                <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_07_03.png" alt="varicocele_07_03" />
                            </div>
                            <div class="swiper-slide item _4 anime_img" data-index="4">
                                <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_07_04.png" alt="varicocele_07_04" />
                            </div>
                        </div>
                    </div>
                    <div class="method">
                        <div class="item _1 active anime_maintitle">
                            <span class="title">1. 상 담</span>
                            <span class="line"></span>
                            <span class="desc">전문의 1대1 상담을 통해 연령, 성별, 가족력, 증상 등을 고려하여 맞춤형 검사 계획이 이루어 집니다.</span>
                        </div>
                        <div class="item _2 anime_maintitle">
                            <span class="title">2. 검 사</span>
                            <span class="line"></span>
                            <span class="desc">기초검사 및  혈액검사, 초음파 검사로  주요 병변을 파악하고 검사결과에 따라 정밀검사를 진행합니다.</span>
                        </div>
                        <div class="item _3 anime_maintitle">
                            <span class="title">3. 시 술</span>
                            <span class="line"></span>
                            <span class="desc">골반 내 혈관 조영술을 이용해 확진과 동시에 치료가 가능하여 색전술로 역류되는 정맥을 차단합니다.</span>
                        </div>
                        <div class="item _4 anime_maintitle">
                            <span class="title">4. 관 리</span>
                            <span class="line"></span>
                            <span class="desc">당일 퇴원 후 지속적인 추적 관리 통한 정기 검진 시스템을 구축하여 환자의 안전한 일상을 보장합니다.</span>
                        </div>
                    </div>
                    <div class="innerContents">
                        <ul class="steps anime_maintitle">
                            <li class="item _1 active" data-index="1">
                                <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_06_05.svg" alt="pelvicCongestion_06_05" />
                                <h2>상담</h2>
                                <span class="checkIcon"></span>
                            </li>
                            <li class="item _2" data-index="2">
                                <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_06_06.svg" alt="pelvicCongestion_06_06" />
                                <h2>검사</h2>
                                <span class="checkIcon"></span>
                            </li>
                            <li class="item _3" data-index="3">
                                <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_06_07.svg" alt="pelvicCongestion_06_07" />
                                <h2>시술</h2>
                                <span class="checkIcon"></span>
                            </li>
                            <li class="item _4" data-index="4">
                                <img class="icon" src="https://cheongmac.blob.core.windows.net/medical/pelvicCongestion_06_08.svg" alt="pelvicCongestion_06_08" />
                                <h2>관리</h2>
                                <span class="checkIcon"></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-25 추가: 청맥의 원데이 치료 (제거 결정으로 display: hidden 처리) -->

    <!-- #17 -->
    <!-- S -- 2025-08-25 추가: 정계정맥류 자주하는 질문 TOP 4 -->
    <section id="varicoceleFAQ" class="qNa type_2">
        <div class="content">
            <div class="mainTitle">
                <div class="titleBox alignCenter anime_maintitle">
                    <h1>자주하는 질문 TOP 4</h1>
                </div>
                <p class="anime_maintitle">정계정맥류와 관련해 궁금하고 걱정되는 고민들</p>
            </div>
        </div>
        <div class="detail anime_maintitle">
            <div class="description">
                <div class="content">
                    <div class="column">
                        <div class="mobileDevice">
                            <div class="statusBar">
                                <span class="time"></span>
                                <div class="icons">
                                    <svg width="18" height="14" viewBox="0 0 18 14">
                                        <rect y="9" width="3" height="5" rx="0.8"/>
                                        <rect x="4.7998" y="6" width="3" height="8" rx="0.8"/>
                                        <rect x="9.6001" y="3" width="3" height="11" rx="0.8"/>
                                        <rect x="14.3999" width="3" height="14" rx="0.8"/>
                                    </svg>
                                    <svg width="18" height="14" viewBox="0 0 18 14">
                                        <path d="M11.1428 11.6998C11.1428 11.9644 11.0907 12.2263 10.9893 12.4707C10.8879 12.715 10.7393 12.9371 10.552 13.1241C10.3647 13.3112 10.1423 13.4595 9.89755 13.5608C9.65281 13.662 9.39051 13.7141 9.12561 13.7141C8.59163 13.7126 8.08006 13.4997 7.70302 13.1221C7.32599 12.7445 7.11426 12.233 7.11426 11.6998C7.11426 11.1666 7.32599 10.6551 7.70302 10.2776C8.08006 9.89998 8.59163 9.6871 9.12561 9.68555C9.66061 9.68555 10.1737 9.89777 10.552 10.2755C10.9303 10.6533 11.1428 11.1656 11.1428 11.6998V11.6998Z"/>
                                        <path d="M12.5974 9.01441C12.2712 9.01225 11.9588 8.88294 11.7269 8.65409C11.3417 8.26832 10.884 7.96221 10.3799 7.75334C9.87587 7.54447 9.33541 7.43693 8.78959 7.43693C8.24376 7.43693 7.70331 7.54447 7.19924 7.75334C6.69518 7.96221 6.23742 8.26832 5.85227 8.65409C5.73841 8.76787 5.60318 8.85812 5.45431 8.9197C5.30544 8.98128 5.14588 9.01297 4.98472 9.01297C4.82355 9.01297 4.66395 8.98128 4.51508 8.9197C4.36622 8.85812 4.23099 8.76787 4.11713 8.65409C3.88641 8.42372 3.75684 8.11138 3.75684 7.78575C3.75684 7.46012 3.88641 7.14782 4.11713 6.91744C4.72989 6.30421 5.45814 5.81784 6.26002 5.48634C7.06189 5.15485 7.92157 4.98476 8.78959 4.98585C9.65855 4.98431 10.5193 5.15416 11.3222 5.48566C12.1251 5.81715 12.8543 6.30376 13.468 6.91744C13.6987 7.14782 13.8283 7.46012 13.8283 7.78575C13.8283 8.11138 13.6987 8.42372 13.468 8.65409C13.2361 8.88294 12.9236 9.01225 12.5974 9.01441Z"/>
                                        <path d="M15.9366 5.657C15.7716 5.6572 15.6082 5.62528 15.4558 5.56306C15.3034 5.50085 15.165 5.40955 15.0486 5.29447C13.3884 3.66474 11.1387 2.74949 8.79331 2.74949C6.44789 2.74949 4.19827 3.66474 2.53802 5.29447C2.30242 5.526 1.98301 5.65606 1.64999 5.65606C1.31698 5.65606 0.997589 5.526 0.761989 5.29447C0.52993 5.0622 0.399902 4.74958 0.399902 4.4239C0.399902 4.09822 0.52993 3.78556 0.761989 3.55329C2.89241 1.46087 5.77983 0.285645 8.79029 0.285645C11.8007 0.285645 14.6882 1.46087 16.8186 3.55329C16.9349 3.66755 17.0273 3.80325 17.0902 3.95263C17.1532 4.10202 17.1856 4.26218 17.1856 4.4239C17.1856 4.58562 17.1532 4.74575 17.0902 4.89513C17.0273 5.04452 16.9349 5.18022 16.8186 5.29447C16.7044 5.41073 16.5673 5.50287 16.4156 5.5652C16.264 5.62753 16.101 5.65877 15.9366 5.657V5.657Z"/>
                                    </svg>
                                    <svg width="25" height="10" viewBox="0 0 25 10">
                                        <path d="M21.2019 9.36431H1.32634C1.17653 9.36431 1.02821 9.33474 0.889804 9.27725C0.751396 9.21977 0.625624 9.1355 0.519691 9.02928C0.413758 8.92307 0.329709 8.79696 0.272378 8.65819C0.215048 8.51941 0.185547 8.3707 0.185547 8.22049V1.77957C0.185547 1.62936 0.215048 1.48061 0.272378 1.34183C0.329709 1.20306 0.413758 1.07699 0.519691 0.970773C0.625624 0.864559 0.751396 0.780287 0.889804 0.722804C1.02821 0.665321 1.17653 0.635742 1.32634 0.635742H21.2019C21.5045 0.635742 21.7946 0.756264 22.0085 0.970773C22.2225 1.18528 22.3427 1.4762 22.3427 1.77957V8.22049C22.3427 8.52385 22.2225 8.81477 22.0085 9.02928C21.7946 9.24379 21.5045 9.36431 21.2019 9.36431Z"/>
                                        <path d="M23.116 2.6499H23.0142V7.3499H23.116C23.4451 7.3499 23.7608 7.17836 23.9935 6.87302C24.2263 6.56769 24.357 6.15357 24.357 5.72176V4.27168C24.3557 3.84097 24.2244 3.42849 23.9918 3.12453C23.7592 2.82057 23.4443 2.6499 23.116 2.6499V2.6499Z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="menuBar">
                                <div class="chevronLeft">
                                    <svg width="8" height="14" viewBox="0 0 8 14">
                                        <path d="M6.96852 0.165954L0.1858 6.57785C0.0666717 6.69047 0 6.84152 0 6.99879C0 7.15607 0.0666717 7.30712 0.1858 7.41974L6.96852 13.834C7.02401 13.8866 7.09036 13.9283 7.16364 13.9568C7.23693 13.9853 7.31567 14 7.39522 14C7.47477 14 7.55351 13.9853 7.62679 13.9568C7.70008 13.9283 7.76643 13.8866 7.82192 13.834C7.93609 13.7263 8 13.5818 8 13.4312C8 13.2806 7.93609 13.136 7.82192 13.0283L1.44365 6.99879L7.82192 0.970456C7.93569 0.862805 7.99936 0.718474 7.99936 0.568205C7.99936 0.417937 7.93569 0.273606 7.82192 0.165954C7.76643 0.113434 7.70008 0.0716909 7.62679 0.0431879C7.55351 0.0146849 7.47477 0 7.39522 0C7.31567 0 7.23693 0.0146849 7.16364 0.0431879C7.09036 0.0716909 7.02401 0.113434 6.96852 0.165954Z" />
                                    </svg>
                                </div>
                                <div class="interlocutor">
                                    <a href='tel:051-804-1119'>
                                        <h1>부산 청맥병원</h1>
                                        <p>
                                            <span>051-804-1119</span>
                                            <svg width="6" height="6" viewBox="0 0 6 6">
                                                <path d="M2.75297 5.12055C2.7805 5.16053 2.81733 5.19322 2.86029 5.2158C2.90325 5.23838 2.95106 5.25017 2.99959 5.25017C3.04813 5.25017 3.09594 5.23838 3.1389 5.2158C3.18186 5.19322 3.21869 5.16053 3.24621 5.12055L5.94642 1.22025C5.97768 1.17526 5.99601 1.12257 5.99942 1.0679C6.00283 1.01323 5.99119 0.958665 5.96577 0.910142C5.94035 0.86162 5.90212 0.820992 5.85523 0.792673C5.80834 0.764353 5.75458 0.749426 5.6998 0.749512H0.299382C0.244731 0.749738 0.191175 0.764857 0.144474 0.793244C0.0977731 0.821631 0.059694 0.862212 0.0343318 0.910623C0.00896956 0.959033 -0.00271616 1.01344 0.000531281 1.068C0.00377872 1.12255 0.0218365 1.17519 0.0527626 1.22025L2.75297 5.12055Z" fill="#555B62"/>
                                            </svg>
                                        </p>
                                    </a>
                                </div>
                                <div class="menus">
                                    <svg width="14" height="14" viewBox="0 0 14 14">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.1812 5.72678C10.1812 6.31174 10.0659 6.89097 9.84209 7.4314C9.61824 7.97183 9.29013 8.46288 8.8765 8.8765C8.46288 9.29013 7.97183 9.61824 7.4314 9.84209C6.89097 10.0659 6.31174 10.1812 5.72678 10.1812C5.14183 10.1812 4.5626 10.0659 4.02217 9.84209C3.48174 9.61824 2.99069 9.29013 2.57706 8.8765C2.16344 8.46288 1.83533 7.97183 1.61147 7.4314C1.38762 6.89097 1.27241 6.31174 1.27241 5.72678C1.27241 4.54541 1.74171 3.41242 2.57706 2.57706C3.41242 1.74171 4.54541 1.27241 5.72678 1.27241C6.90816 1.27241 8.04115 1.74171 8.8765 2.57706C9.71186 3.41242 10.1812 4.54541 10.1812 5.72678ZM9.30174 10.2015C8.15813 11.1152 6.7081 11.5562 5.24944 11.4342C3.79079 11.3121 2.43424 10.6361 1.45839 9.54513C0.48255 8.45412 -0.0385124 7.03088 0.00222008 5.56769C0.0429526 4.1045 0.642388 2.71245 1.67742 1.67742C2.71245 0.642388 4.1045 0.0429526 5.56769 0.00222008C7.03088 -0.0385124 8.45412 0.48255 9.54513 1.45839C10.6361 2.43424 11.3121 3.79079 11.4342 5.24944C11.5562 6.7081 11.1152 8.15813 10.2015 9.30174L13.8134 12.9123C13.8726 12.9715 13.9195 13.0417 13.9515 13.119C13.9835 13.1963 14 13.2792 14 13.3629C14 13.4465 13.9835 13.5294 13.9515 13.6067C13.9195 13.684 13.8726 13.7542 13.8134 13.8134C13.7542 13.8726 13.684 13.9195 13.6067 13.9515C13.5294 13.9835 13.4465 14 13.3629 14C13.2792 14 13.1963 13.9835 13.119 13.9515C13.0417 13.9195 12.9715 13.8726 12.9123 13.8134L9.30301 10.2015H9.30174Z" />
                                    </svg>
                                    <svg width="14" height="13" viewBox="0 0 14 13">
                                        <path d="M0 0H14V1.27556H0V0ZM0 5.74H14V7.01556H0V5.74ZM0 11.48H14V12.7556H0V11.48Z" />
                                    </svg>
                                </div>
                            </div>
                            <div id="varicoceleMessageArea" class="messageArea">
                                <div class="message a">
                                    <div class="thumbnail"></div>
                                    <div class="item">
                                        <span class="name">청맥병원</span>
                                        <div class="txt">
                                            <div class="spinner init"><span></span><span></span><span></span></div>
                                            <div class="initAnswer">
                                                <img src="https://cheongmac.blob.core.windows.net/medical/varicocele_08_01.png" alt="varicocele_08_01" />
                                                <p>안녕하세요 청맥병원입니다.
                                                    그동안 정계정맥류에 대해 궁금하셨던 부분들을 시원하게 풀어드릴께요!

                                                    아래에 자주 묻는 질문들을 클릭하셔서 정계정맥류에 대한 오해와 진실을 알아보세요.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <ul class="qNaList varicoceleFAQList m"></ul>
                        </div>
                    </div>
                    <div class="column">
                        <ul class="qNaList varicoceleFAQList pc man"></ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        const varicoceleFAQData = [
            {
                "id": 0,
                "q": "1. 정계정맥류는 꼭 치료해야 하나요?",
                "a": "모든 정계정맥류가 수술이 필요한 것은 아닙니다.\n정계정맥류는 증상이 없는 경우가 많고, 단순히 음낭 혈관이 늘어나 있는 상태만으로는 반드시 수술을 권하지 않습니다.\n하지만 아래와 같은 경우에는 수술적 치료가 필요할 수 있습니다.\n● 음낭 불편감이나 통증이 지속될 때\n● 정액 검사에서 정자 수, 운동성 등 이상 소견이 있을 때\n● 고환 크기 감소가 관찰될 때 (특히 청소년)\n● 난임 검사 중 정계정맥류가 주요 원인으로 판단될 때\n이런 경우에는 전문의 진찰과 검사를 통해 개별 상태에 맞는 치료 방침을 결정하는 것이 중요합니다."
            },
            {
                "id": 1,
                "q": "2. 치료하면 임신이 가능해지나요?",
                "a": "정계정맥류 색전술은 고환의 정상적인 혈액순환을 만들어주기 때문에 정자 수와 운동성을 개선하여 임신 가능성을 높이는 데 도움이 됩니다.\n실제로 남성 난임 환자 중 정계정맥류가 원인인 경우, 수술 후 일정 기간 내에 정액 검사 수치가 좋아지고 자연 임신율이 상승하는 사례가 많습니다.\n하지만 임신은 남성 요인뿐 아니라 여성 측 요인, 부부의 나이 등 다양한 요소가 복합적으로 작용하므로 부부가 함께 상담을 받고 종합적으로 평가하는 것이 필요합니다."
            },
            {
                "id": 2,
                "q": "3. 청소년기 정계정맥류도 치료가 필요한가요?",
                "a": "청소년기 정계정맥류는 특히 주의 깊게 관찰해야 합니다. 이 시기는 고환이 성장하고 성기능이 발달하는 시기이기 때문에 정계정맥류가 고환 크기 감소나 기능 저하를 유발할 가능성이 있기 때문입니다.\n한쪽 고환이 작거나 성장 속도가 느린 경우 운동 후 음낭 통증이나 불편감이 지속되는 경우 이러한 상황에서는 조기 치료가 권장됩니다.\n청소년기에는 정기적인 초음파 검사와 진찰로 경과를 관찰하는 것도 중요합니다."
            },
            {
                "id": 3,
                "q": "4. 색전술 이후 주의해야 하는 사항은 무엇인가요?",
                "a": "정계정맥류 색전술은 절개가 필요 없는 비수술적 치료로 회복이 빠른 편이지만, 시술 후 몇 가지 주의 사항을 지키는 것이 중요합니다.\n✅ 시술 당일에는 과격한 활동을 피하고 충분히 휴식\n시술 부위(사타구니, 팔꿈치 등 혈관 삽입 부위)를 24시간 정도 무리하지 않도록 합니다.\n✅ 48시간 정도는 심한 운동, 무거운 물건 들기, 성생활은 피하기\n혈관 내 색전재가 안정적으로 자리 잡을 수 있도록 도와줍니다.\n✅ 삽입 부위에 멍이나 약간의 불편감은 자연스러운 현상\n통증이 심하거나 부종, 열감, 출혈이 나타나면 병원에 바로 연락해야 합니다.\n✅ 정기 추적 검사 (초음파 등) 필수\n색전술 후 정계정맥류가 잘 차단되었는지, 재발 여부를 확인하기 위해 전문의의 진료를 받으셔야 합니다.\n⚠ 금연, 체중 관리, 무리한 복압 상승(심한 기침, 변비) 방지도 도움이 됩니다."
            },
        ];

        const varicoceleFAQ = document.querySelector('#varicoceleFAQ');
        const varicoceleFAQList = document.querySelectorAll('.varicoceleFAQList');
        if ( varicoceleFAQList && varicoceleFAQData ) {
            varicoceleFAQList.forEach((faqList) => {
                varicoceleFAQData.forEach((e) => {
                    const newLi = document.createElement('li');
                    const newLip = document.createElement('p');
                    newLi.setAttribute("onclick", `varicoceleMessageAdd(${e.id})`);
                    newLip.innerText =  e.q;
                    newLi.appendChild(newLip);
                    faqList.appendChild(newLi);
                });
            });
        }

        const varicoceleMessageArea = document.querySelector('#varicoceleMessageArea');

        const varicoceleMessageAdd = (index) => {
            if (varicoceleMessageArea) {
                // prevent duplicate mouse clicks
                if (isLoading) {
                    return;
                }
                isLoading = true;

                // first question check
                if (isFirstAddition) {
                    $(varicoceleMessageArea).append(`
        <div class="date">
            <div class="info">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M13.125 1.30973L9.62194 1.30974V0.437603C9.62194 0.195827 9.42616 0 9.18444 0C8.94272 0 8.74694 0.195827 8.74694 0.437603V1.30953H5.24694V0.437603C5.24694 0.195827 5.05116 0 4.80944 0C4.56772 0 4.37194 0.195827 4.37194 0.437603V1.30953H0.875C0.391781 1.30953 0 1.7014 0 2.18473V13.1248C0 13.6081 0.391781 14 0.875 14H13.125C13.6082 14 14 13.6081 14 13.1248V2.18473C14 1.7016 13.6082 1.30973 13.125 1.30973V1.30973ZM13.125 13.1248H0.875V2.18473H4.37194V2.62562C4.37194 2.86738 4.56772 3.06322 4.80944 3.06322C5.05116 3.06322 5.24694 2.86738 5.24694 2.62562V2.18495H8.74694V2.62583C8.74694 2.86761 8.94272 3.06344 9.18444 3.06344C9.42616 3.06344 9.62194 2.86761 9.62194 2.62583V2.18495H13.125V13.1248ZM10.0625 6.99856H10.9375C11.179 6.99856 11.375 6.80252 11.375 6.56096V5.68576C11.375 5.4442 11.179 5.24815 10.9375 5.24815H10.0625C9.821 5.24815 9.625 5.4442 9.625 5.68576V6.56096C9.625 6.80252 9.821 6.99856 10.0625 6.99856ZM10.0625 10.4992H10.9375C11.179 10.4992 11.375 10.3033 11.375 10.0616V9.18636C11.375 8.9448 11.179 8.74876 10.9375 8.74876H10.0625C9.821 8.74876 9.625 8.9448 9.625 9.18636V10.0616C9.625 10.3036 9.821 10.4992 10.0625 10.4992ZM7.4375 8.74876H6.5625C6.321 8.74876 6.125 8.9448 6.125 9.18636V10.0616C6.125 10.3033 6.321 10.4992 6.5625 10.4992H7.4375C7.679 10.4992 7.875 10.3033 7.875 10.0616V9.18636C7.875 8.94502 7.679 8.74876 7.4375 8.74876ZM7.4375 5.24815H6.5625C6.321 5.24815 6.125 5.4442 6.125 5.68576V6.56096C6.125 6.80252 6.321 6.99856 6.5625 6.99856H7.4375C7.679 6.99856 7.875 6.80252 7.875 6.56096V5.68576C7.875 5.44398 7.679 5.24815 7.4375 5.24815ZM3.9375 5.24815H3.0625C2.821 5.24815 2.625 5.4442 2.625 5.68576V6.56096C2.625 6.80252 2.821 6.99856 3.0625 6.99856H3.9375C4.179 6.99856 4.375 6.80252 4.375 6.56096V5.68576C4.375 5.44398 4.179 5.24815 3.9375 5.24815ZM3.9375 8.74876H3.0625C2.821 8.74876 2.625 8.9448 2.625 9.18636V10.0616C2.625 10.3033 2.821 10.4992 3.0625 10.4992H3.9375C4.179 10.4992 4.375 10.3033 4.375 10.0616V9.18636C4.375 8.94502 4.179 8.74876 3.9375 8.74876Z" fill="white"/></svg>
                <span>${nowYear}년 ${nowMonth}월 ${nowDate}일 ${week[now.getDay()]}요일</span>
            </div>
        </div>
      `);
                }

                try {
                    // add question
                    $(varicoceleMessageArea).append(`
        <div class="message q">
            <div class="thumbnail"></div>
            <div class="item">
                <div class="txt">
                    <div class="answer"><span>${varicoceleFAQData[index].q}</span></div>
                </div>
            </div>
        </div>
      `);

                    // move to added question height
                    varicoceleMessageBoxScrollDown();

                    // add answer spinner
                    setTimeout(() => {
                        $(varicoceleMessageArea).append(`
          <div class="message a">
              <div class="thumbnail"></div>
              <div class="item">
                  <span class="name">청맥병원</span>
                  <div class="txt lastItem">
                      <div class="spinner"><span></span><span></span><span></span></div>
                  </div>
              </div>
          </div>
        `);

                        // move to added question height
                        varicoceleMessageBoxScrollDown();
                    }, 600);

                    // replace spinners with answers
                    setTimeout(() => {
                        $('.message .spinner').remove();

                        const answerText = varicoceleFAQData[index].a;
                        let answerHtml = `<div class="answer"><span>${answerText}</span></div>`;

                        // check if the answer contains a link
                        const urlRegex = /(https?:\/\/[^\s]+)/g;
                        const match = answerText.match(urlRegex);
                        if (match) {
                            const url = match[0];
                            answerHtml = answerText.replace(url, `<a href="${url}" target="_blank">${url}</a>`);
                            answerHtml = `<div class="answer"><span>${answerHtml}</span></div>`;
                        }

                        $('.message .lastItem').append(answerHtml);
                    }, 2000);

                    // .lastITem class remove & preparing for additional question events
                    setTimeout(() => {
                        const lastItem = document.querySelector('.lastItem');
                        lastItem.classList.remove('lastItem');

                        varicoceleMessageBoxScrollDown();

                        isFirstAddition = false;
                        isLoading = false;
                    }, 2010);

                    // question disabled
                    const selectedButtonRealIndex = index + 1;
                    $(`#varicoceleFAQ .qNaList li:nth-child(${selectedButtonRealIndex})`).attr('onclick', '').attr("disabled", true);
                } catch (e) {
                    console.error(e);
                }
            }
        }

        const varicoceleMessageBoxScrollDown = () => {
            if ( varicoceleMessageArea ) {
                setTimeout(() => {
                    varicoceleMessageArea.scrollTop = document.body.scrollHeight + 4;
                }, 100);
            }
        }
    </script>
    <!-- E -- 2025-08-25 추가: 정계정맥류 자주하는 질문 TOP 4 -->

    <!-- #18 -->
    <!-- S -- 2025-08-26 추가: 메이터너증후군이란? -->
    <style>
        #mayThurner .twoChild { display: flex; gap: 80px; }
        #mayThurner .twoChild > div { flex: 1; }

        @media screen and (max-width: 1140px) {
            #mayThurner .twoChild { flex-direction: column; gap: 36px; overflow: hidden; }
        }
    </style>
    <section id="mayThurner">
        <div class="content">
            <div class="mainTitle anime_maintitle">
                <div class="titleBox">
                    <div class="title">
                        <h1>메이터너증후군이란?</h1>
                    </div>
                    <p>출산 경험이 있는 여성과 중장년층에서 비교적 흔히 발견되는 혈관 압박 증후군 중 하나</p>
                </div>
            </div>
            <div class="description anime_maintitle">
                <div class="inner">
                    <div id="new-overview">
                        <div class="image">
                            <div>
                                <img class="left" src="https://cheongmac.blob.core.windows.net/medical/mayThurner_01_01.png" alt="mayThurner_01_01" />
                            </div>
                        </div>
                        <div class="content">
                            <h2>배꼽 아래 하복부의 해부학적 문제로 발생하는 질환</h2>
                            <div class="division"></div>
                            <p>하지정맥류의 다리 부종, 통증, 튀어나온 혈관 등의 증상과 유사해 하지정맥류로 혼동되는 질환입니다.
                                왼쪽 다리의 “좌측 장골정맥”이  “우측 장골동맥”에 눌리면서 심장으로 돌아가는 혈류가 방해받는 질환입니다.
                                왼쪽 다리의 혈액순환이 원활하지 않게 되고, 다리 부종, 통증, 경련 등을 일으킬 수 있습니다.
                                심한 경우 혈액 순환이 저하되어 혈전(피떡)이 발생해 심부정맥혈전증(DVT) 원인이 되기도 합니다.
                                하지정맥류와 치료법이 전혀 다르므로 반드시 정확한 진단이 필요합니다.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-26 추가: 메이터너증후군이란? -->

    <!-- #19 -->
    <!-- S -- 2025-08-26 추가: 메이터너증후군 증상 -->
    <section id="mayThurnerSymptoms" class="symptom">
        <div class="content">
            <div class="mainTitle">
                <div class="title anime_maintitle">
                    <h1>메이터너증후군 증상</h1>
                </div>
                <p class="anime_maintitle">초기 메이터너증후군은 증상이 경미해 알아차리기 어려운 경우도 많으나, 시간이 지나면서 다양한 증상이 나타납니다.</p>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="items fourColumns"></div>
                </div>
            </div>
        </div>
    </section>
    <script>
        const mayThurnerSymptomsData = [
            {
                id: 1,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/mayThurner_02_01.png",
                title: "다리 부종",
                desc: "한쪽(주로 왼쪽) 다리 부종"
            },
            {
                id: 2,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/mayThurner_02_02.png",
                title: "하지정맥류 유사 증상",
                desc: "다리 저림, 통증, 혈관 돌출"
            },
            {
                id: 3,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/mayThurner_02_03.png",
                title: "피부색 변화",
                desc: "다리 피부가 검푸르게 변함"
            },
            {
                id: 4,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/mayThurner_02_04.png",
                title: "열감, 미열 동반",
                desc: "혈전 발생 시 나타남"
            },
        ]

        const mayThurnerSymptomsContainer = document.querySelector('#mayThurnerSymptoms .items');
        if ( mayThurnerSymptomsContainer && mayThurnerSymptomsData.length > 0 ) {
            mayThurnerSymptomsData.forEach(symptom => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'item anime_maintitle';

                const imageDiv = document.createElement('div');
                imageDiv.className = 'image';
                imageDiv.style.background = `url(${symptom.imageUrl}) no-repeat center center/cover`;

                const titleSpan = document.createElement('span');
                titleSpan.className = 'itemTitle';
                titleSpan.textContent = symptom.title;

                const descSpan = document.createElement('span');
                descSpan.className = 'itemDesc';
                descSpan.textContent = symptom.desc;

                itemDiv.appendChild(imageDiv);
                itemDiv.appendChild(titleSpan);
                itemDiv.appendChild(descSpan);

                mayThurnerSymptomsContainer.appendChild(itemDiv);
            });
        }
    </script>
    <!-- E -- 2025-08-26 추가: 메이터너증후군 증상 -->

    <!-- #20 -->
    <!-- S -- 2025-08-26 추가: 메이터너증후군과 하지정맥류의 차이점 -->
    <style>
        .differentNutcrackerAndVaricoseVeins .desktopLayout { display: block; }
        .differentNutcrackerAndVaricoseVeins .mobileLayout { display: none; }

        @media screen and (max-width: 1140px) {
            .differentNutcrackerAndVaricoseVeins .desktopLayout { display: none; }
            .differentNutcrackerAndVaricoseVeins .mobileLayout { display: block; }
        }
    </style>
    <section class="differentNutcrackerAndVaricoseVeins">
        <div class="content">
            <div class="mainTitle anime_maintitle">
                <div class="titleBox">
                    <div class="title">
                        <h1>메이터너증후군과 하지정맥류의 차이점</h1>
                    </div>
                    <p class="anime_maintitle">메이터너증후군과 하지정맥류, 증상은 비슷해 보여도 원인과 치료 방법은 달라 충분한 이해가 필요합니다.</p>
                </div>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="desktopLayout anime_maintitle">
                        <img src="https://cheongmac.blob.core.windows.net/medical/mayThurner_03_01.png" alt="mayThurner_03_01" />
                    </div>

                    <div class="mobileLayout anime_maintitle">
                        <img src="https://cheongmac.blob.core.windows.net/medical/mayThurner_03_02.png" alt="mayThurner_03_02" />
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-26 추가: 메이터너증후군과 하지정맥류의 차이점 -->

    <!-- #21 -->
    <!-- S -- 2025-08-26 추가: 메이터너증후군 진단 -->
    <section class="diagnosis">
        <div class="content">
            <div class="mainTitle">
                <div class="title anime_maintitle">
                    <h1>메이터너증후군 진단</h1>
                </div>
                <p class="anime_maintitle">메이터너증후군은 환자의 증상과 검사 결과를 종합하여 전문의가 진단합니다.</p>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="detail">
                        <div class="swiper diagnosisSwiperSlide">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="item anime_img">
                                        <img src="https://cheongmac.blob.core.windows.net/medical/mayThurner_04_01.png" alt="mayThurner_04_01" />
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="item anime_img">
                                        <img src="https://cheongmac.blob.core.windows.net/medical/mayThurner_04_02.png" alt="mayThurner_04_02" />
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="item anime_img">
                                        <img src="https://cheongmac.blob.core.windows.net/medical/mayThurner_04_03.png" alt="mayThurner_04_03" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-26 추가: 메이터너증후군 진단 -->

    <!-- #22 -->
    <!-- S -- 2025-08-26 추가: 메이터너증후군 치료 -->
    <style></style>
    <style>
        .mayThurnerTreatment .contentLayout { display: flex; flex-direction: column; gap: 60px; }
        .mayThurnerTreatment .contentLayout .contentChild { display: flex; border: 1px solid #DDDDDD; }
        .mayThurnerTreatment .contentLayout .contentChild > div { flex: 1; background: #F1F2F6; }
        .mayThurnerTreatment .contentLayout .contentChild > div .title { height: 100%; padding: 60px; display: flex; flex-direction: column; justify-content: center; gap: 20px; }
        .mayThurnerTreatment .contentLayout .contentChild > div .title h4 { font-weight: bold; font-size: 34px; }

        @media screen and (max-width: 1140px) {
            .mayThurnerTreatment .contentLayout { gap: 32px; }
            .mayThurnerTreatment .contentLayout .contentChild { flex-direction: column-reverse; }
            .mayThurnerTreatment .contentLayout .contentChild > div .title { padding: 24px; gap: 16px; }
            .mayThurnerTreatment .contentLayout .contentChild > div .title h4 { font-size: 20px; }
        }
    </style>
    <section class="mayThurnerTreatment">
        <div class="content">
            <div class="mainTitle">
                <div class="title anime_maintitle">
                    <h1>메이터너증후군 치료</h1>
                </div>
                <p class="anime_maintitle">혈관외과 전문의 진단을 바탕으로 눌린 정맥의 혈류를 정상으로 만드는 치료입니다.</p>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="contentLayout">
                        <div class="contentChild anime_maintitle">
                            <div>
                                <div class="title">
                                    <h4>보존적 치료</h4>
                                    <p>증상이 경미하거나 혈전이 없는 경우 의료용 압박스타킹 착용, 체중 관리 등 생활 습관 개선 및 증상 관찰 권장</p>
                                </div>
                            </div>
                            <div>
                                <img src="https://cheongmac.blob.core.windows.net/medical/mayThurner_05_01.png" alt="mayThurner_05_01" />
                            </div>
                        </div>
                        <div class="contentChild anime_maintitle">
                            <div>
                                <div class="title">
                                    <h4>혈관 내 치료(스텐트 삽입)</h4>
                                    <p>혈관 압박이 심하거나 혈류 장애가 현저할 경우, 좁아진 혈관에 스텐트를 삽입하여 혈류를 정상화하는 시술 시행</p>
                                </div>
                            </div>
                            <div>
                                <img src="https://cheongmac.blob.core.windows.net/medical/mayThurner_05_02.png" alt="mayThurner_05_02" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-26 추가: 메이터너증후군 치료 -->

    <!-- #23 -->
    <!-- S -- 2025-08-26 추가: 메이터너증후군 자주하는 질문 TOP 4 -->
    <section id="mayThurnerFAQ" class="qNa type_4">
        <div class="content">
            <div class="mainTitle">
                <div class="titleBox alignCenter anime_maintitle">
                    <h1>자주하는 질문 TOP 4</h1>
                </div>
                <p class="anime_maintitle">메이터너증후군과 관련해 궁금하고 걱정되는 고민들</p>
            </div>
        </div>
        <div class="detail anime_maintitle">
            <div class="description">
                <div class="content">
                    <div class="column">
                        <div class="mobileDevice">
                            <div class="statusBar">
                                <span class="time"></span>
                                <div class="icons">
                                    <svg width="18" height="14" viewBox="0 0 18 14">
                                        <rect y="9" width="3" height="5" rx="0.8"/>
                                        <rect x="4.7998" y="6" width="3" height="8" rx="0.8"/>
                                        <rect x="9.6001" y="3" width="3" height="11" rx="0.8"/>
                                        <rect x="14.3999" width="3" height="14" rx="0.8"/>
                                    </svg>
                                    <svg width="18" height="14" viewBox="0 0 18 14">
                                        <path d="M11.1428 11.6998C11.1428 11.9644 11.0907 12.2263 10.9893 12.4707C10.8879 12.715 10.7393 12.9371 10.552 13.1241C10.3647 13.3112 10.1423 13.4595 9.89755 13.5608C9.65281 13.662 9.39051 13.7141 9.12561 13.7141C8.59163 13.7126 8.08006 13.4997 7.70302 13.1221C7.32599 12.7445 7.11426 12.233 7.11426 11.6998C7.11426 11.1666 7.32599 10.6551 7.70302 10.2776C8.08006 9.89998 8.59163 9.6871 9.12561 9.68555C9.66061 9.68555 10.1737 9.89777 10.552 10.2755C10.9303 10.6533 11.1428 11.1656 11.1428 11.6998V11.6998Z"/>
                                        <path d="M12.5974 9.01441C12.2712 9.01225 11.9588 8.88294 11.7269 8.65409C11.3417 8.26832 10.884 7.96221 10.3799 7.75334C9.87587 7.54447 9.33541 7.43693 8.78959 7.43693C8.24376 7.43693 7.70331 7.54447 7.19924 7.75334C6.69518 7.96221 6.23742 8.26832 5.85227 8.65409C5.73841 8.76787 5.60318 8.85812 5.45431 8.9197C5.30544 8.98128 5.14588 9.01297 4.98472 9.01297C4.82355 9.01297 4.66395 8.98128 4.51508 8.9197C4.36622 8.85812 4.23099 8.76787 4.11713 8.65409C3.88641 8.42372 3.75684 8.11138 3.75684 7.78575C3.75684 7.46012 3.88641 7.14782 4.11713 6.91744C4.72989 6.30421 5.45814 5.81784 6.26002 5.48634C7.06189 5.15485 7.92157 4.98476 8.78959 4.98585C9.65855 4.98431 10.5193 5.15416 11.3222 5.48566C12.1251 5.81715 12.8543 6.30376 13.468 6.91744C13.6987 7.14782 13.8283 7.46012 13.8283 7.78575C13.8283 8.11138 13.6987 8.42372 13.468 8.65409C13.2361 8.88294 12.9236 9.01225 12.5974 9.01441Z"/>
                                        <path d="M15.9366 5.657C15.7716 5.6572 15.6082 5.62528 15.4558 5.56306C15.3034 5.50085 15.165 5.40955 15.0486 5.29447C13.3884 3.66474 11.1387 2.74949 8.79331 2.74949C6.44789 2.74949 4.19827 3.66474 2.53802 5.29447C2.30242 5.526 1.98301 5.65606 1.64999 5.65606C1.31698 5.65606 0.997589 5.526 0.761989 5.29447C0.52993 5.0622 0.399902 4.74958 0.399902 4.4239C0.399902 4.09822 0.52993 3.78556 0.761989 3.55329C2.89241 1.46087 5.77983 0.285645 8.79029 0.285645C11.8007 0.285645 14.6882 1.46087 16.8186 3.55329C16.9349 3.66755 17.0273 3.80325 17.0902 3.95263C17.1532 4.10202 17.1856 4.26218 17.1856 4.4239C17.1856 4.58562 17.1532 4.74575 17.0902 4.89513C17.0273 5.04452 16.9349 5.18022 16.8186 5.29447C16.7044 5.41073 16.5673 5.50287 16.4156 5.5652C16.264 5.62753 16.101 5.65877 15.9366 5.657V5.657Z"/>
                                    </svg>
                                    <svg width="25" height="10" viewBox="0 0 25 10">
                                        <path d="M21.2019 9.36431H1.32634C1.17653 9.36431 1.02821 9.33474 0.889804 9.27725C0.751396 9.21977 0.625624 9.1355 0.519691 9.02928C0.413758 8.92307 0.329709 8.79696 0.272378 8.65819C0.215048 8.51941 0.185547 8.3707 0.185547 8.22049V1.77957C0.185547 1.62936 0.215048 1.48061 0.272378 1.34183C0.329709 1.20306 0.413758 1.07699 0.519691 0.970773C0.625624 0.864559 0.751396 0.780287 0.889804 0.722804C1.02821 0.665321 1.17653 0.635742 1.32634 0.635742H21.2019C21.5045 0.635742 21.7946 0.756264 22.0085 0.970773C22.2225 1.18528 22.3427 1.4762 22.3427 1.77957V8.22049C22.3427 8.52385 22.2225 8.81477 22.0085 9.02928C21.7946 9.24379 21.5045 9.36431 21.2019 9.36431Z"/>
                                        <path d="M23.116 2.6499H23.0142V7.3499H23.116C23.4451 7.3499 23.7608 7.17836 23.9935 6.87302C24.2263 6.56769 24.357 6.15357 24.357 5.72176V4.27168C24.3557 3.84097 24.2244 3.42849 23.9918 3.12453C23.7592 2.82057 23.4443 2.6499 23.116 2.6499V2.6499Z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="menuBar">
                                <div class="chevronLeft">
                                    <svg width="8" height="14" viewBox="0 0 8 14">
                                        <path d="M6.96852 0.165954L0.1858 6.57785C0.0666717 6.69047 0 6.84152 0 6.99879C0 7.15607 0.0666717 7.30712 0.1858 7.41974L6.96852 13.834C7.02401 13.8866 7.09036 13.9283 7.16364 13.9568C7.23693 13.9853 7.31567 14 7.39522 14C7.47477 14 7.55351 13.9853 7.62679 13.9568C7.70008 13.9283 7.76643 13.8866 7.82192 13.834C7.93609 13.7263 8 13.5818 8 13.4312C8 13.2806 7.93609 13.136 7.82192 13.0283L1.44365 6.99879L7.82192 0.970456C7.93569 0.862805 7.99936 0.718474 7.99936 0.568205C7.99936 0.417937 7.93569 0.273606 7.82192 0.165954C7.76643 0.113434 7.70008 0.0716909 7.62679 0.0431879C7.55351 0.0146849 7.47477 0 7.39522 0C7.31567 0 7.23693 0.0146849 7.16364 0.0431879C7.09036 0.0716909 7.02401 0.113434 6.96852 0.165954Z" />
                                    </svg>
                                </div>
                                <div class="interlocutor">
                                    <a href='tel:051-804-1119'>
                                        <h1>부산 청맥병원</h1>
                                        <p>
                                            <span>051-804-1119</span>
                                            <svg width="6" height="6" viewBox="0 0 6 6">
                                                <path d="M2.75297 5.12055C2.7805 5.16053 2.81733 5.19322 2.86029 5.2158C2.90325 5.23838 2.95106 5.25017 2.99959 5.25017C3.04813 5.25017 3.09594 5.23838 3.1389 5.2158C3.18186 5.19322 3.21869 5.16053 3.24621 5.12055L5.94642 1.22025C5.97768 1.17526 5.99601 1.12257 5.99942 1.0679C6.00283 1.01323 5.99119 0.958665 5.96577 0.910142C5.94035 0.86162 5.90212 0.820992 5.85523 0.792673C5.80834 0.764353 5.75458 0.749426 5.6998 0.749512H0.299382C0.244731 0.749738 0.191175 0.764857 0.144474 0.793244C0.0977731 0.821631 0.059694 0.862212 0.0343318 0.910623C0.00896956 0.959033 -0.00271616 1.01344 0.000531281 1.068C0.00377872 1.12255 0.0218365 1.17519 0.0527626 1.22025L2.75297 5.12055Z" fill="#555B62"/>
                                            </svg>
                                        </p>
                                    </a>
                                </div>
                                <div class="menus">
                                    <svg width="14" height="14" viewBox="0 0 14 14">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.1812 5.72678C10.1812 6.31174 10.0659 6.89097 9.84209 7.4314C9.61824 7.97183 9.29013 8.46288 8.8765 8.8765C8.46288 9.29013 7.97183 9.61824 7.4314 9.84209C6.89097 10.0659 6.31174 10.1812 5.72678 10.1812C5.14183 10.1812 4.5626 10.0659 4.02217 9.84209C3.48174 9.61824 2.99069 9.29013 2.57706 8.8765C2.16344 8.46288 1.83533 7.97183 1.61147 7.4314C1.38762 6.89097 1.27241 6.31174 1.27241 5.72678C1.27241 4.54541 1.74171 3.41242 2.57706 2.57706C3.41242 1.74171 4.54541 1.27241 5.72678 1.27241C6.90816 1.27241 8.04115 1.74171 8.8765 2.57706C9.71186 3.41242 10.1812 4.54541 10.1812 5.72678ZM9.30174 10.2015C8.15813 11.1152 6.7081 11.5562 5.24944 11.4342C3.79079 11.3121 2.43424 10.6361 1.45839 9.54513C0.48255 8.45412 -0.0385124 7.03088 0.00222008 5.56769C0.0429526 4.1045 0.642388 2.71245 1.67742 1.67742C2.71245 0.642388 4.1045 0.0429526 5.56769 0.00222008C7.03088 -0.0385124 8.45412 0.48255 9.54513 1.45839C10.6361 2.43424 11.3121 3.79079 11.4342 5.24944C11.5562 6.7081 11.1152 8.15813 10.2015 9.30174L13.8134 12.9123C13.8726 12.9715 13.9195 13.0417 13.9515 13.119C13.9835 13.1963 14 13.2792 14 13.3629C14 13.4465 13.9835 13.5294 13.9515 13.6067C13.9195 13.684 13.8726 13.7542 13.8134 13.8134C13.7542 13.8726 13.684 13.9195 13.6067 13.9515C13.5294 13.9835 13.4465 14 13.3629 14C13.2792 14 13.1963 13.9835 13.119 13.9515C13.0417 13.9195 12.9715 13.8726 12.9123 13.8134L9.30301 10.2015H9.30174Z" />
                                    </svg>
                                    <svg width="14" height="13" viewBox="0 0 14 13">
                                        <path d="M0 0H14V1.27556H0V0ZM0 5.74H14V7.01556H0V5.74ZM0 11.48H14V12.7556H0V11.48Z" />
                                    </svg>
                                </div>
                            </div>
                            <div id="mayThurnerMessageArea" class="messageArea">
                                <div class="message a">
                                    <div class="thumbnail"></div>
                                    <div class="item">
                                        <span class="name">청맥병원</span>
                                        <div class="txt">
                                            <div class="spinner init"><span></span><span></span><span></span></div>
                                            <div class="initAnswer">
                                                <img src="https://cheongmac.blob.core.windows.net/medical/mayThurner_06_01.png" alt="mayThurner_06_01" />
                                                <p>안녕하세요 청맥병원입니다.
                                                    그동안 메이터너증후군에 대해 궁금하셨던 부분들을 시원하게 풀어드릴께요!

                                                    아래에 자주 묻는 질문들을 클릭하셔서 메이터너증후군에 대한 오해와 진실을 알아보세요.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <ul class="qNaList mayThurnerFAQList m"></ul>
                        </div>
                    </div>
                    <div class="column">
                        <ul class="qNaList mayThurnerFAQList pc woman"></ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        const mayThurnerFAQData = [
            {
                "id": 0,
                "q": "1. 메이터너증후군은 왜 생기나요?",
                "a": "메이터너 증후군은 해부학적인 구조적 특징 때문에 발생합니다.\n선천적으로 왼쪽 장골정맥이 우측 장골동맥과 골반뼈 사이에 교차되는 위치에 있기 때문에 지속적으로 혈관이 압박을 받게 됩니다. 이러한 압박은 혈류 흐름을 방해하고, 시간이 지나면서 여러 증상을 유발합니다.\n또한 임신, 체중 증가, 장시간 앉아 있는 생활습관 같은 후천적인 요인들이 증상을 악화시킬 수 있습니다."
            },
            {
                "id": 1,
                "q": "2. 메이터너증후군은 유전되나요?",
                "a": "메이터너 증후군은 선천적인 혈관 구조 이상에서 비롯되는 경우가 많지만, 직접적인 유전 질환으로 분류되지는 않습니다.\n즉, 부모에게 메이터너 증후군이 있다고 해서 반드시 자녀에게 나타나는 것은 아닙니다.\n다만, 가족 중에 심부정맥혈전증(DVT)이나 혈관 관련 질환 병력이 있다면 정기적인 혈관 검진과 전문의 상담을 통해 조기 발견과 예방에 신경 쓰는 것이 좋습니다."
            },
            {
                "id": 2,
                "q": "3. 임신 중에도 메이터너증후군 증상이 심해질 수 있나요?",
                "a": "임신 시 체내 혈액량 증가와 호르몬 변화, 자궁의 압박 등으로 인해 혈관 압박이 더욱 심해지고, 그 결과 좌측 다리 부종이나 불편감이 평소보다 더 두드러질 수 있습니다.\n특히 다리의 한쪽만 붓거나 통증, 열감이 동반된다면 심부정맥혈전증의 위험 신호일 수 있으므로 즉시 병원을 방문해야 합니다.\n임산부는 증상 발생 시 스스로 판단하기보다는 혈관외과 전문의 상담을 받는 것이 안전합니다."
            },
            {
                "id": 3,
                "q": "4. 메이터너증후군은 치료하지 않으면 어떻게 되나요?",
                "a": "메이터너 증후군을 치료하지 않고 방치하면, 좌측 다리의 혈류 정체가 지속되며 부종과 통증이 점점 심해질 수 있습니다.\n특히 혈류가 느려진 부위에 혈전이 생기면 심부정맥혈전증(DVT)으로 진행될 위험이 높아집니다.\n심한 경우 이 혈전이 떨어져 나가 폐로 이동하면 폐색전증(PE) 이 발생해 생명을 위협할 수 있습니다.\n따라서 증상이 의심된다면 조기에 전문 진료를 받아 합병증을 예방하는 것이 매우 중요합니다."
            },
        ];

        const mayThurnerFAQ = document.querySelector('#mayThurnerFAQ');
        const mayThurnerFAQList = document.querySelectorAll('.mayThurnerFAQList');
        if ( mayThurnerFAQList && mayThurnerFAQData ) {
            mayThurnerFAQList.forEach((faqList) => {
                mayThurnerFAQData.forEach((e) => {
                    const newLi = document.createElement('li');
                    const newLip = document.createElement('p');
                    newLi.setAttribute("onclick", `mayThurnerMessageAdd(${e.id})`);
                    newLip.innerText =  e.q;
                    newLi.appendChild(newLip);
                    faqList.appendChild(newLi);
                });
            });
        }

        const mayThurnerMessageArea = document.querySelector('#mayThurnerMessageArea');

        const mayThurnerMessageAdd = (index) => {
            if (mayThurnerMessageArea) {
                // prevent duplicate mouse clicks
                if (isLoading) {
                    return;
                }
                isLoading = true;

                // first question check
                if (isFirstAddition) {
                    $(mayThurnerMessageArea).append(`
        <div class="date">
            <div class="info">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M13.125 1.30973L9.62194 1.30974V0.437603C9.62194 0.195827 9.42616 0 9.18444 0C8.94272 0 8.74694 0.195827 8.74694 0.437603V1.30953H5.24694V0.437603C5.24694 0.195827 5.05116 0 4.80944 0C4.56772 0 4.37194 0.195827 4.37194 0.437603V1.30953H0.875C0.391781 1.30953 0 1.7014 0 2.18473V13.1248C0 13.6081 0.391781 14 0.875 14H13.125C13.6082 14 14 13.6081 14 13.1248V2.18473C14 1.7016 13.6082 1.30973 13.125 1.30973V1.30973ZM13.125 13.1248H0.875V2.18473H4.37194V2.62562C4.37194 2.86738 4.56772 3.06322 4.80944 3.06322C5.05116 3.06322 5.24694 2.86738 5.24694 2.62562V2.18495H8.74694V2.62583C8.74694 2.86761 8.94272 3.06344 9.18444 3.06344C9.42616 3.06344 9.62194 2.86761 9.62194 2.62583V2.18495H13.125V13.1248ZM10.0625 6.99856H10.9375C11.179 6.99856 11.375 6.80252 11.375 6.56096V5.68576C11.375 5.4442 11.179 5.24815 10.9375 5.24815H10.0625C9.821 5.24815 9.625 5.4442 9.625 5.68576V6.56096C9.625 6.80252 9.821 6.99856 10.0625 6.99856ZM10.0625 10.4992H10.9375C11.179 10.4992 11.375 10.3033 11.375 10.0616V9.18636C11.375 8.9448 11.179 8.74876 10.9375 8.74876H10.0625C9.821 8.74876 9.625 8.9448 9.625 9.18636V10.0616C9.625 10.3036 9.821 10.4992 10.0625 10.4992ZM7.4375 8.74876H6.5625C6.321 8.74876 6.125 8.9448 6.125 9.18636V10.0616C6.125 10.3033 6.321 10.4992 6.5625 10.4992H7.4375C7.679 10.4992 7.875 10.3033 7.875 10.0616V9.18636C7.875 8.94502 7.679 8.74876 7.4375 8.74876ZM7.4375 5.24815H6.5625C6.321 5.24815 6.125 5.4442 6.125 5.68576V6.56096C6.125 6.80252 6.321 6.99856 6.5625 6.99856H7.4375C7.679 6.99856 7.875 6.80252 7.875 6.56096V5.68576C7.875 5.44398 7.679 5.24815 7.4375 5.24815ZM3.9375 5.24815H3.0625C2.821 5.24815 2.625 5.4442 2.625 5.68576V6.56096C2.625 6.80252 2.821 6.99856 3.0625 6.99856H3.9375C4.179 6.99856 4.375 6.80252 4.375 6.56096V5.68576C4.375 5.44398 4.179 5.24815 3.9375 5.24815ZM3.9375 8.74876H3.0625C2.821 8.74876 2.625 8.9448 2.625 9.18636V10.0616C2.625 10.3033 2.821 10.4992 3.0625 10.4992H3.9375C4.179 10.4992 4.375 10.3033 4.375 10.0616V9.18636C4.375 8.94502 4.179 8.74876 3.9375 8.74876Z" fill="white"/></svg>
                <span>${nowYear}년 ${nowMonth}월 ${nowDate}일 ${week[now.getDay()]}요일</span>
            </div>
        </div>
      `);
                }

                try {
                    // add question
                    $(mayThurnerMessageArea).append(`
        <div class="message q">
            <div class="thumbnail"></div>
            <div class="item">
                <div class="txt">
                    <div class="answer"><span>${mayThurnerFAQData[index].q}</span></div>
                </div>
            </div>
        </div>
      `);

                    // move to added question height
                    mayThurnerMessageBoxScrollDown();

                    // add answer spinner
                    setTimeout(() => {
                        $(mayThurnerMessageArea).append(`
          <div class="message a">
              <div class="thumbnail"></div>
              <div class="item">
                  <span class="name">청맥병원</span>
                  <div class="txt lastItem">
                      <div class="spinner"><span></span><span></span><span></span></div>
                  </div>
              </div>
          </div>
        `);

                        // move to added question height
                        mayThurnerMessageBoxScrollDown();
                    }, 600);

                    // replace spinners with answers
                    setTimeout(() => {
                        $('.message .spinner').remove();

                        const answerText = mayThurnerFAQData[index].a;
                        let answerHtml = `<div class="answer"><span>${answerText}</span></div>`;

                        // check if the answer contains a link
                        const urlRegex = /(https?:\/\/[^\s]+)/g;
                        const match = answerText.match(urlRegex);
                        if (match) {
                            const url = match[0];
                            answerHtml = answerText.replace(url, `<a href="${url}" target="_blank">${url}</a>`);
                            answerHtml = `<div class="answer"><span>${answerHtml}</span></div>`;
                        }

                        $('.message .lastItem').append(answerHtml);
                    }, 2000);

                    // .lastITem class remove & preparing for additional question events
                    setTimeout(() => {
                        const lastItem = document.querySelector('.lastItem');
                        lastItem.classList.remove('lastItem');

                        mayThurnerMessageBoxScrollDown();

                        isFirstAddition = false;
                        isLoading = false;
                    }, 2010);

                    // question disabled
                    const selectedButtonRealIndex = index + 1;
                    $(`#mayThurnerFAQ .qNaList li:nth-child(${selectedButtonRealIndex})`).attr('onclick', '').attr("disabled", true);
                } catch (e) {
                    console.error(e);
                }
            }
        }

        const mayThurnerMessageBoxScrollDown = () => {
            if ( mayThurnerMessageArea ) {
                setTimeout(() => {
                    mayThurnerMessageArea.scrollTop = document.body.scrollHeight + 4;
                }, 100);
            }
        }
    </script>
    <!-- E -- 2025-08-26 추가: 메이터너증후군 자주하는 질문 TOP 4 -->

    <!-- #24 -->
    <!-- S -- 2025-08-26 추가: 호두까기증후군이란? -->
    <style>
        #nutcracker .twoChild { display: flex; gap: 80px; }
        #nutcracker .twoChild > div { flex: 1; }

        @media screen and (max-width: 1140px) {
            #nutcracker .twoChild { flex-direction: column; gap: 36px; overflow: hidden; }
        }
    </style>
    <section id="nutcracker">
        <div class="content">
            <div class="mainTitle anime_maintitle">
                <div class="titleBox">
                    <div class="title">
                        <h1>호두까기증후군이란?</h1>
                    </div>
                    <p>좌측 신장 정맥이 대동맥과 상장간막동맥 사이에서 압박받음으로써 혈류가 방해받는 희귀 혈관 질환</p>
                </div>
            </div>
            <div class="description anime_maintitle">
                <div class="inner">
                    <div id="new-overview">
                        <div class="image">
                            <div>
                                <img class="left" src="https://cheongmac.blob.core.windows.net/medical/nutcracker_01_01.png" alt="nutcracker_01_01" />
                            </div>
                        </div>
                        <div class="content">
                            <h2>마른 사람, 젊은 여성에게서 많이 발생</h2>
                            <div class="division"></div>
                            <p>좌측 신장 정맥이 대동맥과 상장간막동맥 사이에서 눌리면서 혈액이 원활하게 흐르지 못함으로써 발생하는 질환입니다.
                                이 혈류 장애는 신장과 골반 부위, 고환 주변으로 혈액이 정체되기 때문에 통증을 비롯해 다양한 문제를 유발할 수 있습니다.
                                조기에 진단하지 않으면 신장 기능 저하나 만성 통증으로 진행될 위험이 커 주의가 필요합니다.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-26 추가: 호두까기증후군이란? -->

    <!-- #25 -->
    <!-- S -- 2025-08-26 추가: 호두까기증후군 증상 -->
    <section id="nutcrackerSymptoms" class="symptom">
        <div class="content">
            <div class="mainTitle">
                <div class="title anime_maintitle">
                    <h1>호두까기증후군 증상</h1>
                </div>
                <p class="anime_maintitle">혈관이 받는 압박 정도나 환자 개개인의 상태에 따라 다르게 나타날 수 있지만 대표적인 증상은 다음과 같습니다.</p>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="items"></div>
                </div>
            </div>
        </div>
    </section>
    <script>
        const nutcrackerSymptomsData = [
            {
                id: 1,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/nutcracker_02_01.png",
                title: "좌측 옆구리 통증",
                desc: "옆구리 부위의 묵직한 통증"
            },
            {
                id: 2,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/nutcracker_02_02.png",
                title: "혈뇨",
                desc: "신장 압력이 높아져 미세혈관 손상"
            },
            {
                id: 3,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/nutcracker_02_03.png",
                title: "단백뇨",
                desc: "신장 압력 증가로 소변에 단백질이 배출"
            },
            {
                id: 4,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/nutcracker_02_04.png",
                title: "골반정맥류",
                desc: "여성의 경우 골반 내 울혈 발생"
            },
            {
                id: 5,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/nutcracker_02_05.png",
                title: "정계정맥류",
                desc: "남성의 경우 고환 정맥류 발생"
            },
            {
                id: 6,
                imageUrl: "https://cheongmac.blob.core.windows.net/medical/nutcracker_02_06.png",
                title: "피로감과 복부 부종",
                desc: "골반과 복부 정맥 순환 장애로 발생"
            },
        ]

        const nutcrackerSymptomsContainer = document.querySelector('#nutcrackerSymptoms .items');
        if ( nutcrackerSymptomsContainer && nutcrackerSymptomsData.length > 0 ) {
            nutcrackerSymptomsData.forEach(symptom => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'item anime_maintitle';

                const imageDiv = document.createElement('div');
                imageDiv.className = 'image';
                imageDiv.style.background = `url(${symptom.imageUrl}) no-repeat center center/cover`;

                const titleSpan = document.createElement('span');
                titleSpan.className = 'itemTitle';
                titleSpan.textContent = symptom.title;

                const descSpan = document.createElement('span');
                descSpan.className = 'itemDesc';
                descSpan.textContent = symptom.desc;

                itemDiv.appendChild(imageDiv);
                itemDiv.appendChild(titleSpan);
                itemDiv.appendChild(descSpan);

                nutcrackerSymptomsContainer.appendChild(itemDiv);
            });
        }
    </script>
    <!-- E -- 2025-08-26 추가: 호두까기증후군 증상 -->

    <!-- #26 -->
    <!-- S -- 2025-08-26 추가: 호두까기증후군과 골반정맥류의 관계 -->
    <style>
        .differentNutcrackerAndPelvic .contentLayout { display: flex; align-items: center; gap: 24px; }
        .differentNutcrackerAndPelvic .contentLayout .contentChild { flex: 1; display: flex; flex-direction: column; border: 1px solid #D3D3D3; }
        .differentNutcrackerAndPelvic .contentLayout .contentChild h1 { padding: 18px; text-align: center; font-weight: bold; font-size: 29px; background: #EEEEEE; }
        .differentNutcrackerAndPelvic .contentLayout .contentChild h1.point { background: #FF8153; color: #FFFFFF; }
        .differentNutcrackerAndPelvic .contentLayout .contentChild p { padding: 24px 20px; text-align: center; background: #F1F2F6; }

        .differentNutcrackerAndPelvicAddition { margin-left: auto; margin-right: auto; margin-top: 80px; padding: 24px 24px 40px; display: flex; flex-direction: column; align-items: center; gap: 24px; width: 80%; border-radius: 20px; text-align: center; background-color: #F9FAFD; color: #EF6134; box-shadow: 5px 5px 10px rgba(11, 6, 74, .1); opacity: 0; }
        .differentNutcrackerAndPelvicAddition img { width: 60px; aspect-ratio: 1 / 1; }
        .differentNutcrackerAndPelvicAddition.active { animation: backInUp 1.2s forwards; }

        @media screen and (max-width: 1140px) {
            .differentNutcrackerAndPelvic .contentLayout { flex-direction: column; }
            .differentNutcrackerAndPelvic .contentLayout .contentChild h1 { padding: 14px; font-size: 18px; }
            .differentNutcrackerAndPelvic .contentLayout .contentChild p { padding: 16px 20px; }

            .differentNutcrackerAndPelvicAddition { margin-top: 52px; padding: 24px; width: 100%; }
            .differentNutcrackerAndPelvicAddition h1 { font-size: 18px; line-height: 140%; }
            .differentNutcrackerAndPelvicAddition p { line-height: 140%; }
            .differentNutcrackerAndPelvicAddition img { width: 36px; }
        }
    </style>
    <section class="differentNutcrackerAndPelvic">
        <div class="content">
            <div class="mainTitle anime_maintitle">
                <div class="titleBox">
                    <div class="title">
                        <h1>호두까기증후군과 골반정맥류의 관계</h1>
                    </div>
                    <p class="anime_maintitle">생존을 위해 만들어 낸 보상 혈관으로 골반 정맥으로 역류하여 혈류의 새로운 통로를 만들어 냄</p>
                </div>
            </div>
            <div class="description anime_maintitle">
                <div class="inner">
                    <div class="contentLayout">
                        <div class="contentChild anime_maintitle">
                            <h1 class="point">호두까기증후군</h1>
                            <img src="https://cheongmac.blob.core.windows.net/medical/nutcracker_03_01.png" alt="nutcracker_03_01" />
                            <p>호두까는 기계처럼 정맥을 양쪽에서 압박하여 혈류를 방해</p>
                        </div>
                        <div class="contentChild anime_maintitle">
                            <h1>골반정맥류</h1>
                            <img src="https://cheongmac.blob.core.windows.net/medical/nutcracker_03_02.png" alt="nutcracker_03_02" />
                            <p>신장에서 내려오는 정맥 기능 부전으로 혈류가 역류해 발생</p>
                        </div>
                    </div>

                    <div class="differentNutcrackerAndPelvicAddition">
                        <img src="https://cheongmac.blob.core.windows.net/medical/icon_checkCircle.png" alt="icon_checkCircle" />
                        <h1>압력이 높아진 신장 정맥이 우회로를 찾으면서, 골반 정맥으로 역류하게 됩니다.<br /><br />
                            과한 혈류량으로 골반 내 정맥이 늘어나고 정맥류가 발생합니다.<br /><br />
                            골반정맥류, 하지정맥류, 정계정맥류 모두 같은 원리입니다.</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        const differentNutcrackerAndPelvic = document.querySelector('.differentNutcrackerAndPelvicAddition');
        if ( differentNutcrackerAndPelvic ) {
            window.addEventListener('scroll', () => {
                const windowYValue = window.scrollY;
                const targetYValue = window.pageYOffset + differentNutcrackerAndPelvic.getBoundingClientRect().top - window.innerHeight;
                if ( windowYValue > targetYValue ) {
                    $('.differentNutcrackerAndPelvic .differentNutcrackerAndPelvicAddition').addClass('active');
                }
            });
        }
    </script>
    <!-- E -- 2025-08-26 추가: 호두까기증후군과 골반정맥류의 관계 -->

    <!-- #27 -->
    <!-- S -- 2025-08-26 추가: 호두까기증후군 환자 정맥류 치료 접근 -->
    <style>
        #nutcrackerAccess .twoChild { display: flex; gap: 80px; }
        #nutcrackerAccess .twoChild > div { flex: 1; }

        .nutcrackerAccessAddition { margin-left: auto; margin-right: auto; margin-top: 80px; padding: 24px 24px 40px; display: flex; flex-direction: column; align-items: center; gap: 24px; width: 80%; border-radius: 20px; text-align: center; background-color: #F9FAFD; color: #EF6134; box-shadow: 5px 5px 10px rgba(11, 6, 74, .1); opacity: 0; }
        .nutcrackerAccessAddition img { width: 60px; aspect-ratio: 1 / 1; }
        .nutcrackerAccessAddition.active { animation: backInUp 1.2s forwards; }

        @media screen and (max-width: 1140px) {
            #nutcrackerAccess .twoChild { flex-direction: column; gap: 36px; overflow: hidden; }

            .nutcrackerAccessAddition { margin-top: 52px; padding: 24px; width: 100%; }
            .nutcrackerAccessAddition h1 { font-size: 18px; line-height: 140%; }
            .nutcrackerAccessAddition p { line-height: 140%; }
            .nutcrackerAccessAddition img { width: 36px; }
        }
    </style>
    <section id="nutcrackerAccess">
        <div class="content">
            <div class="mainTitle anime_maintitle">
                <div class="titleBox">
                    <div class="title">
                        <h1>호두까기증후군 환자 정맥류 치료 접근</h1>
                    </div>
                    <p>정맥류를 없애면 신장에서 빠져나가는 길이 막히게 되어 신장 기능이 급격히 나빠지게 됩니다.</p>
                </div>
            </div>
            <div class="description anime_maintitle">
                <div class="inner">
                    <div id="new-overview">
                        <div class="image">
                            <div>
                                <img class="left" src="https://cheongmac.blob.core.windows.net/medical/nutcracker_07_01.png" alt="nutcracker_07_01" />
                            </div>
                        </div>
                        <div class="content">
                            <h2>살기 위한 보상 기전, 비포장 국도</h2>
                            <div class="division"></div>
                            <p>좌측의 신장 정맥이 눌리면, 정맥의 주된 통로인 하대정맥으로 가야 할 혈류의 길이 막힙니다.
                                이때 난소정맥(또는 정계정맥), 척추 주위 정맥, 부신정맥 등을 통해 혈류가 빠져나갑니다.
                                초기에는 신장 압력을 완화하기 위한 “생존 기전”이지만, 장기적 과정에서 골반정맥류, 정계정맥류, 하지정맥류가 발생합니다.
                                이런 이유로 호두까기증후군 환자에게서는 정맥류 자체를 제거하거나 차단하지 않습니다.</p>
                        </div>
                    </div>

                    <div class="nutcrackerAccessAddition">
                        <img src="https://cheongmac.blob.core.windows.net/medical/nutcracker_07_03.png" alt="nutcracker_07_03" />
                        <h1>호두까기증후군 환자는 정맥류 치료를 하지 않습니다.</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        const nutcrackerAccess = document.querySelector('#nutcrackerAccess');
        if ( nutcrackerAccess ) {
            window.addEventListener('scroll', () => {
                const windowYValue = window.scrollY;
                const targetYValue = window.pageYOffset + nutcrackerAccess.getBoundingClientRect().top - (window.innerHeight / 2);
                if ( windowYValue > targetYValue ) {
                    $('#nutcrackerAccess .nutcrackerAccessAddition').addClass('active');
                }
            });
        }
    </script>
    <script></script>
    <!-- E -- 2025-08-26 추가: 호두까기증후군 환자 정맥류 치료 접근 -->

    <!-- #28 -->
    <!-- S -- 2025-08-26 추가: 호두까기증후군 진단 -->
    <section class="diagnosis">
        <div class="content">
            <div class="mainTitle">
                <div class="title anime_maintitle">
                    <h1>호두까기증후군 진단</h1>
                </div>
                <p class="anime_maintitle">호두까기증후군은 환자의 증상과 영상검사 결과를 바탕으로 전문의가 진단합니다.</p>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="detail">
                        <div class="swiper diagnosisSwiperSlide">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="item anime_img">
                                        <img src="https://cheongmac.blob.core.windows.net/medical/nutcracker_04_01.png" alt="nutcracker_04_01" />
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="item anime_img">
                                        <img src="https://cheongmac.blob.core.windows.net/medical/nutcracker_04_02.png" alt="nutcracker_04_02" />
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="item anime_img">
                                        <img src="https://cheongmac.blob.core.windows.net/medical/nutcracker_04_03.png" alt="nutcracker_04_03" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-26 추가: 호두까기증후군 진단 -->

    <!-- #29 -->
    <!-- S -- 2025-08-26 추가: 호두까기증후군 치료 (제거 결정으로 display: hidden 처리) -->
    <style>
        .nutcrackerTreatment .contentLayout { display: flex; flex-direction: column; gap: 60px; }
        .nutcrackerTreatment .contentLayout .contentChild { display: flex; border: 1px solid #DDDDDD; }
        .nutcrackerTreatment .contentLayout .contentChild > div { flex: 1; background: #F1F2F6; }
        .nutcrackerTreatment .contentLayout .contentChild > div .title { height: 100%; padding: 60px; display: flex; flex-direction: column; justify-content: center; gap: 20px; }
        .nutcrackerTreatment .contentLayout .contentChild > div .title h4 { font-weight: bold; font-size: 34px; }

        @media screen and (max-width: 1140px) {
            .nutcrackerTreatment .contentLayout { gap: 32px; }
            .nutcrackerTreatment .contentLayout .contentChild { flex-direction: column-reverse; }
            .nutcrackerTreatment .contentLayout .contentChild > div .title { padding: 24px; gap: 16px; }
            .nutcrackerTreatment .contentLayout .contentChild > div .title h4 { font-size: 20px; }
        }
    </style>
    <section style="display: none;" class="nutcrackerTreatment">
        <div class="content">
            <div class="mainTitle">
                <div class="title anime_maintitle">
                    <h1>호두까기증후군 치료</h1>
                </div>
                <p class="anime_maintitle">호두까기증후군의 치료는 증상 정도와 혈류 장애의 심각도에 따라 달라질 수 있습니다.</p>
            </div>
            <div class="description">
                <div class="inner">
                    <div class="contentLayout">
                        <div class="contentChild anime_maintitle">
                            <div>
                                <div class="title">
                                    <h4>보존적 치료</h4>
                                    <p>증상이 경미한 경우에는 체중 증량이나 생활습관 교정, 증상 관찰, 필요시 진통제 복용 등으로 관리 권장 </p>
                                </div>
                            </div>
                            <div>
                                <img src="https://cheongmac.blob.core.windows.net/medical/nutcracker_05_01.png" alt="nutcracker_05_01" />
                            </div>
                        </div>
                        <div class="contentChild anime_maintitle">
                            <div>
                                <div class="title">
                                    <h4>혈관 내 치료(스텐트 삽입)</h4>
                                    <p>혈관 압박이 심하고 혈류 장애가 명확할 경우 좁아진 신장 정맥에 스텐트를 삽입해 혈류 정상화 시도</p>
                                </div>
                            </div>
                            <div>
                                <img src="https://cheongmac.blob.core.windows.net/medical/nutcracker_05_02.png" alt="nutcracker_05_02" />
                            </div>
                        </div>
                        <div class="contentChild anime_maintitle">
                            <div>
                                <div class="title">
                                    <h4>수술적 치료</h4>
                                    <p>드문 케이스지만 환자가 느끼는 고통이 너무 심한 경우에는 혈관을 재배치하거나 혈액순환을 우회시키는 수술을 시행</p>
                                </div>
                            </div>
                            <div>
                                <img src="https://cheongmac.blob.core.windows.net/medical/nutcracker_05_03.png" alt="nutcracker_05_03" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- E -- 2025-08-26 추가: 호두까기증후군 치료 (제거 결정으로 display: hidden 처리) -->

    <!-- #30 -->
    <!-- S -- 2025-08-26 추가: 호두까기증후군 자주하는 질문 TOP 4 -->
    <section id="nutcrackerFAQ" class="qNa type_3" style="padding-bottom: 200px;">
        <div class="content">
            <div class="mainTitle">
                <div class="titleBox alignCenter anime_maintitle">
                    <h1>자주하는 질문 TOP 4</h1>
                </div>
                <p class="anime_maintitle">호두까기증후군과 관련해 궁금하고 걱정되는 고민들</p>
            </div>
        </div>
        <div class="detail anime_maintitle">
            <div class="description">
                <div class="content">
                    <div class="column">
                        <div class="mobileDevice withoutManDoctor">
                            <div class="statusBar">
                                <span class="time"></span>
                                <div class="icons">
                                    <svg width="18" height="14" viewBox="0 0 18 14">
                                        <rect y="9" width="3" height="5" rx="0.8"/>
                                        <rect x="4.7998" y="6" width="3" height="8" rx="0.8"/>
                                        <rect x="9.6001" y="3" width="3" height="11" rx="0.8"/>
                                        <rect x="14.3999" width="3" height="14" rx="0.8"/>
                                    </svg>
                                    <svg width="18" height="14" viewBox="0 0 18 14">
                                        <path d="M11.1428 11.6998C11.1428 11.9644 11.0907 12.2263 10.9893 12.4707C10.8879 12.715 10.7393 12.9371 10.552 13.1241C10.3647 13.3112 10.1423 13.4595 9.89755 13.5608C9.65281 13.662 9.39051 13.7141 9.12561 13.7141C8.59163 13.7126 8.08006 13.4997 7.70302 13.1221C7.32599 12.7445 7.11426 12.233 7.11426 11.6998C7.11426 11.1666 7.32599 10.6551 7.70302 10.2776C8.08006 9.89998 8.59163 9.6871 9.12561 9.68555C9.66061 9.68555 10.1737 9.89777 10.552 10.2755C10.9303 10.6533 11.1428 11.1656 11.1428 11.6998V11.6998Z"/>
                                        <path d="M12.5974 9.01441C12.2712 9.01225 11.9588 8.88294 11.7269 8.65409C11.3417 8.26832 10.884 7.96221 10.3799 7.75334C9.87587 7.54447 9.33541 7.43693 8.78959 7.43693C8.24376 7.43693 7.70331 7.54447 7.19924 7.75334C6.69518 7.96221 6.23742 8.26832 5.85227 8.65409C5.73841 8.76787 5.60318 8.85812 5.45431 8.9197C5.30544 8.98128 5.14588 9.01297 4.98472 9.01297C4.82355 9.01297 4.66395 8.98128 4.51508 8.9197C4.36622 8.85812 4.23099 8.76787 4.11713 8.65409C3.88641 8.42372 3.75684 8.11138 3.75684 7.78575C3.75684 7.46012 3.88641 7.14782 4.11713 6.91744C4.72989 6.30421 5.45814 5.81784 6.26002 5.48634C7.06189 5.15485 7.92157 4.98476 8.78959 4.98585C9.65855 4.98431 10.5193 5.15416 11.3222 5.48566C12.1251 5.81715 12.8543 6.30376 13.468 6.91744C13.6987 7.14782 13.8283 7.46012 13.8283 7.78575C13.8283 8.11138 13.6987 8.42372 13.468 8.65409C13.2361 8.88294 12.9236 9.01225 12.5974 9.01441Z"/>
                                        <path d="M15.9366 5.657C15.7716 5.6572 15.6082 5.62528 15.4558 5.56306C15.3034 5.50085 15.165 5.40955 15.0486 5.29447C13.3884 3.66474 11.1387 2.74949 8.79331 2.74949C6.44789 2.74949 4.19827 3.66474 2.53802 5.29447C2.30242 5.526 1.98301 5.65606 1.64999 5.65606C1.31698 5.65606 0.997589 5.526 0.761989 5.29447C0.52993 5.0622 0.399902 4.74958 0.399902 4.4239C0.399902 4.09822 0.52993 3.78556 0.761989 3.55329C2.89241 1.46087 5.77983 0.285645 8.79029 0.285645C11.8007 0.285645 14.6882 1.46087 16.8186 3.55329C16.9349 3.66755 17.0273 3.80325 17.0902 3.95263C17.1532 4.10202 17.1856 4.26218 17.1856 4.4239C17.1856 4.58562 17.1532 4.74575 17.0902 4.89513C17.0273 5.04452 16.9349 5.18022 16.8186 5.29447C16.7044 5.41073 16.5673 5.50287 16.4156 5.5652C16.264 5.62753 16.101 5.65877 15.9366 5.657V5.657Z"/>
                                    </svg>
                                    <svg width="25" height="10" viewBox="0 0 25 10">
                                        <path d="M21.2019 9.36431H1.32634C1.17653 9.36431 1.02821 9.33474 0.889804 9.27725C0.751396 9.21977 0.625624 9.1355 0.519691 9.02928C0.413758 8.92307 0.329709 8.79696 0.272378 8.65819C0.215048 8.51941 0.185547 8.3707 0.185547 8.22049V1.77957C0.185547 1.62936 0.215048 1.48061 0.272378 1.34183C0.329709 1.20306 0.413758 1.07699 0.519691 0.970773C0.625624 0.864559 0.751396 0.780287 0.889804 0.722804C1.02821 0.665321 1.17653 0.635742 1.32634 0.635742H21.2019C21.5045 0.635742 21.7946 0.756264 22.0085 0.970773C22.2225 1.18528 22.3427 1.4762 22.3427 1.77957V8.22049C22.3427 8.52385 22.2225 8.81477 22.0085 9.02928C21.7946 9.24379 21.5045 9.36431 21.2019 9.36431Z"/>
                                        <path d="M23.116 2.6499H23.0142V7.3499H23.116C23.4451 7.3499 23.7608 7.17836 23.9935 6.87302C24.2263 6.56769 24.357 6.15357 24.357 5.72176V4.27168C24.3557 3.84097 24.2244 3.42849 23.9918 3.12453C23.7592 2.82057 23.4443 2.6499 23.116 2.6499V2.6499Z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="menuBar">
                                <div class="chevronLeft">
                                    <svg width="8" height="14" viewBox="0 0 8 14">
                                        <path d="M6.96852 0.165954L0.1858 6.57785C0.0666717 6.69047 0 6.84152 0 6.99879C0 7.15607 0.0666717 7.30712 0.1858 7.41974L6.96852 13.834C7.02401 13.8866 7.09036 13.9283 7.16364 13.9568C7.23693 13.9853 7.31567 14 7.39522 14C7.47477 14 7.55351 13.9853 7.62679 13.9568C7.70008 13.9283 7.76643 13.8866 7.82192 13.834C7.93609 13.7263 8 13.5818 8 13.4312C8 13.2806 7.93609 13.136 7.82192 13.0283L1.44365 6.99879L7.82192 0.970456C7.93569 0.862805 7.99936 0.718474 7.99936 0.568205C7.99936 0.417937 7.93569 0.273606 7.82192 0.165954C7.76643 0.113434 7.70008 0.0716909 7.62679 0.0431879C7.55351 0.0146849 7.47477 0 7.39522 0C7.31567 0 7.23693 0.0146849 7.16364 0.0431879C7.09036 0.0716909 7.02401 0.113434 6.96852 0.165954Z" />
                                    </svg>
                                </div>
                                <div class="interlocutor">
                                    <a href='tel:051-804-1119'>
                                        <h1>부산 청맥병원</h1>
                                        <p>
                                            <span>051-804-1119</span>
                                            <svg width="6" height="6" viewBox="0 0 6 6">
                                                <path d="M2.75297 5.12055C2.7805 5.16053 2.81733 5.19322 2.86029 5.2158C2.90325 5.23838 2.95106 5.25017 2.99959 5.25017C3.04813 5.25017 3.09594 5.23838 3.1389 5.2158C3.18186 5.19322 3.21869 5.16053 3.24621 5.12055L5.94642 1.22025C5.97768 1.17526 5.99601 1.12257 5.99942 1.0679C6.00283 1.01323 5.99119 0.958665 5.96577 0.910142C5.94035 0.86162 5.90212 0.820992 5.85523 0.792673C5.80834 0.764353 5.75458 0.749426 5.6998 0.749512H0.299382C0.244731 0.749738 0.191175 0.764857 0.144474 0.793244C0.0977731 0.821631 0.059694 0.862212 0.0343318 0.910623C0.00896956 0.959033 -0.00271616 1.01344 0.000531281 1.068C0.00377872 1.12255 0.0218365 1.17519 0.0527626 1.22025L2.75297 5.12055Z" fill="#555B62"/>
                                            </svg>
                                        </p>
                                    </a>
                                </div>
                                <div class="menus">
                                    <svg width="14" height="14" viewBox="0 0 14 14">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.1812 5.72678C10.1812 6.31174 10.0659 6.89097 9.84209 7.4314C9.61824 7.97183 9.29013 8.46288 8.8765 8.8765C8.46288 9.29013 7.97183 9.61824 7.4314 9.84209C6.89097 10.0659 6.31174 10.1812 5.72678 10.1812C5.14183 10.1812 4.5626 10.0659 4.02217 9.84209C3.48174 9.61824 2.99069 9.29013 2.57706 8.8765C2.16344 8.46288 1.83533 7.97183 1.61147 7.4314C1.38762 6.89097 1.27241 6.31174 1.27241 5.72678C1.27241 4.54541 1.74171 3.41242 2.57706 2.57706C3.41242 1.74171 4.54541 1.27241 5.72678 1.27241C6.90816 1.27241 8.04115 1.74171 8.8765 2.57706C9.71186 3.41242 10.1812 4.54541 10.1812 5.72678ZM9.30174 10.2015C8.15813 11.1152 6.7081 11.5562 5.24944 11.4342C3.79079 11.3121 2.43424 10.6361 1.45839 9.54513C0.48255 8.45412 -0.0385124 7.03088 0.00222008 5.56769C0.0429526 4.1045 0.642388 2.71245 1.67742 1.67742C2.71245 0.642388 4.1045 0.0429526 5.56769 0.00222008C7.03088 -0.0385124 8.45412 0.48255 9.54513 1.45839C10.6361 2.43424 11.3121 3.79079 11.4342 5.24944C11.5562 6.7081 11.1152 8.15813 10.2015 9.30174L13.8134 12.9123C13.8726 12.9715 13.9195 13.0417 13.9515 13.119C13.9835 13.1963 14 13.2792 14 13.3629C14 13.4465 13.9835 13.5294 13.9515 13.6067C13.9195 13.684 13.8726 13.7542 13.8134 13.8134C13.7542 13.8726 13.684 13.9195 13.6067 13.9515C13.5294 13.9835 13.4465 14 13.3629 14C13.2792 14 13.1963 13.9835 13.119 13.9515C13.0417 13.9195 12.9715 13.8726 12.9123 13.8134L9.30301 10.2015H9.30174Z" />
                                    </svg>
                                    <svg width="14" height="13" viewBox="0 0 14 13">
                                        <path d="M0 0H14V1.27556H0V0ZM0 5.74H14V7.01556H0V5.74ZM0 11.48H14V12.7556H0V11.48Z" />
                                    </svg>
                                </div>
                            </div>
                            <div id="nutcrackerMessageArea" class="messageArea">
                                <div class="message a">
                                    <div class="thumbnail"></div>
                                    <div class="item">
                                        <span class="name">청맥병원</span>
                                        <div class="txt">
                                            <div class="spinner init"><span></span><span></span><span></span></div>
                                            <div class="initAnswer">
                                                <img src="https://cheongmac.blob.core.windows.net/medical/nutcracker_06_01.png" alt="nutcracker_06_01" />
                                                <p>안녕하세요 청맥병원입니다.
                                                    그동안 호두까기증후군에 대해 궁금하셨던 부분들을 시원하게 풀어드릴께요!

                                                    아래에 자주 묻는 질문들을 클릭하셔서 호두까기증후군에 대한 오해와 진실을 알아보세요.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <ul class="qNaList nutcrackerFAQList m"></ul>
                        </div>
                    </div>
                    <div class="column">
                        <ul class="qNaList nutcrackerFAQList pc woman"></ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        const nutcrackerFAQData = [
            {
                "id": 0,
                "q": "1. 호두까기증후군은 보존적 치료만 해도 되나요?",
                "a": "호두까기 증후군은 증상의 정도와 혈관이 눌린 정도에 따라 치료 접근 방법이 달라집니다.\n증상이 경미하고 혈뇨, 통증, 정계정맥류 같은 합병증이 뚜렷하지 않은 경우에는 보존적 치료만으로도 관리가 가능합니다.\n이때는 체중 증가(특히 마른 체형일 경우) 유도, 자세 교정, 증상 관찰과 정기적인 경과 관찰 등이 권장됩니다.\n하지만 혈류 정체로 인한 증상이 심하거나 혈뇨가 지속되고, 일상에 지장을 주는 골반통이나 정계정맥류가 동반된다면 보존적 치료만으로는 충분하지 않을 수 있습니다.\n이런 경우에는 혈관 내 스텐트 삽입술 등 보다 적극적인 치료가 필요할 수 있으므로 전문의의 정확한 진단과 치료 계획 수립이 중요합니다."
            },
            {
                "id": 1,
                "q": "2. 마른 사람에게 잘 생긴다는데, 살이 찌면 호두까기증후군이 나아지나요?",
                "a": "호두까기 증후군은 좌측 신장 정맥이 대동맥과 상장간막동맥 사이에 눌리면서 발생하는 질환입니다.\n마른 체형의 경우 두 혈관 사이의 공간을 채워주는 지방층이 부족해 신장 정맥이 더 쉽게 눌릴 수 있습니다.\n따라서 체중을 늘려 복부 주변에 일정량의 지방층이 생기면 혈관 압박이 줄어들어 일부 환자에서는 증상이 완화되기도 합니다.\n하지만 살을 찌우는 것만으로 모든 환자에서 증상이 해결되는 것은 아니며, 혈류 정체나 혈뇨, 통증 같은 문제가 지속될 수 있습니다.\n체중 증가를 시도하더라도 증상이 이어지거나 악화된다면 반드시 혈관외과 전문의의 평가와 적절한 치료 계획이 필요합니다."
            },
            {
                "id": 2,
                "q": "3. 호두까기증후군은 시간이 지나면 저절로 좋아질 수 있나요?",
                "a": "경미한 호두까기 증후군의 경우 일부 환자에서는 체중 증가나 성장, 생활 습관 변화로 증상이 호전되는 경우도 있습니다.\n하지만 대부분의 경우 좌측 신장 정맥 압박은 저절로 완전히 해결되기 어렵고, 혈류 정체에 따른 증상이나 합병증이 지속되거나 악화될 수 있습니다.\n따라서 단순히 시간이 지나기만을 기다리기보다는 증상의 변화나 악화 여부를 전문의의 진료를 통해 주기적으로 확인하는 것이 중요합니다."
            },
            {
                "id": 3,
                "q": "4. 그럼 어떤 경우에 수술까지 생각해야 하나요?",
                "a": "호두까기 증후군은 대부분 보존적 치료로 관리하는 것을 권장합니다.\n하지만 혈뇨, 골반통, 정계정맥류 등 증상이 심하거나 일상생활을 방해할 정도로 지속되는 경우라면 스텐트 삽입 후에도 증상이 호전되기를 지켜보거나, 수술적 치료(혈관 재건술 등)를 고려하기도 합니다.\n치료 방법은 환자의 상태와 혈관 압박의 정도에 따라 달라지므로, 반드시 혈관외과 전문의와 상담해 최선의 치료법을 결정해야 합니다."
            },
        ];

        const nutcrackerFAQ = document.querySelector('#nutcrackerFAQ');
        const nutcrackerFAQList = document.querySelectorAll('.nutcrackerFAQList');
        if ( nutcrackerFAQList && nutcrackerFAQData ) {
            nutcrackerFAQList.forEach((faqList) => {
                nutcrackerFAQData.forEach((e) => {
                    const newLi = document.createElement('li');
                    const newLip = document.createElement('p');
                    newLi.setAttribute("onclick", `nutcrackerMessageAdd(${e.id})`);
                    newLip.innerText =  e.q;
                    newLi.appendChild(newLip);
                    faqList.appendChild(newLi);
                });
            });
        }

        const nutcrackerMessageArea = document.querySelector('#nutcrackerMessageArea');

        const nutcrackerMessageAdd = (index) => {
            if (nutcrackerMessageArea) {
                // prevent duplicate mouse clicks
                if (isLoading) {
                    return;
                }
                isLoading = true;

                // first question check
                if (isFirstAddition) {
                    $(nutcrackerMessageArea).append(`
        <div class="date">
            <div class="info">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M13.125 1.30973L9.62194 1.30974V0.437603C9.62194 0.195827 9.42616 0 9.18444 0C8.94272 0 8.74694 0.195827 8.74694 0.437603V1.30953H5.24694V0.437603C5.24694 0.195827 5.05116 0 4.80944 0C4.56772 0 4.37194 0.195827 4.37194 0.437603V1.30953H0.875C0.391781 1.30953 0 1.7014 0 2.18473V13.1248C0 13.6081 0.391781 14 0.875 14H13.125C13.6082 14 14 13.6081 14 13.1248V2.18473C14 1.7016 13.6082 1.30973 13.125 1.30973V1.30973ZM13.125 13.1248H0.875V2.18473H4.37194V2.62562C4.37194 2.86738 4.56772 3.06322 4.80944 3.06322C5.05116 3.06322 5.24694 2.86738 5.24694 2.62562V2.18495H8.74694V2.62583C8.74694 2.86761 8.94272 3.06344 9.18444 3.06344C9.42616 3.06344 9.62194 2.86761 9.62194 2.62583V2.18495H13.125V13.1248ZM10.0625 6.99856H10.9375C11.179 6.99856 11.375 6.80252 11.375 6.56096V5.68576C11.375 5.4442 11.179 5.24815 10.9375 5.24815H10.0625C9.821 5.24815 9.625 5.4442 9.625 5.68576V6.56096C9.625 6.80252 9.821 6.99856 10.0625 6.99856ZM10.0625 10.4992H10.9375C11.179 10.4992 11.375 10.3033 11.375 10.0616V9.18636C11.375 8.9448 11.179 8.74876 10.9375 8.74876H10.0625C9.821 8.74876 9.625 8.9448 9.625 9.18636V10.0616C9.625 10.3036 9.821 10.4992 10.0625 10.4992ZM7.4375 8.74876H6.5625C6.321 8.74876 6.125 8.9448 6.125 9.18636V10.0616C6.125 10.3033 6.321 10.4992 6.5625 10.4992H7.4375C7.679 10.4992 7.875 10.3033 7.875 10.0616V9.18636C7.875 8.94502 7.679 8.74876 7.4375 8.74876ZM7.4375 5.24815H6.5625C6.321 5.24815 6.125 5.4442 6.125 5.68576V6.56096C6.125 6.80252 6.321 6.99856 6.5625 6.99856H7.4375C7.679 6.99856 7.875 6.80252 7.875 6.56096V5.68576C7.875 5.44398 7.679 5.24815 7.4375 5.24815ZM3.9375 5.24815H3.0625C2.821 5.24815 2.625 5.4442 2.625 5.68576V6.56096C2.625 6.80252 2.821 6.99856 3.0625 6.99856H3.9375C4.179 6.99856 4.375 6.80252 4.375 6.56096V5.68576C4.375 5.44398 4.179 5.24815 3.9375 5.24815ZM3.9375 8.74876H3.0625C2.821 8.74876 2.625 8.9448 2.625 9.18636V10.0616C2.625 10.3033 2.821 10.4992 3.0625 10.4992H3.9375C4.179 10.4992 4.375 10.3033 4.375 10.0616V9.18636C4.375 8.94502 4.179 8.74876 3.9375 8.74876Z" fill="white"/></svg>
                <span>${nowYear}년 ${nowMonth}월 ${nowDate}일 ${week[now.getDay()]}요일</span>
            </div>
        </div>
      `);
                }

                try {
                    // add question
                    $(nutcrackerMessageArea).append(`
        <div class="message q">
            <div class="thumbnail"></div>
            <div class="item">
                <div class="txt">
                    <div class="answer"><span>${nutcrackerFAQData[index].q}</span></div>
                </div>
            </div>
        </div>
      `);

                    // move to added question height
                    nutcrackerMessageBoxScrollDown();

                    // add answer spinner
                    setTimeout(() => {
                        $(nutcrackerMessageArea).append(`
          <div class="message a">
              <div class="thumbnail"></div>
              <div class="item">
                  <span class="name">청맥병원</span>
                  <div class="txt lastItem">
                      <div class="spinner"><span></span><span></span><span></span></div>
                  </div>
              </div>
          </div>
        `);

                        // move to added question height
                        nutcrackerMessageBoxScrollDown();
                    }, 600);

                    // replace spinners with answers
                    setTimeout(() => {
                        $('.message .spinner').remove();

                        const answerText = nutcrackerFAQData[index].a;
                        let answerHtml = `<div class="answer"><span>${answerText}</span></div>`;

                        // check if the answer contains a link
                        const urlRegex = /(https?:\/\/[^\s]+)/g;
                        const match = answerText.match(urlRegex);
                        if (match) {
                            const url = match[0];
                            answerHtml = answerText.replace(url, `<a href="${url}" target="_blank">${url}</a>`);
                            answerHtml = `<div class="answer"><span>${answerHtml}</span></div>`;
                        }

                        $('.message .lastItem').append(answerHtml);
                    }, 2000);

                    // .lastITem class remove & preparing for additional question events
                    setTimeout(() => {
                        const lastItem = document.querySelector('.lastItem');
                        lastItem.classList.remove('lastItem');

                        nutcrackerMessageBoxScrollDown();

                        isFirstAddition = false;
                        isLoading = false;
                    }, 2010);

                    // question disabled
                    const selectedButtonRealIndex = index + 1;
                    $(`#nutcrackerFAQ .qNaList li:nth-child(${selectedButtonRealIndex})`).attr('onclick', '').attr("disabled", true);
                } catch (e) {
                    console.error(e);
                }
            }
        }

        const nutcrackerMessageBoxScrollDown = () => {
            if ( nutcrackerMessageArea ) {
                setTimeout(() => {
                    nutcrackerMessageArea.scrollTop = document.body.scrollHeight + 4;
                }, 100);
            }
        }
    </script>
    <!-- E -- 2025-08-26 추가: 호두까기증후군 자주하는 질문 TOP 4 -->
</div>

<script type='text/javascript' src='<?=JS_URL?>/jquery.waypoints.min.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/ScrollToPlugin.min.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/skrollr.min.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/SplitTextmin.js'></script>
<script type='text/javascript' src='<?=JS_URL?>/sub.js'></script>
<script type="text/javascript" src="<?=JS_URL?>/medical.js"></script>
<script>
    let anime_dura = 0;
    let scrollPosition = 0;
</script>

<?php
include_once('../footer.php');
?>
