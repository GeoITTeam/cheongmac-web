<?php
$care_ss_id = isset($_SESSION['ss_id'])
    ? $_SESSION['ss_id']
    : '';

$care_ss_seq = isset($_SESSION['ss_seq'])
    ? (int) $_SESSION['ss_seq']
    : 0;

$care_is_logged_in = ($care_ss_id !== '');
?>

<script>
    var careIsLoggedIn = <?php echo $care_is_logged_in ? 'true' : 'false'; ?>;
    var careMemberSeq = <?php echo $care_ss_seq; ?>;
    let checkCareScroll = $(document).scrollTop();

    // 뒤로가기 커스텀 이벤트 기능 저장용
    let backControl = null;
    let callbackFunction = null;
    let maskWidth  = window.document.body.clientWidth;

    // 중복 모달 체크
    let checkVideo = false;
    let checkCurrentTime;
    let checkFullScreen = false;

    function care_close(obj){
        // 변수 관리
        let modal_wrap = document.getElementById('care_modal_wrap');
        let modal_obj = document.getElementById(obj);

        // 실행
        modal_wrap.classList.remove('on');
        $('.care_preview_login').removeClass('on');
        $('.care_preview_hidden').removeClass('on');
        $('.care_prev_next').removeClass('preview');
        $('html, body').css({'overflow': '', 'height': ''});
        window.scrollTo(0,checkCareScroll);

        // 뒤로가기 커스텀 이벤트 제거
        if(maskWidth <= 1140){
            window.removeEventListener('popstate', callbackFunction);
            backControl = null;
            callbackFunction = null;
            // 비디오 끄기
            if($('#img_contents1_m').hasClass('hide')){
                document.getElementById("video_contents1_m").pause();
            }
            let loginCheck = careIsLoggedIn;
            if(!loginCheck){
                clearInterval(checkCurrentTime);
            }
        }else{
            // 비디오 끄기
            if($('#img_contents1_pc').hasClass('hide')){
                document.getElementById("video_contents1_pc").pause();
            }
            let loginCheck = careIsLoggedIn;
            if(!loginCheck){
                clearInterval(checkCurrentTime);
            }
        }

        setTimeout(function() {
            modal_wrap.style.display = 'none';
            modal_obj.style.display = 'none';
            if(checkCareScroll != 0){
                $("#header").removeClass("transparent");
                $("#header").removeClass("type2");
            }else{
                $("#header").addClass("transparent");
                $("#header").addClass("type2");
            }
        }, 300);

        // add: 2023.07.27
        const careVideoIframe = document.querySelector("#careVideo iframe");
        if ( careVideoIframe ) {
            careVideoIframe.remove();
        }
    }

    // 2023.08.02 Add: 파라미터 추가 로직
    function addUrlParameter(key, value) {
        let currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set(key, value);
        window.history.pushState({path:currentUrl.toString()}, '', currentUrl.toString());
    }

    function care_modal_open(obj, seq, oddAndEven = 1) {
        // 2023.08.02 Add: 파라미터 추가 로직
        addUrlParameter("open", `${seq}`);

        // 변수 관리
        let modal_wrap = document.getElementById('care_modal_wrap');
        let modal_wrap_jquery = $('#care_modal_wrap');
        let modal_close = document.getElementById("care_close");
        let modal_obj = document.getElementById(obj);

        // 실행 및 재실행
        if(!checkVideo){
            if( modal_wrap.style.display == 'block'){

                modal_wrap.classList.remove('on');
                $('.care_preview_login').removeClass('on');
                $('.care_preview_hidden').removeClass('on');
                $('.care_prev_next').removeClass('preview');

                modal_wrap.style.display = 'none';
                modal_obj.style.display = 'none';


                setTimeout(function() {
                    modal_wrap.style.display = 'block';
                    modal_obj.style.display = 'block';
                }, 100);


            }else{
                modal_wrap.style.display = 'block';
                modal_obj.style.display = 'block';
            }

            // 뒤로가기 커스텀 이벤트 제거
            if(maskWidth <= 1140) {
                window.removeEventListener('popstate', callbackFunction);
                backControl = null;
                callbackFunction = null;

                // 뒤로가기 커스텀 이벤트 처리
                callbackFunction = function () {
                    care_close(obj);
                }

                // 뒤로가기 커스텀 이벤트 감지
                backControl = function (callbackFunction) {
                    // 2023.08.02 주석: 뒤로가기 기능 중지
                    // history.pushState({page: "saveURL"}, document.title, location.pathname);

                    // 뒤로가기 커스텀 이벤트 추가
                    window.addEventListener('popstate', callbackFunction);
                }

                // 실행
                backControl(callbackFunction);
            }

            // 랜더링
            setTimeout(function() {
                modal_wrap.classList.add('on');
            }, 300);
            setTimeout(function() {
                careView(seq, oddAndEven);
            }, 300);


            // 기능추가: 영역외 클릭시 닫기
            window.onclick = function(event) {
                if (event.target == modal_wrap) {
                    care_close(obj);
                }
            }

            // 기능추가: 닫기
            modal_close.onclick = function() {
                care_close(obj);
            };

            // 기능추가: 스크롤 기능 막기
            checkCareScroll = $(document).scrollTop();
            $('html, body').css({'overflow': 'hidden', 'height': '100%'});
            modal_wrap_jquery.on('scroll touchmove mousewheel', function(event) {
                if (event.target == modal_wrap) {
                    event.preventDefault();
                    event.stopPropagation();
                    return false;
                }else{
                    return true;
                }
            });

        }
    }

    let rectHeight = 16;

    function heartProgress(percents){

        let yValue = rectHeight - rectHeight * (percents / 100);

        if(percents == 0){
            yValue = rectHeight + 10;
        }
        if(percents >= 100){
            yValue = -3;
        }

        let heartSvg = "" +
            "<span class=\"heart\">" +
            "        <span class=\"heart_border\"></span>" +
            "        <span class=\"heart_wave\">" +
            "           <span class=\"wave-one\" style=\"top:" + yValue + "px;\"></span>" +
            "        </span>" +
            "</span>" +
            "";


        return heartSvg;
    }

    /**
     * YouTube 영상 ID 또는 URL에서 11자리 영상 ID를 추출합니다.
     */
    function extractYoutubeVideoId(source) {
        const value = String(source || '').trim();

        if (!value) {
            return '';
        }

        if (/^[a-zA-Z0-9_-]{11}$/.test(value)) {
            return value;
        }

        try {
            const parsedUrl = new URL(
                value,
                window.location.origin
            );

            const hostname = parsedUrl.hostname
                .replace(/^www\./, '')
                .toLowerCase();

            if (hostname === 'youtu.be') {
                const shortId = parsedUrl.pathname
                    .split('/')
                    .filter(Boolean)[0] || '';

                return /^[a-zA-Z0-9_-]{11}$/.test(shortId)
                    ? shortId
                    : '';
            }

            if (
                hostname === 'youtube.com' ||
                hostname === 'm.youtube.com' ||
                hostname === 'music.youtube.com' ||
                hostname === 'youtube-nocookie.com'
            ) {
                const watchId = parsedUrl.searchParams.get('v');

                if (/^[a-zA-Z0-9_-]{11}$/.test(watchId || '')) {
                    return watchId;
                }

                const pathParts = parsedUrl.pathname
                    .split('/')
                    .filter(Boolean);

                const targetIndex = pathParts.findIndex(
                    function(part) {
                        return (
                            part === 'embed' ||
                            part === 'shorts' ||
                            part === 'live'
                        );
                    }
                );

                if (
                    targetIndex >= 0 &&
                    /^[a-zA-Z0-9_-]{11}$/.test(
                        pathParts[targetIndex + 1] || ''
                    )
                ) {
                    return pathParts[targetIndex + 1];
                }
            }
        } catch (error) {
            return '';
        }

        return '';
    }

    /**
     * DB contents HTML 문자열의 #careVideo iframe에서 YouTube ID를 추출합니다.
     */
    function getCareVideoYoutubeId(contents) {
        const html = String(contents || '').trim();

        if (!html) {
            return '';
        }

        try {
            const parser = new DOMParser();
            const documentObject = parser.parseFromString(
                html,
                'text/html'
            );

            const iframe = documentObject.querySelector(
                '#careVideo iframe[src]'
            );

            if (!iframe) {
                return '';
            }

            return extractYoutubeVideoId(
                iframe.getAttribute('src') || ''
            );
        } catch (error) {
            console.error(
                'careVideo YouTube 정보를 읽지 못했습니다.',
                error
            );

            return '';
        }
    }

    /**
     * 히어로 API에 contents가 없으면 영상 표시 대상에 한해 상세 API에서 보완합니다.
     */
    async function enrichCareHeroYoutubeData(heroItems) {
        return Promise.all(
            heroItems.map(async function(item) {
                const enrichedItem = Object.assign({}, item);
                let contents = String(enrichedItem.contents || '');
                let youtubeVideoId = getCareVideoYoutubeId(contents);

                // 히어로 응답에 contents가 빠져 있으면 상세 API에서 DB contents를 보완합니다.
                // detailVideoUrl 값과 무관하게 관리자 본문에 YouTube iframe만 있는 데이터도 지원합니다.
                if (
                    !youtubeVideoId &&
                    enrichedItem.seq
                ) {
                    try {
                        const detailResponse = await axios.get(
                            '<?=BACKEND_PAGE2?>/reviews/prev/next/seq/' +
                            encodeURIComponent(enrichedItem.seq),
                            {
                                headers: {
                                    accept: 'application/json'
                                }
                            }
                        );

                        const currentData =
                            detailResponse &&
                            detailResponse.data &&
                            detailResponse.data.current
                                ? detailResponse.data.current
                                : {};

                        contents = String(currentData.contents || '');
                        youtubeVideoId = getCareVideoYoutubeId(contents);

                        if (contents) {
                            enrichedItem.contents = contents;
                        }
                    } catch (error) {
                        console.warn(
                            '히어로 영상 contents 조회 실패:',
                            enrichedItem.seq,
                            error
                        );
                    }
                }

                // detailVideoUrl 자체가 YouTube URL이나 ID인 이전 데이터도 지원합니다.
                if (!youtubeVideoId) {
                    youtubeVideoId = extractYoutubeVideoId(
                        enrichedItem.detailVideoUrl
                    );
                }

                enrichedItem.careYoutubeVideoId = youtubeVideoId;

                return enrichedItem;
            })
        );
    }

    let care_hero_content = null;
    let careHeroRequest = null;
    let careHeroRendered = false;
    let careHeroData = [];
    let careHeroMode = null;
    let careHeroShouldDisplay = true;
    let careHeroResizeTimer = null;

    // 드래그가 끝난 직후 발생하는 click으로 모달이 열리지 않도록 차단합니다.
    let careHeroPointerStartX = 0;
    let careHeroPointerStartY = 0;
    let careHeroPointerActive = false;
    let careHeroPointerMoved = false;
    let careHeroSuppressClickUntil = 0;

    function getCareHeroMode() {
        return window.innerWidth >= 1140
            ? 'desktop'
            : 'mobile';
    }

    function getCareHeroPointerPosition(event) {
        const originalEvent = event && event.originalEvent
            ? event.originalEvent
            : event;

        if (
            originalEvent &&
            originalEvent.touches &&
            originalEvent.touches.length > 0
        ) {
            return {
                x: originalEvent.touches[0].clientX,
                y: originalEvent.touches[0].clientY,
            };
        }

        if (
            originalEvent &&
            originalEvent.changedTouches &&
            originalEvent.changedTouches.length > 0
        ) {
            return {
                x: originalEvent.changedTouches[0].clientX,
                y: originalEvent.changedTouches[0].clientY,
            };
        }

        return {
            x: originalEvent && typeof originalEvent.clientX === 'number'
                ? originalEvent.clientX
                : 0,
            y: originalEvent && typeof originalEvent.clientY === 'number'
                ? originalEvent.clientY
                : 0,
        };
    }

    function suppressCareHeroClick(duration = 500) {
        careHeroSuppressClickUntil = Math.max(
            careHeroSuppressClickUntil,
            Date.now() + duration
        );
    }

    function careHeroOpen(event, seq) {
        if (
            careHeroPointerMoved ||
            Date.now() < careHeroSuppressClickUntil
        ) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }

            return false;
        }

        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        const careSeq = Number(seq);

        if (!Number.isFinite(careSeq) || careSeq <= 0) {
            console.error(
                '치료후기 번호가 올바르지 않습니다.',
                seq
            );

            return false;
        }

        care_modal_open(
            'care_view',
            String(careSeq)
        );

        return false;
    }

    /**
     * 치료후기 영상 로그인 여부를 확인합니다.
     * 비회원이면 영상을 열지 않고 로그인 안내만 표시합니다.
     */
    function requireCareVideoLogin() {
        if (careIsLoggedIn) {
            return true;
        }

        if (window.confirm(
            "후기 영상은 로그인 후 확인하실 수 있습니다.\n" +
            "로그인 하시겠습니까?"
        )) {
            window.location.href = '/10/02.php';
        }

        return false;
    }

    function careHeroVideoOpen(event, videoId, seq) {
        if (
            careHeroPointerMoved ||
            Date.now() < careHeroSuppressClickUntil
        ) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }

            return false;
        }

        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        // 비회원은 영상 모달을 만들지 않고 로그인 안내만 표시합니다.
        if (!requireCareVideoLogin()) {
            return false;
        }

        if (!youtubeVideoOpen(videoId)) {
            return false;
        }

        if (seq) {
            addUrlParameter('open', String(seq));
        }

        return false;
    }

    function bindCareHeroDragGuard(container) {
        const $container = $(container);
        const $document = $(document);

        function finishCareHeroPointer() {
            if (!careHeroPointerActive) {
                return;
            }

            careHeroPointerActive = false;

            if (careHeroPointerMoved) {
                suppressCareHeroClick();
            }

            // mouseup/touchend 다음에 발생하는 click까지는 이동 여부를 유지합니다.
            window.setTimeout(function() {
                careHeroPointerMoved = false;
            }, 0);
        }

        $container
            .off('.careHeroDragGuard')
            .on(
                'mousedown.careHeroDragGuard touchstart.careHeroDragGuard',
                function(event) {
                    const position = getCareHeroPointerPosition(event);

                    careHeroPointerActive = true;
                    careHeroPointerStartX = position.x;
                    careHeroPointerStartY = position.y;
                    careHeroPointerMoved = false;
                }
            )
            .on(
                'mousemove.careHeroDragGuard touchmove.careHeroDragGuard',
                function(event) {
                    /*
                     * 마우스 버튼이나 손가락을 누른 상태에서 이동한 경우만
                     * 드래그로 판정합니다. 단순 hover 이동은 클릭을 차단하지 않습니다.
                     */
                    if (!careHeroPointerActive) {
                        return;
                    }

                    const position = getCareHeroPointerPosition(event);
                    const distanceX = Math.abs(
                        position.x - careHeroPointerStartX
                    );
                    const distanceY = Math.abs(
                        position.y - careHeroPointerStartY
                    );

                    // 세로 스크롤과 구분하기 위해 가로 이동이 6px을 넘은 경우만
                    // 슬라이드 드래그로 판정합니다.
                    if (distanceX > 6 && distanceX > distanceY) {
                        careHeroPointerMoved = true;
                        suppressCareHeroClick();
                    }
                }
            )
            .on(
                'mouseup.careHeroDragGuard touchend.careHeroDragGuard touchcancel.careHeroDragGuard',
                finishCareHeroPointer
            )
            .on(
                'dragstart.careHeroDragGuard',
                'img',
                function(event) {
                    event.preventDefault();
                    return false;
                }
            );

        /*
         * 드래그 도중 컨테이너 밖에서 버튼을 놓아도 상태가 남지 않도록
         * document 단계에서도 종료 이벤트를 받습니다.
         */
        $document
            .off('.careHeroDragGuardDocument')
            .on(
                'mouseup.careHeroDragGuardDocument touchend.careHeroDragGuardDocument touchcancel.careHeroDragGuardDocument',
                finishCareHeroPointer
            );
    }

    function getCareHeroCreatedAtRaw(item) {
        if (!item || typeof item !== 'object') {
            return null;
        }

        return item.createdAt ??
            item.created_at ??
            item.createdDate ??
            item.created_date ??
            item.regDate ??
            item.reg_date ??
            null;
    }

    function getCareHeroCreatedAtTime(item) {
        const rawValue = getCareHeroCreatedAtRaw(item);

        if (rawValue === null || rawValue === undefined || rawValue === '') {
            return 0;
        }

        if (typeof rawValue === 'number' && Number.isFinite(rawValue)) {
            // 초 단위 Unix timestamp도 밀리초로 변환합니다.
            return rawValue < 100000000000
                ? rawValue * 1000
                : rawValue;
        }

        if (Array.isArray(rawValue) && rawValue.length >= 3) {
            const year = Number(rawValue[0]);
            const month = Number(rawValue[1]);
            const day = Number(rawValue[2]);
            const hour = Number(rawValue[3] || 0);
            const minute = Number(rawValue[4] || 0);
            const second = Number(rawValue[5] || 0);
            const millisecond = Number(rawValue[6] || 0);

            const arrayTimestamp = new Date(
                year,
                month - 1,
                day,
                hour,
                minute,
                second,
                millisecond
            ).getTime();

            return Number.isFinite(arrayTimestamp)
                ? arrayTimestamp
                : 0;
        }

        const text = String(rawValue).trim();

        if (/^\d{10,13}$/.test(text)) {
            const numericTimestamp = Number(text);

            return text.length === 10
                ? numericTimestamp * 1000
                : numericTimestamp;
        }

        // 시간대가 명시된 ISO 문자열은 브라우저 기본 파서를 사용합니다.
        if (/(Z|[+-]\d{2}:?\d{2})$/i.test(text)) {
            const timezoneTimestamp = Date.parse(text);

            if (!Number.isNaN(timezoneTimestamp)) {
                return timezoneTimestamp;
            }
        }

        // Safari에서도 확실히 처리되도록 날짜 구성 요소를 직접 파싱합니다.
        const dateMatch = text.match(
            /^(\d{4})[-/.](\d{1,2})[-/.](\d{1,2})(?:[T\s]+(\d{1,2})(?::(\d{1,2}))?(?::(\d{1,2}))?(?:\.(\d{1,3}))?)?/
        );

        if (dateMatch) {
            const millisecondText = String(dateMatch[7] || '0')
                .padEnd(3, '0')
                .slice(0, 3);

            const parsedTimestamp = new Date(
                Number(dateMatch[1]),
                Number(dateMatch[2]) - 1,
                Number(dateMatch[3]),
                Number(dateMatch[4] || 0),
                Number(dateMatch[5] || 0),
                Number(dateMatch[6] || 0),
                Number(millisecondText)
            ).getTime();

            if (Number.isFinite(parsedTimestamp)) {
                return parsedTimestamp;
            }
        }

        const fallbackTimestamp = Date.parse(text.replace(' ', 'T'));

        return Number.isNaN(fallbackTimestamp)
            ? 0
            : fallbackTimestamp;
    }

    function sortCareHeroDataByNewest(data) {
        return data
            .map(function(item, originalIndex) {
                return {
                    item: item,
                    originalIndex: originalIndex,
                    createdAtTime: getCareHeroCreatedAtTime(item),
                    seq: Number(item && item.seq ? item.seq : 0),
                };
            })
            .sort(function(a, b) {
                if (a.createdAtTime !== b.createdAtTime) {
                    return b.createdAtTime - a.createdAtTime;
                }

                if (a.seq !== b.seq) {
                    return b.seq - a.seq;
                }

                return a.originalIndex - b.originalIndex;
            })
            .map(function(entry) {
                return entry.item;
            });
    }

    function destroyCareHeroSwiper() {
        if (
            care_hero_content &&
            typeof care_hero_content.destroy === 'function' &&
            !care_hero_content.destroyed
        ) {
            care_hero_content.destroy(true, true);
        }

        care_hero_content = null;
        careHeroMode = null;
    }

    function bindCareHeroProgress() {
        if (!care_hero_content) {
            return;
        }

        const $pagination = $('#care_hero .swiper-pagination');
        const arrayHeroId = $pagination.children(
            '.swiper_width.swiper-pagination-bullet'
        );

        let remainNum = 0;
        let prevNum = 0;
        let reverseCheck = false;

        care_hero_content.on('slideChange', function(e) {
            remainNum =
                typeof e.realIndex === 'number'
                    ? e.realIndex
                    : e.activeIndex;

            if (remainNum < 0) {
                remainNum = 0;
            }

            if (remainNum >= arrayHeroId.length) {
                remainNum = arrayHeroId.length - 1;
            }

            if (remainNum !== prevNum) {
                if (
                    $pagination
                        .children(':eq(' + remainNum + ')')
                        .hasClass('on')
                ) {
                    reverseCheck = false;
                } else {
                    reverseCheck = true;
                }

                for (let i = 0; i < arrayHeroId.length; i++) {
                    const $bullet = $pagination.children(':eq(' + i + ')');

                    if (i < remainNum) {
                        if (reverseCheck) {
                            $bullet.addClass('on');
                        } else {
                            $bullet.removeClass('on');
                        }
                    }

                    if (i >= remainNum) {
                        if (reverseCheck) {
                            $bullet.removeClass('on');
                        } else {
                            $bullet.addClass('on');
                        }
                    }
                }
            } else {
                const $currentBullet = $pagination.children(
                    ':eq(' + remainNum + ')'
                );

                if (reverseCheck) {
                    $currentBullet.addClass('on');
                } else {
                    $currentBullet.removeClass('on');
                }
            }

            prevNum = remainNum;
        });
    }

    function bindCareHeroControls() {
        $('#swiper-button-toggle')
            .off('click.careHero')
            .on('click.careHero', function() {
                if (
                    !care_hero_content ||
                    !care_hero_content.autoplay
                ) {
                    return;
                }

                if ($(this).hasClass('off')) {
                    $(this).removeClass('off');
                    care_hero_content.autoplay.start();
                } else {
                    $(this).addClass('off');
                    care_hero_content.autoplay.stop();
                }
            });
    }

    function updateCareHeroPaginationWidth() {
        const heroCount = careHeroData.length;

        if (heroCount <= 0) {
            return;
        }

        $('#care_hero .swiper_width').css(
            'width',
            'calc((100% / ' + heroCount + ') - 20px)'
        );
    }

    function updateCareHeroAfterImageLoad() {
        const $heroImages = $('#swiper-hero img.hero_img');

        $heroImages
            .off('.careHeroImage')
            .each(function() {
                const image = this;

                if (image.complete) {
                    if (
                        care_hero_content &&
                        typeof care_hero_content.update === 'function'
                    ) {
                        care_hero_content.update();
                    }

                    return;
                }

                $(image).one(
                    'load.careHeroImage error.careHeroImage',
                    function() {
                        if (
                            care_hero_content &&
                            typeof care_hero_content.update === 'function'
                        ) {
                            care_hero_content.update();
                        }
                    }
                );
            });
    }

    function care_hero_slide(initialIndex = 0) {
        const container = document.querySelector(
            '#care_renew_list .care_hero_content'
        );

        if (
            !container ||
            !container.querySelector('.swiper-slide')
        ) {
            return null;
        }

        const slideCount = container.querySelectorAll(
            '.swiper-slide'
        ).length;

        const mode = getCareHeroMode();
        const isDesktop = mode === 'desktop';
        const safeInitialIndex = Math.max(
            0,
            Math.min(initialIndex, slideCount - 1)
        );

        destroyCareHeroSwiper();

        careHeroMode = mode;

        care_hero_content = new Swiper(container, {
            initialSlide: safeInitialIndex,

            // loop 복제 슬라이드 때문에 첫 아이템이 중복 노출되는 현상을 방지합니다.
            loop: false,
            rewind: slideCount > 1,

            effect: isDesktop ? 'fade' : 'slide',
            fadeEffect: {
                crossFade: true,
            },

            slidesPerView: isDesktop ? 1 : 1.2,
            centeredSlides: !isDesktop,
            spaceBetween: 20,

            // 모바일 터치 스와이프와 PC 마우스 드래그를 모두 허용합니다.
            grabCursor: true,
            allowTouchMove: true,
            simulateTouch: true,
            touchRatio: 1,

            // 클릭 차단은 bindCareHeroDragGuard()에서 직접 처리합니다.
            // Swiper가 실제 버튼/텍스트 클릭을 가로채지 않도록 합니다.
            preventClicks: false,
            preventClicksPropagation: false,
            slideToClickedSlide: false,

            // 짧은 터치나 클릭이 슬라이드 이동으로 잘못 인식되는 것을 줄입니다.
            threshold: 6,
            touchAngle: 45,

            speed: 1000,
            watchOverflow: true,

            autoplay: slideCount > 1
                ? {
                    delay: 4000,
                    disableOnInteraction: false,
                    waitForTransition: true,
                }
                : false,

            pagination: {
                el: container.querySelector('.swiper-pagination'),
                type: 'bullets',
                clickable: true,
                dynamicBullets: false,

                renderBullet: function(index, className) {
                    return (
                        '<span class="swiper_width ' +
                        className +
                        '"></span>'
                    );
                },
            },

            on: {
                sliderMove: function() {
                    careHeroPointerMoved = true;
                    suppressCareHeroClick();
                },
                touchEnd: function() {
                    if (careHeroPointerMoved) {
                        suppressCareHeroClick();
                    }
                },
            },
        });

        bindCareHeroDragGuard(container);
        bindCareHeroControls();
        bindCareHeroProgress();
        updateCareHeroPaginationWidth();
        updateCareHeroAfterImageLoad();

        requestAnimationFrame(function() {
            if (
                care_hero_content &&
                typeof care_hero_content.update === 'function'
            ) {
                care_hero_content.update();
            }
        });

        return care_hero_content;
    }

    function initializeCareHeroSwiper(initialIndex = 0) {
        if (
            !careHeroRendered ||
            !$('#care_hero').is(':visible')
        ) {
            return null;
        }

        return care_hero_slide(initialIndex);
    }

    function setCareHeroVisibility(shouldShow, animate = false) {
        const $careHero = $('#care_hero');

        careHeroShouldDisplay = shouldShow;
        $careHero.stop(true, true);

        if (!shouldShow) {
            if (
                care_hero_content &&
                care_hero_content.autoplay
            ) {
                care_hero_content.autoplay.stop();
            }

            if (animate) {
                $careHero.slideUp(250);
            } else {
                $careHero.hide();
            }

            return;
        }

        const afterShow = function() {
            if (!careHeroRendered) {
                return;
            }

            const nextMode = getCareHeroMode();

            if (!care_hero_content) {
                initializeCareHeroSwiper(0);
                return;
            }

            if (nextMode !== careHeroMode) {
                const currentIndex =
                    typeof care_hero_content.realIndex === 'number'
                        ? care_hero_content.realIndex
                        : care_hero_content.activeIndex;

                initializeCareHeroSwiper(currentIndex);
                return;
            }

            if (
                typeof care_hero_content.update === 'function'
            ) {
                care_hero_content.update();
            }

            if (
                care_hero_content.autoplay &&
                !$('#swiper-button-toggle').hasClass('off')
            ) {
                care_hero_content.autoplay.start();
            }
        };

        if (animate && !$careHero.is(':visible')) {
            $careHero.slideDown(250, afterShow);
        } else {
            $careHero.show();
            afterShow();
        }
    }

    function careHero(checkDisplay) {
        const shouldDisplay = checkDisplay !== false;

        careHeroShouldDisplay = shouldDisplay;

        if (careHeroRendered) {
            setCareHeroVisibility(shouldDisplay, false);

            return Promise.resolve(careHeroData);
        }

        if (careHeroRequest) {
            return careHeroRequest;
        }

        let heroId = $('#swiper-hero');
        let dataURL = '<?=BACKEND_PAGE2?>/reviews/careReview/hero';

        careHeroRequest = axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json'
                }
            })
            .then(async (res) => {
                const responseHeroData = Array.isArray(res.data)
                    ? res.data
                    : [];

                // createdAt을 직접 파싱하여 최신 데이터가 먼저 오도록 정렬합니다.
                // 원본 응답 배열은 변경하지 않고 새 배열을 반환합니다.
                let heroDataActive = sortCareHeroDataByNewest(
                    responseHeroData
                );

                heroDataActive = await enrichCareHeroYoutubeData(
                    heroDataActive
                );

                careHeroData = heroDataActive;
                let insertHeroData = "";

                // 이미 최신순으로 정렬했으므로 앞에서부터 출력합니다.
                for (let i = 0; i < heroDataActive.length; i++) {
                    // 글자 나누기
                    let titleSplit = heroDataActive[i].subject.split(']');

                    if(titleSplit[0] != heroDataActive[i].subject){
                        titleSplit[0] = titleSplit[0].substr(1,titleSplit[1].length);
                        titleSplit[0] = titleSplit[0].replace('환자님','');
                        titleSplit[0] = titleSplit[0].replace(' 환자님','');
                        titleSplit[1] = titleSplit[1].substr(0,titleSplit[1].length);
                    }else{
                        titleSplit[0] = "청맥외과";
                        titleSplit[1] = heroDataActive[i].subject;
                    }

                    let drowstyle = heroDataActive[i].likes;
                    if(drowstyle > 100){
                        drowstyle = 100;
                    }


                    // 히어로 문장 줄이기
                    let prewviewTitle = heroDataActive[i].description;

                    // 관리자에서 contents에 저장한 #careVideo iframe의 YouTube ID
                    const careYoutubeVideoId = String(
                        heroDataActive[i].careYoutubeVideoId || ''
                    ).trim();

                    // 랜더링
                    insertHeroData += "" +
                        "<div class=\"swiper-slide\">" +
                        "   <div class=\"like_area\" onclick=\"event.stopPropagation(); InsertLike(" + heroDataActive[i].seq + "); return false;\">" +
                        "       <span id=\"hero_like_num_" + heroDataActive[i].seq + "\" class=\"list_likes\">";
                    insertHeroData += heartProgress(drowstyle) + "<span class=\'like_text\'>" + heroDataActive[i].likes;
                    insertHeroData += "" +
                        "       </span></span>" +
                        "   </div>";
                    insertHeroData += "" +
                        "   <img class=\"hero_img\" draggable=\"false\" src=\"" + heroDataActive[i].heroUrl + "\" onclick=\"return careHeroOpen(event, \'" + heroDataActive[i].seq + "\');\">";
                    insertHeroData += "" +
                        "   <div class=\"hero_data_mix_blend\"></div>";
                    // 비디오 모달기능 처리
                    maskWidth = window.document.body.clientWidth;

                    let loginCheck = careIsLoggedIn;
                    insertHeroData += "" +
                        "   <div class=\"hero_data\" onclick=\"return careHeroOpen(event, \'" + heroDataActive[i].seq + "\');\">";
                    if(careYoutubeVideoId !== '' && maskWidth <= 1140){
                        insertHeroData += "" +
                            "   <div class=\"hero_video\"></div>";
                    }
                    insertHeroData += "" +
                        "       <p class=\"data_name\">" + titleSplit[0].substr(0,1) + "<span class=\"ic_hidden_w\"></span>" + titleSplit[0].substr(2,titleSplit[1].length) +" 환자님<span class=\"ic_hidden_text\">의 이야기</span>" +
                        "      </p>"+
                        "       <h2 class=\"data_title\">" +
                        "       <a>" +
                        "               <p class=\"title_color\">" + titleSplit[1] + "</p>" +
                        "           </a>" +
                        "       </h2>" +
                        "       <h3 class=\"data_contents\">" + prewviewTitle +
                        "      </h3>" +
                        "       <button type=\"button\" class=\"s_data_btn\" onclick=\"return careHeroOpen(event, '" + heroDataActive[i].seq + "');\">" +
                        "           <span class=\"icon_arrow\" aria-hidden=\"true\"></span>" +
                        "           <span class=\"s_data_btn_text\">글 보기</span>" +
                        "       </button>";

                    if(careYoutubeVideoId !== ''){
                        insertHeroData += "" +
                            "<button type=\"button\" class=\"s_data_btn video\" onclick=\"return careHeroVideoOpen(event, '" + careYoutubeVideoId + "', '" + heroDataActive[i].seq + "');\">" +
                            "   <span class=\"icon_arrow\" aria-hidden=\"true\"></span>" +
                            "   <span class=\"s_data_btn_text\">영상 보기</span>" +
                            "</button>";
                    }
                    insertHeroData += "" +
                        "       <p class=\"data_notice\">" +
                        "<span class=\"notice_hit\">조회수 " + Number(heroDataActive[i].ref).toLocaleString('ko-KR') + "</span>" +
                        "       </p>" +
                        "   </div>" +
                        "</div>";
                }

                heroId.html(insertHeroData);

                careHeroRendered = true;

                if (heroDataActive.length <= 0) {
                    setCareHeroVisibility(false, false);
                    return heroDataActive;
                }

                // 최초 로딩 시에는 slideDown 애니메이션 없이 표시한 뒤 한 번만 초기화합니다.
                setCareHeroVisibility(
                    careHeroShouldDisplay,
                    false
                );

                return heroDataActive;
            })
            .catch((err) => {
                console.log(err);
                return [];
            })
            .finally(() => {
                careHeroRequest = null;
            });

        return careHeroRequest;
    }

    $(window)
        .off(
            'resize.careHeroModule orientationchange.careHeroModule'
        )
        .on(
            'resize.careHeroModule orientationchange.careHeroModule',
            function() {
                clearTimeout(careHeroResizeTimer);

                careHeroResizeTimer = setTimeout(function() {
                    if (
                        !careHeroRendered ||
                        !$('#care_hero').is(':visible')
                    ) {
                        return;
                    }

                    const nextMode = getCareHeroMode();

                    if (
                        care_hero_content &&
                        nextMode === careHeroMode
                    ) {
                        if (
                            typeof care_hero_content.update === 'function'
                        ) {
                            care_hero_content.update();
                        }

                        return;
                    }

                    const currentIndex =
                        care_hero_content &&
                        typeof care_hero_content.realIndex === 'number'
                            ? care_hero_content.realIndex
                            : 0;

                    initializeCareHeroSwiper(currentIndex);
                }, 200);
            }
        );

    function careList(num){
        // 필수 변환 인자
        let list_range = 8;
        if(<?=$list_range? 1 : 0?>){
            list_range = <?=$list_range? $list_range: 8?>;
        }
        let page_range = 10;
        if(<?=$page_range? 1 : 0?>){
            page_range = <?=$page_range? $page_range: 10?>;
        }
        let board_page = num;

        document.form3.care_num.value = num;

        // 모바일에서 2페이지 이상이면 히어로를 숨기고,
        // 1페이지로 돌아오면 기존 Swiper를 재사용합니다.
        if (getCareHeroMode() === 'mobile') {
            if (num > 1) {
                setCareHeroVisibility(false, true);
            } else if (careHeroRendered) {
                setCareHeroVisibility(true, true);
            }
        }

        // 리스트용
        let dataActive = "";
        let dataListID = $('#care_list');
        let dataTotalCountID = $('#row_num');
        let dataURL = '<?=BACKEND_PAGE2?>/reviews/careReview?pageSize=' + list_range + '&pageIndex='+ (board_page - 1);

        // 페이징용
        let pagingListID = $('#paging_list');

        // 결과
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json'
                }
            })
            .then((res) => {

                // 치료후기 총수 및 리스트 가져오기
                dataActive = res.data.data;
                let insertData = "";

                if(dataActive.length> 0){
                    for (let i = 0; i < dataActive.length; i++) {


                        // 글자 나누기
                        let titleSplit = dataActive[i].subject.split(']');
                        let nameuseCheck = false;

                        if(titleSplit[0] != dataActive[i].subject){
                            titleSplit[0] = titleSplit[0].substr(1,titleSplit[1].length);
                            titleSplit[0] = titleSplit[0].replace('환자님','');
                            titleSplit[0] = titleSplit[0].replace(' 환자님','');
                            titleSplit[0] = titleSplit[0].replace('환자','');
                            titleSplit[0] = titleSplit[0].replace(' 환자','');
                            titleSplit[1] = titleSplit[1].substr(0,titleSplit[1].length);
                            nameuseCheck = true;
                        }else{
                            titleSplit[0] = dataActive[i].subject.substr(0,4).replace('님','').trim();
                            titleSplit[1] = dataActive[i].subject;
                        }

                        // 이전 타이틀 내부 이름 정보 히든 처리
                        if(titleSplit[0].trim() == '청맥외과' || titleSplit[0].trim()  == '청맥병원'){
                            nameuseCheck = false;
                        }
                        if(titleSplit[0].trim() == titleSplit[1].substr(0,titleSplit[0].length).replace('님','').trim()){

                            if(titleSplit[0].trim() == '청맥외과' || titleSplit[0].trim()  == '청맥병원'){
                                titleSplit[1] = titleSplit[0] + titleSplit[1].substr(titleSplit[0].length,titleSplit[1].length);
                            }else{
                                titleSplit[0] = titleSplit[0].replace(titleSplit[0].substr(1,1),'ㅇ').trim();
                                titleSplit[1] = titleSplit[0] + titleSplit[1].substr(titleSplit[0].length,titleSplit[1].length);
                            }
                        }

                        // 좋아요 그리기 범위
                        let drowstyle = dataActive[i].likes;
                        if(drowstyle > 100){
                            drowstyle = 100;
                        }

                        // 썸네일 실패시 위치 그림 표현
                        let thumSelect = 1;
                        if((num * list_range - i) % 3 == 1){
                            thumSelect = 1;
                        }else if((num * list_range - i) % 3 == 2){
                            thumSelect = 2;
                        }else{
                            thumSelect = 3;
                        }

                        // 예전 썸네일 정보 삭제
                        let oldThumCheck = false;
                        let urlCheck = dataActive[i].thumbnailUrl.split('/');
                        if(Number(urlCheck[urlCheck.length - 1].substr(0,4).trim()) < 2020
                            && Number(urlCheck[urlCheck.length - 1].substr(0,4).trim()) > 2009){
                            oldThumCheck = true;
                        };

                        // 랜더링
                        insertData += "" +
                            "<div class=\"notiBox\">" +
                            "       <div class=\"cont\">" +
                            "           <span class=\"thumbnail\">" +
                            "               <div class=\"like_area\" onclick=\"InsertLike(" + dataActive[i].seq + ");\">" +
                            "                <span id=\"like_num_" + dataActive[i].seq + "\" class=\"list_likes\">";
                        insertData += heartProgress(drowstyle) + "<span class=\"like_text\">";
                        if(dataActive[i].likes != 0){
                            insertData += dataActive[i].likes;
                        }
                        insertData += "</span>" +
                            "                   </span>" +
                            "             </div>" +
                            "               <a onclick=\"care_modal_open(\'care_view\',\'" + dataActive[i].seq + "\'," + thumSelect + ");\">";
                        if(oldThumCheck) {
                            insertData += "" +
                                "                   <img class=\"thumbnail_img\" src=\"<?=ST_COMMON_URL?>/img_root05_thumb_no_care" + thumSelect + ".png\" onerror=\"this.src='<?=ST_COMMON_URL?>/img_root05_thumb_no_care" + thumSelect + ".png'\">";
                        }else{
                            insertData += "" +
                                "                   <img class=\"thumbnail_img\" src=\"" + dataActive[i].thumbnailUrl + "\" onerror=\"this.src='<?=ST_COMMON_URL?>/img_root05_thumb_no_care" + thumSelect + ".png'\">";
                        }
                        insertData += "" +
                            "               </a>" +
                            "           </span>" +
                            "           <div id=\"view_care_num_" + dataActive[i].seq + "\" class=\"textnail\" onclick=\"care_modal_open(\'care_view\',\'" + dataActive[i].seq + "\', " + thumSelect + ");\">"+
                            "              <h2>" +
                            "                  <a>" +
                            "                       <p>" + titleSplit[1] + "</p>" +
                            "                   </a>" +
                            "              </h2>";
                        if(nameuseCheck){
                            insertData += "" +
                                "              <p class=\"name\">" + titleSplit[0].substr(0,1) + "<span class=\"ic_hidden\"></span>" + titleSplit[0].substr(2,titleSplit[1].length) + " <span class=\"ic_line_enter\">환자님<span class='hidden_text'>의 이야기</span></span>" +
                                "";

                        }else{
                            insertData += "" +
                                "              <p class=\"name\">" + titleSplit[1] +
                                "";
                        }
                        insertData += "" +
                            "              </p>"+
                            "              <p class=\"s_data\">" +
                            "                   <span class=\"date\"> " + dataActive[i].createdAt.substr(0, 10) + "</span>" +
                            "                   <span class=\"bar\">|</span>"+
                            "                   <span class=\"hit\"><img src='https://cheongmac.blob.core.windows.net/page0506/ico-eye-outline.svg' alt='ico-eye-outline' class='ico-hit' />"+ Number(dataActive[i].ref).toLocaleString() +"</span>" +
                            "               </p>" +
                            "               <button class=\"s_data_btn\" onclick=\"care_modal_open(\'care_view\',\'" + dataActive[i].seq + "\', " + thumSelect + ");\">"+
                            "                   <div class=\"icon_arrow\"></div>"+
                            "               </button>"+
                            "           </div>"+
                            "       </div>" +
                            "</div>" +
                            "";
                    }
                }else{
                    insertData = "<div class='no_search'>검색 결과가 없습니다.</div>";
                }

                dataListID.html(insertData);
                dataTotalCountID.html(res.data.count);

                // 페이징 계산 및 데이터 가져오기
                let insertPagingData = "";
                let last_page = 20;
                if (res.data.count % list_range == 0) {
                    last_page = Math.floor(res.data.count / list_range);
                } else {
                    last_page = Math.floor(res.data.count / list_range) + 1;
                }
                let prev_board_page = page_range * (Math.ceil(board_page / page_range)) - page_range;
                let next_board_page = page_range * (Math.ceil(board_page / page_range)) + 1;
                let min_board_page = page_range * (Math.ceil(board_page / page_range) - 1);
                let max_board_page = page_range * (Math.ceil(board_page / page_range));

                if (board_page > page_range) {
                    insertPagingData += "" +
                        "<a onclick=\"careList('1');\">" +
                        "   <img src=\"<?=ST_BTN_URL?>/btn_root05_prv_paging01.png\" alt=\"처음페이지\" class=\"pre\"/>" +
                        "</a>" +
                        "<a onclick=\"careList(\'" + prev_board_page  + "\');\">" +
                        "   <img src=\"<?=ST_BTN_URL?>/btn_root05_prv_paging02.png\" alt=\"이전페이징보기\" class=\"pre\"/>" +
                        "</a>" +
                        "";
                }

                for (let i = 1; i <= last_page; i++) {
                    if (i > min_board_page && i <= max_board_page) {
                        if (board_page == i) {
                            insertPagingData += "" +
                                "<span class=\"on\">" +
                                "   <a>" + i + "</a>" +
                                "</span>"+
                                "";
                        } else {
                            insertPagingData += "" +
                                "<span>" +
                                "   <a onclick=\"careList(\'" + i + "\');\">" + i + "</a>" +
                                "</span>" +
                                "";
                        }
                    }
                }

                if (board_page < last_page - (res.data.count / list_range % page_range) && last_page > page_range) {
                    if ( res.data.count >= 1) {
                        insertPagingData += "" +
                            "<a onclick=\"careList(\'" + next_board_page + "\');\">" +
                            "   <img src=\"<?=ST_BTN_URL?>/btn_root05_next_paging01.png\" alt=\"다음페이징보기\" class=\"next\"/>" +
                            "</a>" +
                            "<a onclick=\"careList(\'" + last_page + "\');\">" +
                            "   <img src=\"<?=ST_BTN_URL?>/btn_root05_next_paging02.png\" alt=\"마지막페이지\" class=\"next\"/>" +
                            "</a>";

                    }
                }

                pagingListID.html(insertPagingData);

            })
            .catch((err) => {
                console.log(err);
            });
    }

    function careView(seq, thumSelect = 1){

        // 필수 변환 인자
        let list_range = 8;
        if(<?=$list_range? 1 : 0?>){
            list_range = <?=$list_range? $list_range: 8?>;
        }

        // 뷰용
        let dataActive = "";
        let dataListID = $('#care_view');
        dataURL = '<?=BACKEND_PAGE2?>/reviews/prev/next/seq/' + seq;
        let insertData = "";

        // 초기화
        dataListID.html(insertData);

        // 결과
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json'
                }
            })
            .then((res) => {

                // 치료후기 세부 정보 가져오기
                dataActive = res.data.current;
                let prevActive = res.data.prev;
                if (!prevActive) {
                    prevActive = '';
                }
                let nextActive = res.data.next;
                if (!nextActive) {
                    nextActive = '';
                }

                const isFromYoutube = dataActive.contents.includes("youtube.com/embed/");

                // 글자 나누기
                let titleSplit = dataActive.subject.split(']');
                let nameuseCheck = false;
                let prevSplit = prevActive != '' ? prevActive.subject.split(']') : '';
                let nextSplit = nextActive != '' ? nextActive.subject.split(']') : '';

                // 현재글 타이틀 처리
                if (titleSplit[0] != dataActive.subject) {
                    titleSplit[0] = titleSplit[0].substr(1, titleSplit[1].length);
                    titleSplit[0] = titleSplit[0].replace('환자님', '');
                    titleSplit[0] = titleSplit[0].replace(' 환자님', '');
                    titleSplit[0] = titleSplit[0].replace('환자', '');
                    titleSplit[0] = titleSplit[0].replace(' 환자', '');
                    titleSplit[1] = titleSplit[1].substr(0, titleSplit[1].length);
                    nameuseCheck = true;
                } else {
                    titleSplit[0] = dataActive.subject.substr(0, 4).replace('님', '').trim();
                    titleSplit[1] = dataActive.subject;
                }

                // 현재글 타이틀 내부 이름 정보 히든 처리
                if (titleSplit[0].trim() == '청맥외과' || titleSplit[0].trim() == '청맥병원') {
                    nameuseCheck = false;
                }
                if (titleSplit[0].trim() == titleSplit[1].substr(0, titleSplit[0].length).replace('님', '').trim()) {

                    if (titleSplit[0].trim() == '청맥외과' || titleSplit[0].trim() == '청맥병원') {
                        titleSplit[1] = titleSplit[0] + titleSplit[1].substr(titleSplit[0].length, titleSplit[1].length);
                    } else {
                        titleSplit[0] = titleSplit[0].replace(titleSplit[0].substr(1, 1), 'ㅇ').trim();
                        titleSplit[1] = titleSplit[0] + titleSplit[1].substr(titleSplit[0].length, titleSplit[1].length);
                    }
                }

                // 이전글 타이틀 처리
                if (prevSplit != '') {
                    if (prevSplit[0] != prevActive.subject) {
                        prevSplit[0] = prevSplit[0].substr(1, prevSplit[1].length);
                        prevSplit[0] = prevSplit[0].replace('환자님', '');
                        prevSplit[0] = prevSplit[0].replace(' 환자님', '');
                        prevSplit[0] = prevSplit[0].replace('환자', '');
                        prevSplit[0] = prevSplit[0].replace(' 환자', '');
                        prevSplit[1] = prevSplit[1].substr(0, prevSplit[1].length);
                    } else {
                        prevSplit[0] = prevActive.subject.substr(0, 4).replace('님', '').trim();
                        prevSplit[1] = prevActive.subject;
                    }
                }

                // 이전 타이틀 내부 이름 정보 히든 처리
                if (prevSplit != '') {
                    if (prevSplit[0].trim() == prevSplit[1].substr(0, prevSplit[0].length).replace('님', '').trim()) {

                        if (prevSplit[0].trim() == '청맥외과' || prevSplit[0] == '청맥병원') {
                            prevSplit[1] = prevSplit[0] + prevSplit[1].substr(prevSplit[0].length, prevSplit[1].length);
                        } else {
                            prevSplit[0] = prevSplit[0].replace(prevSplit[0].substr(1, 1), 'ㅇ').trim();
                            prevSplit[1] = prevSplit[0] + prevSplit[1].substr(prevSplit[0].length, prevSplit[1].length);
                        }

                    }
                }

                // 다음글 타이틀 처리
                if (nextSplit != '') {
                    if (nextSplit[0] != nextActive.subject) {
                        nextSplit[0] = nextSplit[0].substr(1, nextSplit[1].length);
                        nextSplit[0] = nextSplit[0].replace('환자님', '');
                        nextSplit[0] = nextSplit[0].replace(' 환자님', '');
                        nextSplit[0] = nextSplit[0].replace('환자', '');
                        nextSplit[0] = nextSplit[0].replace(' 환자', '');
                        nextSplit[1] = nextSplit[1].substr(0, nextSplit[1].length);
                    } else {
                        nextSplit[0] = nextActive.subject.substr(0, 4).replace('님', '').trim();
                        nextSplit[1] = nextActive.subject;
                    }
                }

                // 다음글 타이틀 내부 이름 정보 히든 처리
                if (nextSplit != '') {
                    if (nextSplit[0].trim() == nextSplit[1].substr(0, nextSplit[0].length).replace('님', '').trim()) {

                        if (nextSplit[0].trim() == '청맥외과' || nextSplit[0] == '청맥병원') {
                            nextSplit[1] = nextSplit[0] + nextSplit[1].substr(nextSplit[0].length, nextSplit[1].length);
                        } else {
                            nextSplit[0] = nextSplit[0].replace(nextSplit[0].substr(1, 1), 'ㅇ').trim();
                            nextSplit[1] = nextSplit[0] + nextSplit[1].substr(nextSplit[0].length, nextSplit[1].length);
                        }

                    }
                }

                //히든 네임 만들기
                let nameHidden = "";
                if (titleSplit[0] !== "부산청맥병원") {
                    nameHidden = titleSplit[0].substr(0, 1) + "<span class=\"ic_hidden\"></span>" + titleSplit[0].substr(2, titleSplit[0].length);
                } else {
                    nameHidden = "부산청맥병원";
                }

                // 좋아요 그리기 범위
                let drowstyle = dataActive.likes;
                if (drowstyle > 100) {
                    drowstyle = 100;
                }

                // 프리뷰 구분 확인
                let loginCheck = careIsLoggedIn;
                let contentsSelect = dataActive.contents;

                if (!loginCheck) {
                    contentsSelect = dataActive.preview;
                }

                // 이전 다음글 thum 체크
                let prevthumSelect = thumSelect - 1;
                if (prevthumSelect == 0) {
                    prevthumSelect = 3;
                }
                let nextthumSelect = thumSelect + 1;
                if (nextthumSelect >= 4) {
                    nextthumSelect = 1;
                }

                // patientName 가공하기
                let fixPatientName = dataActive.patientName;
                let checkPatientName = true;

                if(fixPatientName){
                    fixPatientName =
                        fixPatientName.substr(0, 1)
                        + "<span class=\"ic_hidden small\"></span>"
                        + fixPatientName.substr(2, fixPatientName.length - 1);
                }else{
                    checkPatientName = false;
                }


                // 랜더링
                insertData += "" +
                    "<span id=\"view_bar\" class=\"view_bar\">" +
                    "   <div class=\"bar_menu\">" +
                    "       <div class=\"menu_title\">" +
                    "          <span class=\"";
                switch (dataActive.forumId) {
                    case "care_postscript":
                        insertData += "ic_color5_1";
                        break;
                }

                insertData += "" +
                    "\"></span>";
                switch (dataActive.forumId) {
                    case "care_postscript":
                        insertData += "치료후기";
                        break;
                }
                insertData += "" +
                    "</div>" +
                    "   </div>" +
                    "</span>" +
                    "<div id=\"reviewContent\" class=\"view_text\">" +
                    "   <div id=\"text_img_mobile\" class=\"text_img\">";

                // 비디오 기능 처리
                if(dataActive.detailVideoUrl !== '' ){
                    insertData += "" +
                        "<a class=\"contents_video\" onclick=\"video_open_super(" + dataActive.detailVideoPreviewTimeS + ");\">" +
                        "<img id=\"img_contents1_m\" class=\"img_thumbnail\"  src=\"" + dataActive.detailUrl + "\" onerror=\"this.src='<?=ST_COMMON_URL?>/img_root05_thumb_no_detail_care" + thumSelect + ".png'\"" +
                        ">" +
                        "</a>" +
                        "<video id=\"video_contents1_m\" class=\'video_thumbnail contents hide\'  src=\'" + dataActive.detailVideoUrl + "\' playsinline controls />";
                }else {
                    if ( !isFromYoutube ) {
                        insertData += "" +
                            "<img class=\"img_thumbnail\"  src=\"" + dataActive.detailUrl + "\" onerror=\"this.src='<?=ST_COMMON_URL?>/img_root05_thumb_no_detail_care" + thumSelect + ".png'\">";
                    }
                }
                if(checkPatientName){
                    if ( !isFromYoutube ) {
                        insertData += "" +
                            "       <span class=\"text_patientName\">" + fixPatientName + "<span>";
                    }
                }
                insertData += "" +
                    "   </div>" +
                    "   <h3 class=\"text_title\">" + titleSplit[1] +
                    "   </h3>" +
                    "   <div class=\"text_line\"></div>" +
                    "   <p class=\"text_data\">" +
                    "       <span class=\"data_date\"> " + dataActive.createdAt.substr(0, 10) + "</span>" +
                    "       <span class=\"data_bar\"></span>" +
                    "       <span class=\"data_hit\">조회수 " + Number(dataActive.ref).toLocaleString() + "</span>" +
                    "       <span class=\"data_bar\"></span>";
                insertData += "<span id=\"view_like_num_" + dataActive.seq + "\" class=\"list_likes\" onclick=\"InsertLike(" + dataActive.seq + ");\">";
                insertData += heartProgress(drowstyle) + "<span class=\"like_text\">" + dataActive.likes + "</span>";
                insertData += "" +
                    "           </span>";
                insertData += "" +
                    "   </p>" +
                    "   <div id=\"text_img_pc\" class=\"text_img\">";
                // 비디오 기능 처리
                if(dataActive.detailVideoUrl !== '' ){
                    insertData += "" +
                        "<a class=\"contents_video\" onclick=\"video_open_super(" + dataActive.detailVideoPreviewTimeS + ");\">" +
                        "<img id=\"img_contents1_pc\" class=\"img_thumbnail\"  src=\"" + dataActive.detailUrl + "\" onerror=\"this.src='<?=ST_COMMON_URL?>/img_root05_thumb_no_detail_care" + thumSelect + ".png'\"" +
                        ">" +
                        "</a>" +
                        "<video id=\"video_contents1_pc\" class=\'video_thumbnail contents hide\'  src=\'" + dataActive.detailVideoUrl + "\' playsinline controls />";
                }else {
                    if ( !isFromYoutube ) {
                        insertData += "" +
                            "<img class=\"img_thumbnail\"  src=\"" + dataActive.detailUrl + "\" onerror=\"this.src='<?=ST_COMMON_URL?>/img_root05_thumb_no_detail_care" + thumSelect + ".png'\">";
                    }
                }
                if(checkPatientName){
                    if ( !isFromYoutube ) {
                        insertData += "" +
                            "       <span class=\"text_patientName\">" + fixPatientName + "<span>";
                    }
                }
                insertData += "" +
                    "   </div>" +
                    "   <div class=\"text_cont\">";
                if(!loginCheck){
                    insertData += "" +
                        "       <div class=\"cont_scroll preview\">" + contentsSelect + "</div>";
                }else{
                    insertData += "" +
                        "       <div class=\"cont_scroll\">" + contentsSelect + "</div>";
                    // 환후 문구 처리 : 추구 로그인 했을때만 나오도록 해야
                    insertData += "<p class=\"care_view_tail2\"></p>" +
                        " <p class=\"care_view_tail1\"></p>";
                }

                if (!loginCheck) {

                    if(contentsSelect){
                        insertData += "" +
                            "    <div id=\"care_preview_hidden_up\" class=\"care_preview_hidden\"></div>" +
                            "        <div id=\"care_preview_login\" class=\"care_preview_login\">" +
                            "            <div class=\"login_text\">이어지는 ";
                    }else{
                        insertData += "" +
                            "    <div id=\"care_preview_hidden_up\" class=\"care_preview_hidden down\"></div>" +
                            "        <div id=\"care_preview_login\" class=\"care_preview_login down\">" +
                            "            <div class=\"login_text\">이어지는 ";
                    }

                    if (nameuseCheck) {
                        insertData += "" + nameHidden + ' 님의 ';
                    }
                    insertData += "" + "이야기는<br>로그인 후 확인해보세요.</div>" +
                        "            <div class=\"login_line\"></div>" +
                        "            <div class=\"login_button\">" +
                        "                <button id=\"button_login\" class=\"button_login\" onclick=\"location.href='/10/02.php'\">" +
                        "                   <span class=\"login_start\">시작 하기</span>" +
                        "               </button>" +
                        "                <button id=\"button_back\" class=\"button_back\" onclick=\"$(\'#care_close\').trigger(\'click\');\">뒤로 가기</button>" +
                        "            </div>\n" +
                        "        </div>\n" +
                        "";

                }
                insertData += "" +
                    "       <div class=\"care_prev_next\">" +
                    "           <div class=\"prev_title\">" +
                    "               이전글" +
                    "           </div>" +
                    "           <div class=\"prev_subject\">";
                if (!prevActive) {

                    insertData += "<strong>이전 글이 없습니다.</strong>";

                } else {

                    insertData += "" +
                        "               <a onclick=\"care_modal_open('care_view',\'" + prevActive.seq + "\', " + prevthumSelect + ");\">" + prevSplit[1] +
                        "               </a>";

                }
                insertData += "" +
                    "           </div>" +
                    "           <div class=\"next_title\">" +
                    "               다음글" +
                    "           </div>" +
                    "           <div class=\"next_subject\">";
                if (!nextActive) {

                    insertData += "<strong>다음 글이 없습니다.</strong>";

                } else {

                    insertData += "" +
                        "              <a onclick=\"care_modal_open(\'care_view\',\'" + nextActive.seq + "\', " + nextthumSelect + ");\">" + nextSplit[1] +
                        "              </a>";

                }
                insertData += "" +
                    "           </div>" +
                    "       </div>" +
                    "   </div>" +
                    "</div>" +
                    "";

                dataListID.html(insertData);

                if (!loginCheck) {
                    $('.care_preview_login').addClass('on');
                    $('.care_preview_hidden').addClass('on');
                    $('.care_prev_next').addClass('preview');
                    $('.care_btn').addClass('preview');
                } else {
                    $('.care_preview_login').addClass('remove');
                    $('.care_preview_hidden').addClass('remove');
                    $('.care_prev_next').removeClass('preview');
                    $('.care_btn').removeClass('preview');
                }

                // 조회수 추가
                let dataURL = '<?=BACKEND_PAGE2?>/reviews/increase/hit';
                const data = {
                    seq: seq
                };
                axios
                    .put(dataURL, data, {
                        headers: {
                            accept: 'application/json',
                        }
                    })
                    .then(() => {
                        /*
                        $('.data_hit').html('조회수 ' + Number(dataActive.ref + 1).toLocaleString());
                        $('#view_care_num_' + seq + ' .hit').html('조회수 ' + (dataActive.ref + 1));
                        $('#view_like_num_' + seq + ' .hit').html('조회수 ' + (dataActive.ref + 1));
                         */

                        // 구글 분석 코드 추가
                        gtag('event', 'conversion', {'send_to': 'AW-347822477/i-toCITz_IADEI2z7aUB'});
                        gtag('event', 'click_review_item');
                    })
                    .catch((err) => {
                        console.log(err);
                    });
            })
            .catch((err) => {
                console.log(err);
            }).finally(() => {
            // youtube 일부 공개 영상을 비회원이 접근할 경우 영상 재생이 안 되게끔 제어.
            const isGuest = !careIsLoggedIn;
            const careVideo = document.querySelector('#careVideo');

            if ( isGuest && careVideo ) {
                const div = document.createElement('div');
                div.classList.add('guestForbidden');
                div.onclick = function() {
                    if (confirm("후기 영상은 로그인 후 확인하실 수 있습니다.\n로그인 하시겠습니까?")) {
                        window.location.href = 'https://yeshazi.com/10/02.php';
                    }
                }
                careVideo.appendChild(div);
            }
        });
    }

    function likesIncrease(seq){
        let dataURL = '<?=BACKEND_PAGE2?>/reviews/likes';
        const data = {
            type: 'increase',
            memberSeq: careMemberSeq,
            boardSeq: seq
        };

        // 결과
        axios
            .put(dataURL,data,{
                headers: {
                    accept: 'application/json',
                }
            })
            .then(() => {
                $('#like_num_' + seq).addClass('on');

                let dataURL1 = '<?=BACKEND_PAGE2?>/reviews/seq/' + seq;

                axios
                    .get(dataURL1, {
                        headers: {
                            accept: 'application/json'
                        }
                    })
                    .then((res) => {

                        fireWork();

                        let drowstyle = res.data.likes;
                        if(drowstyle > 100){
                            drowstyle = 100;
                        }

                        let dataActive = "";

                        dataActive += heartProgress(drowstyle) + res.data.likes;

                        $('#like_num_' + seq).html(dataActive);

                        if($('#hero_like_num_' + seq).length) {
                            $('#hero_like_num_' + seq).html(dataActive);
                            $('#hero_like_num_' + seq).addClass('pulse');
                        }

                        if($('#view_like_num_' + seq).length) {
                            $('#view_like_num_' + seq).html(dataActive);
                            $('#view_like_num_' + seq).addClass('pulse');
                        }

                        $('#like_num_' + seq).addClass('pulse');

                        setTimeout(function() {
                            $('.list_likes').removeClass('pulse');
                        }, 1000);

                    })
                    .catch((err) => {
                        console.log(err);
                        alt_title.innerText="좋아요 검색실패";
                        switch(err.response.status){
                            default:
                                alt_msg[1].innerHTML = "검색서버에 문제가 있습니다.<br>다시 한번 확인해 주세요.";
                        }

                        alt_modal.style.display = 'block';

                        alt_check.onclick = function() {
                            alt_modal.style.display = 'none';
                        };
                        alt_close.onclick = function() {
                            alt_modal.style.display = 'none';
                        };
                    });

            })
            .catch((err) => {
                console.log(err);
                alt_title.innerText="좋아요 등록실패";
                switch(err.response.status){
                    default:
                        alt_msg[1].innerHTML = "등록서버에 문제가 있습니다.<br>다시 한번 확인해 주세요.";
                }

                alt_modal.style.display = 'block';

                alt_check.onclick = function() {
                    alt_modal.style.display = 'none';
                };
                alt_close.onclick = function() {
                    alt_modal.style.display = 'none';
                };
            });
    }

    function InsertLike(seq){

        likesIncrease(seq);

    }

    function likeList(num){
        // 필수 변환 인자
        let list_range = 8;
        if(<?=$list_range? 1 : 0?>){
            list_range = <?=$list_range? $list_range: 8?>;
        }
        let page_range = 10;
        if(<?=$page_range? 1 : 0?>){
            page_range = <?=$page_range? $page_range: 10?>;
        }
        let board_page = num;

        document.form3.like_num.value = num;

        // 모바일 좋아요 목록에서는 히어로를 숨기고,
        // 데스크톱에서는 기존 Swiper를 그대로 표시합니다.
        if (getCareHeroMode() === 'mobile') {
            setCareHeroVisibility(false, true);
        } else if (careHeroRendered) {
            setCareHeroVisibility(true, true);
        }


        // 리스트용
        let dataActive = "";
        let dataListID = $('#care_list');
        let dataTotalCountID = $('#row_num');
        let dataURL = '<?=BACKEND_PAGE2?>/reviews/likes/member/' + careMemberSeq;

        // 페이징용
        let pagingListID = $('#paging_list');

        // 결과
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json'
                }
            })
            .then((res) => {

                // 치료후기 총수 및 리스트 가져오기
                dataActive = res.data;
                let insertData = "";
                let startRange = (num - 1) * list_range;
                if(startRange < 0){
                    startRange = 0;
                }
                let endRange = startRange + list_range;
                if(endRange > dataActive.length){
                    endRange = dataActive.length;
                }


                if(dataActive.length > 0){
                    for (let i = startRange; i < endRange; i++) {

                        // 글자 나누기
                        let titleSplit = dataActive[i].board.subject.split(']');
                        let nameuseCheck = false;

                        if(titleSplit[0] != dataActive[i].board.subject){
                            titleSplit[0] = titleSplit[0].substr(1,titleSplit[1].length);
                            titleSplit[0] = titleSplit[0].replace('환자님','');
                            titleSplit[0] = titleSplit[0].replace(' 환자님','');
                            titleSplit[0] = titleSplit[0].replace('환자','');
                            titleSplit[0] = titleSplit[0].replace(' 환자','');
                            titleSplit[1] = titleSplit[1].substr(0,titleSplit[1].length);
                            nameuseCheck = true;
                        }else{
                            titleSplit[0] =  dataActive[i].board.subject.substr(0,4).replace('님','').trim();
                            titleSplit[1] = dataActive[i].board.subject;
                        }

                        // 이전 타이틀 내부 이름 정보 히든 처리
                        if(titleSplit[0].trim() == '청맥외과' || titleSplit[0].trim()  == '청맥병원'){
                            nameuseCheck = false;
                        }
                        if(titleSplit[0].trim() == titleSplit[1].substr(0,titleSplit[0].length).replace('님','').trim()){

                            if(titleSplit[0].trim() == '청맥외과' || titleSplit[0] == '청맥병원'){
                                titleSplit[1] = titleSplit[0] + titleSplit[1].substr(titleSplit[0].length,titleSplit[1].length);
                            }else{
                                titleSplit[0] = titleSplit[0].replace(titleSplit[0].substr(1,1),'ㅇ').trim();
                                titleSplit[1] = titleSplit[0] + titleSplit[1].substr(titleSplit[0].length,titleSplit[1].length);
                            }
                        }

                        // 좋아요 그리기 범위
                        let drowstyle = dataActive[i].board.likes;
                        if(drowstyle > 100){
                            drowstyle = 100;
                        }

                        // 썸네일 실패시 위치 그림 표현
                        let thumSelect = 1;
                        if((num * list_range - i) % 3 == 1){
                            thumSelect = 1;
                        }else if((num * list_range - i) % 3 == 2){
                            thumSelect = 2;
                        }else{
                            thumSelect = 3;
                        }

                        // 예전 썸네일 정보 삭제
                        let oldThumCheck = false;
                        let urlCheck = dataActive[i].board.thumbnailUrl.split('/');
                        if(Number(urlCheck[urlCheck.length - 1].substr(0,4).trim()) < 2020
                            && Number(urlCheck[urlCheck.length - 1].substr(0,4).trim()) > 2009){
                            oldThumCheck = true;
                        };

                        // 랜더링
                        insertData += "" +
                            "<div class=\"notiBox\">" +
                            "       <div class=\"cont\">" +
                            "           <span class=\"thumbnail\">" +
                            "               <div class=\"like_area\" onclick=\"InsertLike(" + dataActive[i].board.seq + ");\">" +
                            "                   <span id=\"like_num_" + dataActive[i].seq + "\" class=\"list_likes\">";
                        insertData += heartProgress(drowstyle);
                        if(dataActive[i].board.likes != 0){
                            insertData += dataActive[i].board.likes;
                        }
                        insertData += "" +
                            "                   </span>" +
                            "             </div>" +
                            "               <a onclick=\"care_modal_open(\'care_view\',\'" + dataActive[i].board.seq + "\');\">";
                        if(oldThumCheck) {
                            insertData += "" +
                                "                   <img class=\"thumbnail_img\" src=\"<?=ST_COMMON_URL?>/img_root05_thumb_no_care" + thumSelect + ".png\" onerror=\"this.src='<?=ST_COMMON_URL?>/img_root05_thumb_no_care" + thumSelect + ".png'\">";
                        }else{
                            insertData += "" +
                                "                   <img class=\"thumbnail_img\" src=\"" + dataActive[i].board.thumbnailUrl + "\" onerror=\"this.src='<?=ST_COMMON_URL?>/img_root05_thumb_no_care" + thumSelect + ".png'\">";
                        }
                        insertData += "" +
                            "               </a>" +
                            "           </span>" +
                            "           <div id=\"view_like_num_" + dataActive[i].board.seq + "\" class=\"textnail\" onclick=\"care_modal_open(\'care_view\',\'" + dataActive[i].board.seq + "\');\">"+
                            "              <h2>" +
                            "                  <a>" +
                            "                       <p>" + titleSplit[1] + "</p>" +
                            "                   </a>" +
                            "              </h2>";
                        if(nameuseCheck){
                            insertData += "" +
                                "              <p class=\"name\">" + titleSplit[0].substr(0,1) + "<span class=\"ic_hidden\"></span>" + titleSplit[0].substr(2,titleSplit[1].length)
                                + " <span class=\"ic_line_enter\">환자님<span class='hidden_text'>의 이야기</span></span>" +
                                "";

                        }else{
                            insertData += "" +
                                "              <p class=\"name\">" + titleSplit[1] +
                                "";
                        }
                        insertData += "" +
                            "              </p>"+
                            "              <p class=\"s_data\">" +
                            "                   <span class=\"date\"> " + dataActive[i].board.createdAt.substr(0, 10) + "</span>" +
                            "                   <span class=\"bar\">|</span>"+
                            "                   <span class=\"hit\">조회수 "+ dataActive[i].board.ref +"</span>" +
                            "               </p>" +
                            "               <button class=\"s_data_btn\" onclick=\"care_modal_open(\'care_view\',\'" + dataActive[i].board.seq + "\', " + thumSelect + ");\">"+
                            "                   <div class=\"icon_arrow\"></div>"+
                            "               </button>"+
                            "           </div>"+
                            "       </div>" +
                            "</div>" +
                            "";
                    }
                }else{
                    insertData = "<div class='no_search'>검색 결과가 없습니다.</div>";
                }

                dataListID.html(insertData);
                dataTotalCountID.html(res.data.count);
                let insertPagingData = "";

                // 페이징 계산 및 데이터 가져오기
                if(dataActive.length > 0){
                    let last_page = 20;
                    board_page = num;
                    if (dataActive.length % list_range == 0) {
                        last_page = Math.floor(dataActive.length / list_range);
                    } else {
                        last_page = Math.floor(dataActive.length / list_range) + 1;
                    }
                    let prev_board_page = page_range * (Math.ceil(board_page / page_range)) - page_range;
                    let next_board_page = page_range * (Math.ceil(board_page / page_range)) + 1;
                    let min_board_page = page_range * (Math.ceil(board_page / page_range) - 1);
                    let max_board_page = page_range * (Math.ceil(board_page / page_range));

                    if (board_page > page_range) {
                        insertPagingData += "" +
                            "<a onclick=\"likeList('1');\">" +
                            "   <img src=\"<?=ST_BTN_URL?>/btn_root05_prv_paging01.png\" alt=\"처음페이지\" class=\"pre\"/>" +
                            "</a>" +
                            "<a onclick=\"likeList(\'" + prev_board_page  + "\');\">" +
                            "   <img src=\"<?=ST_BTN_URL?>/btn_root05_prv_paging02.png\" alt=\"이전페이징보기\" class=\"pre\"/>" +
                            "</a>" +
                            "";
                    }

                    for (let i = 1; i <= last_page; i++) {
                        if (i > min_board_page && i <= max_board_page) {
                            if (board_page == i) {
                                insertPagingData += "" +
                                    "<span class=\"on\">" +
                                    "   <a>" + i + "</a>" +
                                    "</span>"+
                                    "";
                            } else {
                                insertPagingData += "" +
                                    "<span>" +
                                    "   <a onclick=\"likeList(\'" + i + "\');\">" + i + "</a>" +
                                    "</span>" +
                                    "";
                            }
                        }
                    }

                    if (board_page < last_page - (dataActive.length / list_range % page_range) && last_page > page_range) {
                        if ( dataActive.length >= 1) {
                            insertPagingData += "" +
                                "<a onclick=\"likeList(\'" + next_board_page + "\');\">" +
                                "   <img src=\"<?=ST_BTN_URL?>/btn_root05_next_paging01.png\" alt=\"다음페이징보기\" class=\"next\"/>" +
                                "</a>" +
                                "<a onclick=\"likeList(\'" + last_page + "\');\">" +
                                "   <img src=\"<?=ST_BTN_URL?>/btn_root05_next_paging02.png\" alt=\"마지막페이지\" class=\"next\"/>" +
                                "</a>";

                        }
                    }
                }

                pagingListID.html(insertPagingData);

            })
            .catch((err) => {
                console.log(err);
            });
    }

    function fireWork(){
        let insertHtml = "";
        insertHtml = "" +
            " <div class=\"firework-rounded\">" +
            "        <img class=\"firework-rounded-img\" src=\"<?=ST_COMMON_URL?>/ic_root05_firework.gif\">" +
            "</div>" +
            "";
        $('#care_heart_effect').html(insertHtml);
        $('#care_heart_effect').addClass('on');

        setTimeout(function() {
            $('#care_heart_effect').html("");
            $('#care_heart_effect').removeClass('on');
        }, 2500);
    }

    function video_open(url,limitTime) {

        let loginCheck = careIsLoggedIn;
        if(!checkVideo){

            checkVideo = true;

            $(".video_obj").html(url);
            $(".video_content").addClass('show');
            $(".video_content_bg").addClass('show');

            $("iframe").each(function () {
                $(this).css("width", "100%");
                $(this).css("height", Math.ceil(parseInt($(this).css("width")) * 480 / 854) + "px");
            });

            $(".video_close_btn, .video_content_bg").click(function () {
                $(".video_obj iframe").remove();
                $('.video_content').removeClass('show');
                $('.video_content_bg').removeClass('show');
                document.getElementById("video_modal1").pause();
                checkVideo = false;
                if(!loginCheck){
                    clearInterval(checkCurrentTime);
                }
            });

            if (!loginCheck) {
                checkCurrentTime = setInterval(function() {
                    if (document.getElementById('video_modal1').currentTime > limitTime) {
                        if(document.fullscreenElement || /* Standard syntax */
                            document.webkitFullscreenElement || /* Safari and Opera syntax */
                            document.msFullscreenElement /* IE11 syntax */){
                            if (document.exitFullscreen) {
                                document.exitFullscreen();
                            } else if (document.webkitExitFullscreen) { /* Safari */
                                document.webkitExitFullscreen();
                            } else if (document.msExitFullscreen) { /* IE11 */
                                document.msExitFullscreen();
                            }
                        }
                        document.getElementById('video_modal1').pause();
                        document.getElementById('video_modal1').currentTime = limitTime
                        alt_complate.style.display = 'block';
                        alt_fail.style.display = 'none';
                        alt_button.style.display = 'none';
                        alt_confirm.style.display = 'block';
                        alt_title.innerText = "로그인 필요";
                        alt_msg[0].innerHTML = "영상 플레이시 로그인이 필요합니다.<br> 확인을 누르면 로그인페이지로 이동합니다!<br><br>";

                        alt_modal.style.display = 'block';

                        alt_ok.onclick = function () {
                            alt_modal.style.display = 'none';
                            location.href = '/10/02.php';
                            checkVideo = false;
                        };
                        alt_cancel.onclick = function () {
                            alt_modal.style.display = 'none';
                            checkVideo = false;
                        };
                    }
                }, 250);
            }

        }
    }
    function video_open_super(limitTime) {

        let loginCheck = careIsLoggedIn;
        let maskWidth = window.document.body.clientWidth;

        $('.contents_video').addClass('hide');

        if(maskWidth <= 1140) {
            $('#img_contents1_m').addClass('hide');
            $('#video_contents1_m').removeClass('hide');
            $('#video_contents1_m').get(0).play();

            if(!loginCheck) {
                checkCurrentTime = setInterval(function(){
                    if (document.getElementById('video_contents1_m').currentTime > limitTime) {
                        if (navigator.userAgent.match(/iPhone|iPod/i)) {
                            let vid = document.getElementById("video_contents1_m");
                            vid.webkitExitFullscreen();

                        };
                        if(document.fullscreenElement || /* Standard syntax */
                            document.webkitFullscreenElement || /* Safari and Opera syntax */
                            document.msFullscreenElement /* IE11 syntax */){
                            if (document.exitFullscreen) {
                                document.exitFullscreen();
                            } else if (document.webkitExitFullscreen) { /* Safari */
                                document.webkitExitFullscreen();
                            } else if (document.msExitFullscreen) { /* IE11 */
                                document.msExitFullscreen();
                            }
                        }
                        document.getElementById('video_contents1_m').pause();
                        document.getElementById('video_contents1_m').currentTime = limitTime
                        alt_complate.style.display = 'block';
                        alt_fail.style.display = 'none';
                        alt_button.style.display = 'none';
                        alt_confirm.style.display = 'block';
                        alt_title.innerText = "로그인 필요";
                        alt_msg[0].innerHTML = "영상 플레이시 로그인이 필요합니다.<br> 확인을 누르면 로그인페이지로 이동합니다!<br><br>";

                        alt_modal.style.display = 'block';

                        alt_ok.onclick = function () {
                            alt_modal.style.display = 'none';
                            location.href = '/10/02.php';
                        };
                        alt_cancel.onclick = function () {
                            alt_modal.style.display = 'none';
                        };
                    }
                }, 250);
            }
        }else{
            $('#img_contents1_pc').addClass('hide');
            $('#video_contents1_pc').removeClass('hide');
            $('#video_contents1_pc').get(0).play();

            if(!loginCheck) {
                checkCurrentTime = setInterval(function(){
                    if (document.getElementById('video_contents1_pc').currentTime > limitTime) {
                        if(document.fullscreenElement || /* Standard syntax */
                            document.webkitFullscreenElement || /* Safari and Opera syntax */
                            document.msFullscreenElement /* IE11 syntax */){
                            if (document.exitFullscreen) {
                                document.exitFullscreen();
                            } else if (document.webkitExitFullscreen) { /* Safari */
                                document.webkitExitFullscreen();
                            } else if (document.msExitFullscreen) { /* IE11 */
                                document.msExitFullscreen();
                            }
                        }
                        document.getElementById('video_contents1_pc').pause();
                        document.getElementById('video_contents1_pc').currentTime = limitTime;

                        alt_complate.style.display = 'block';
                        alt_fail.style.display = 'none';
                        alt_button.style.display = 'none';
                        alt_confirm.style.display = 'block';
                        alt_title.innerText = "로그인 필요";
                        alt_msg[0].innerHTML = "영상 플레이시 로그인이 필요합니다.<br> 확인을 누르면 로그인페이지로 이동합니다!<br><br>";

                        alt_modal.style.display = 'block';

                        alt_ok.onclick = function () {
                            alt_modal.style.display = 'none';
                            location.href = '/10/02.php';
                        };
                        alt_cancel.onclick = function () {
                            alt_modal.style.display = 'none';
                        };
                    }
                }, 250);
            };
        }
    }
</script>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/video.css"/>
<div class="care video_content">
    <span class="video_close_btn"><img src="<?= ST_MAIN_URL ?>/btn_main_slide1_close_btn.svg"></span>
    <div class="video_obj"></div>
</div>
<div class="video_content_bg"></div>




<!--2023.07.26 add-->

<style>
    #youtubeVideo { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; justify-content: center; align-items: center; z-index: 10000; background: rgba(0, 0, 0, 0.7); display: none; }
    #youtubeVideo.active { display: flex; }
    #youtubeVideo .content { padding: 0 20px; position: relative; max-width: 800px; width: 100%; display: flex; flex-direction: column; gap: 16px; }
    #youtubeVideo .content .videoContainer {  width: 100%; aspect-ratio: 16 / 9; background: #000000; border-radius: 6px; }
    #youtubeVideo .content .videoContainer iframe { width: 100%; height: 100%; object-fit: cover; border-radius: 6px; }
    #youtubeVideo .content .closeBtn { padding: 16px 0; border-radius: 6px; font-size: 16px; font-weight: bold; z-index: 10002; transition: transform 0.15s ease; }
    #youtubeVideo .content .closeBtn:hover { transform: scale(0.98); }
    #youtubeVideo .content .guestForbidden { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 10001; cursor: not-allowed; }
</style>


<div id="youtubeVideo" onclick="youtubeVideoClose()">
    <div class="content" onclick="event.stopPropagation()">
        <div class="videoContainer"></div>
        <button class="closeBtn" onclick="youtubeVideoClose()">닫기</button>
    </div>
</div>


<script>
    const youtubeVideo = document.querySelector('#youtubeVideo');
    const videoContainer = document.querySelector("#youtubeVideo .videoContainer");

    function youtubeVideoOpen(id) {
        // 함수가 직접 호출되더라도 비회원 재생을 차단합니다.
        if (!requireCareVideoLogin()) {
            return false;
        }

        const youtubeId = extractYoutubeVideoId(id);

        if (!youtubeId) {
            console.error(
                '올바른 YouTube 영상 ID가 없습니다.',
                id
            );

            return false;
        }

        if (!youtubeVideo || !videoContainer) {
            console.error(
                'YouTube 영상 모달 요소를 찾을 수 없습니다.'
            );

            return false;
        }

        // 이전 영상과 로그인 차단 레이어가 남지 않도록 먼저 정리합니다.
        youtubeVideoClose();

        const iframe = document.createElement('iframe');

        iframe.src =
            'https://www.youtube.com/embed/' +
            encodeURIComponent(youtubeId) +
            '?autoplay=1&rel=0';
        iframe.frameBorder = '0';
        iframe.allow =
            'accelerometer; autoplay; clipboard-write; ' +
            'encrypted-media; gyroscope; picture-in-picture; web-share';
        iframe.allowFullscreen = true;
        iframe.title = '치료후기 영상';

        videoContainer.appendChild(iframe);
        youtubeVideo.classList.add('active');
        document.body.classList.add('anti_scroll');

        return true;
    }

    function youtubeVideoClose() {
        if (!youtubeVideo) {
            return;
        }

        youtubeVideo.classList.remove('active');

        const mediaElements = youtubeVideo.querySelectorAll(
            'iframe, video'
        );

        mediaElements.forEach(function(media) {
            if (
                media.tagName === 'VIDEO' &&
                typeof media.pause === 'function'
            ) {
                media.pause();
                media.removeAttribute('src');
                media.load();
            }

            media.remove();
        });

        const forbiddenElements = youtubeVideo.querySelectorAll(
            '.guestForbidden'
        );

        forbiddenElements.forEach(function(element) {
            element.remove();
        });

        document.body.classList.remove('anti_scroll');
    }
</script>