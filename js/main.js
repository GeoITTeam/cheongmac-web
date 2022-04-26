/*
 * File       : main.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2022-04-25
 *
 * SUMMARY:
 * 01) INIT
 * 02) ON LOAD
 * 03) ON RESIZE
 * 04) FUNCTIONS
 */

/* **************************************** *
 * 01) INIT
 * **************************************** */
$("#header").addClass("transparent");


/* **************************************** *
 * 02) ON LOAD
 * **************************************** */
$(window).load(function() {
    device_select();
    slide1_video_open();
    slide4_episode_slide();
    slide4_episode_view();
    slide5_map_load();
});

/* **************************************** *
 * 03) ON RESIZE
 * **************************************** */
function init_resize(){
    resize_reload();
}

$(window).on('resize',init_resize);

/* **************************************** *
 * 04) FUNCTIONS
 * **************************************** */
let fullpage_pc;

function initialization_pc() {
    fullpage_pc = new fullpage('#fullpage', {
        navigation: true,
        navigationPosition: 'left',
        loopHorizontal: false,
        keyboardScrolling: true,
        recordHistory: false,
        lazyLoading: true,
        sectionSelector: '.slide',
        licenseKey: '29D8D710-DCB54696-AA1C6577-8667FD6D',
        onLeave: function (origin, destination) {
            if ( destination.index === 1 || destination.index === 4 ) { // theme change
                $("#fp-nav").addClass("bk");
                $("#header").removeClass("transparent");
            } else {
                $("#fp-nav").removeClass("bk");
                $("#header").addClass("transparent");
            }

            if ( destination.index === 2 ) { // 얼마나 개별
                $(".sct3 .inner").addClass("active");
            }

            if ( destination.index === 5 ) { // 얼마나 개별
                $("#fp-nav").addClass("transparent");
                $("#header").hide('100');
            } else {
                $("#fp-nav").removeClass("transparent");
                $("#header").show('100');
            }
        }
    });

    pc_content_append();
}


let fullpage_m;

function initialization_m() {
    $(".sct6").remove();

    fullpage_m = new fullpage('#fullpage', {
        slidesNavigation: true,
        slidesNavPosition: 'top',
        controlArrows: false,
        loopHorizontal: false,
        keyboardScrolling: true,
        recordHistory: false,
        lazyLoading: true,
        continuousHorizontal: false,
        sectionSelector: '.section',
        slideSelector: '.slide',
        licenseKey: '29D8D710-DCB54696-AA1C6577-8667FD6D',
        scrollHorizontally: true,
        scrollHorizontallyKey: 'QU5ZX0M5TWMyTnliMnhzU0c5eWFYcHZiblJoYkd4NTEzNQ==',
        onSlideLeave: function (slideindex, anchorlink, index, slideAnchor) {
            if ( index.index === 1 || index.index === 4 ) { // theme change
                $(".fp-slidesNav").addClass("wh");
                $("#header").removeClass("transparent");
            } else {
                $(".fp-slidesNav").removeClass("wh");
                $("#header").addClass("transparent");
            }

            $('.sns_div').css('display', 'none');
            $('.about_div').css('display', 'none');
        },
        afterSlideLoad: function (slideindex, anchorlink, index, slideAnchor) {
            if ( index.index === 2 ) { // 얼마나 개별
                $(".sct3 .inner").addClass("active");
            }
        }
    });

    m_content_append();
}
function fullpageCheck(){
    if(fullpage_pc || fullpage_m){
        return true;
    }
    return false;
}

function fullpageScrollStop(checkStop){
    if(checkStop){
        if(fullpage_pc){
            fullpage_pc.setAllowScrolling(false);
            fullpage_pc.setMouseWheelScrolling(false);
        }
        if(fullpage_m){
            fullpage_m.setAllowScrolling(false);
            fullpage_m.setMouseWheelScrolling(false);
        }
    }else{
        if(fullpage_pc){
            fullpage_pc.setAllowScrolling(true);
            fullpage_pc.setMouseWheelScrolling(true);
        }
        if(fullpage_m){
            fullpage_m.setAllowScrolling(true);
            fullpage_m.setMouseWheelScrolling(true);
        }
    }
}

function device_select() {
    let windowWidth = $(window).width();
    if (windowWidth <= '1140') {
        initialization_m();
    } else {
        initialization_pc();
    }
}

function resize_reload() {
    let before_device = $(window).width() >= 1140 ? 'pc' : 'm';

    let timer = null;
    clearTimeout(timer);

    timer = setTimeout(function () {
        let after_device = $(window).width() >= 1140 ? 'pc' : 'm';

        if ( before_device != after_device ) {
            location.reload()
        }
    }, 300);
}

function main_popup_slide() {
    let main_popup_content = new Swiper(".main_popup_content", {
        direction: "vertical",
        effect: "fade",
        loop: true,
        observer: true,
        observeParents: true,
        touchRatio: 0,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            type: "fraction",
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
}

function pc_content_append() {
    /* (pc) slide 3 _ bg */
    $('#slide3_content_bg').append('<img src="https://cheongmac.blob.core.windows.net/main/bg_main_slide3_bg.png"/>');

    /* (pc) slide 4 _ bg */
    let slide4_obj_cnt = $('.thumbnail_bg').children().length;
    let slide4_order = [5,6,2,3,4];
    for (let i=1; i <= slide4_obj_cnt; i++) {
        $('#thumbnail_bg_' + i).append('<img src="https://cheongmac.blob.core.windows.net/main4/img_main_slide4_pc_slide' + slide4_order[i - 1] + '_bg.png"/>');
    }
}

function m_content_append() {
    /* (m) slide 3 _ bg */
    $('#slide3_content_bg').append('<img src="https://cheongmac.blob.core.windows.net/main/bg_main_slide3_bg_m.png"/>');

    /* (m) slide 4 _ bg */
    let slide4_obj_cnt = $('.thumbnail_bg').children().length;
    let slide4_order = [5,6,2,3,4];
    for (let i=1; i <= slide4_obj_cnt; i++) {
        $('#thumbnail_bg_' + i).append('<img src="https://cheongmac.blob.core.windows.net/main4/img_main_slide4_m_slide' + slide4_order[i - 1] + '_bg.png"/>');
    }
}

function slide1_video_open() {
    $(".video_play_btn").click(function () {
        $(".video_obj").html('<iframe src="https://smartgeo.blob.core.windows.net/cheongmac/210607_CHEONGMAC_main1.mp4" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>');

        $(".video_content").addClass('show');
        $(".video_content_bg").addClass('show');

        $("iframe").each(function () {
            $(this).css("width", "100%");
            $(this).css("height", Math.ceil(parseInt($(this).css("width")) * 480 / 854) + "px");
        });
    });

    $(".video_close_btn, .video_content_bg").click(function () {
        $(".video_obj iframe").remove();
        $('.video_content').removeClass('show');
        $('.video_content_bg').removeClass('show');
    });
}

function slide1_setCookie(cookie_name, value, days) {
    let cookie_time = new Date();
    cookie_time.setDate(cookie_time.getDate() + days);

    let cookie_value = escape(value) + ((days == null) ? '' : '; expires=' + cookie_time.toUTCString());
    document.cookie = cookie_name + '=' + cookie_value;
}

function slide4_episode_slide() {
    let episode_division = "Episode";
    let episode_1_title = "만성피로가 하지정맥류 증상?";
    let episode_1_desc = "";
    // let episode_1_desc = "지인이 청맥병원에 하지정맥류 검사를 받으러 갔는데, 다리 총므파 후\n" +
    //     "전신용 혈관CT 검사를 했는데 암이 발견되었대요. 아주 초기라 너무 작아서...";
    let episode_2_title = "어깨결림의 원인이 하지정맥류였어요.";
    let episode_2_desc = "";
    // let episode_5_desc = "수술하기 전에는 정신병원에서 입원하라 했어요. 집에 가도 재미없고 회사 가도 재미없고,\n" +
    //     "모든 삶이 솔직히 안 좋았어요. 그리고 막 불안하고 초조해 하면 가족들이 또 뭐라고...";
    let episode_3_title = "수술을 위해 맨해튼에서 왔어요.";
    let episode_3_desc = "";
    // let episode_2_desc = "미국 엄마들이 한국에 대한 정보를 얻을 때 알아보는 곳이 있어요.\n" +
    //    "“미스 USA”라고 거기서 많은 정보를 검색하는데 거기에 찾아봤어요...";
    let episode_4_title = "피부궤양도 하지정맥류였나요?";
    let episode_4_desc = "";
    // let episode_3_desc = "어느 날 갑자기 피부가 파고 들어가서 염증이 발생했는데 그것이 심해져서\n" +
    //    "피부궤양이 와버렸어요.그래서 딸이 청맥병원에 가 보라고 추천했어요...";
    let episode_5_title = "아이들과 하는 공놀이가 꿈이었어요.";
    let episode_5_desc = "";
    // let episode_4_desc = "이전에 다른 병원에서 수술했던 것에 부작용이 발생했습니다. 다리에 심한\n" +
    //     "염증이 생겨 병원을 바꿀 수 밖에 없었고 그러다 청맥병원을 알게 되었습니다...";

    let slide4_swiper = new Swiper(".slide4_swiper", {
        loop: true,
        grabCursor: true,
        observer: true,
        observeParents: true,
        pagination: {
            el: ".swiper-pagination",
        },
        autoplay: {
            delay: 5000, // 변경 시 '#fullpage .sct4 .inner .thumbnail_slide .slide_progress .progressbar .item.active span.now:before' animation-duration 도 수정해야 함.
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            1140: {
                slidesPerView: "auto",
            },
        },
        on: {
            activeIndexChange: function () {
                let now_index = this.realIndex +1;
                let total_index = this.slides.length -6;
                let onclick_attr;

                onclick_attr = $('.swiper-slide.slide_' + now_index).attr('onclick');

                $(".episode").removeClass('current');
                let timer = setTimeout(function () {
                    $(".episode").addClass('current');
                }, 300);

                $(".episode h2").text(episode_division + " " + now_index);
                $(".episode h1").text(eval("episode_"+now_index+"_title"));
                $(".episode p").text(eval("episode_"+now_index+"_desc"));
                $(".episode_view").attr("onclick", onclick_attr);

                $('.thumbnail_bg_wrap').removeClass('current');
                $('#thumbnail_bg_' + now_index).addClass('current');
                $(".swiper-count #now").text(now_index);
                $(".swiper-count #total").text(total_index);

                /* autoplay */
                if ( now_index > total_index ) {
                    now_index = 1;
                }

                $('.sct4 .slide_progress .progressbar .item').removeClass('active');
                $('.sct4 .slide_progress .progressbar .item._' + now_index).addClass('active');

                $('.slide_progress .btn_stop').click(function() {
                    $('.slide_progress .playing_status').addClass('pause');
                    $('.slide_progress .active span.now').addClass('pause');
                    slide4_swiper.autoplay.stop();
                });

                $('.slide_progress .btn_start').click(function() {
                    $('.slide_progress .playing_status').removeClass('pause');
                    $('.slide_progress .active span.now').removeClass('pause');
                    $('.slide_progress .active span.now').addClass('restart');
                    setTimeout(function () {
                        $('.slide_progress .active span.now').removeClass('restart');
                    }, 100);
                    slide4_swiper.autoplay.start();
                });
            },
            touchEnd: function () {
            }
        }
    });
}

function slide4_episode_select(e) {
    let slide4_swiper = document.querySelector('.slide4_swiper').swiper;
    slide4_swiper.slideTo(e, 500, false);
}

function slide4_episode_view() {
    // 전처리
    let maskWidth  = window.document.body.clientWidth;

    // 1. 모바일 헤더 숨김 및 나타나게 하기
    $('.sct4 .swiper-slide, .episode_view').on('click',function(){
        $('#care_modal_wrap').css('position','relative');

        // 1. 사이즈별 간격 조절
        maskWidth  = window.document.body.clientWidth;
        if(maskWidth <= 1140){
            if(fullpageCheck()){
                $('#header').hide();
                $('.fp-top').hide();
                $('.quick_bar_m').hide();
            }
        }

    });
    $('#care_close').on('click',function(){
        fullpageScrollStop(false);
        if(fullpageCheck()) {
            $('#care_modal_wrap').css('position','');
        }
        // 1. 사이즈별 간격 조절
        maskWidth  = window.document.body.clientWidth;
        if(maskWidth <= 1140){
            if(fullpageCheck()){
                $('#header').show();
                $('.fp-top').show();
                $('.quick_bar_m').show();
            }
        }
    });

    // 2. 스크롤 기능 막기
    let checkScreenY = 0;
    let totalScroll = 0;
    $('#care_modal_wrap').on('scroll touchmove mousewheel', function(event) {

        maskWidth  = window.document.body.clientWidth;

        if(maskWidth <= 1140){
            if(event.type == 'touchmove'){
                fullpageScrollStop(true);
                if(event.originalEvent.changedTouches[0].screenY - checkScreenY > 0) {
                    totalScroll = $('.view_text').scrollTop() - 100;
                }else{
                    totalScroll = $('.view_text').scrollTop() + 100;
                }
                $('.view_text').stop().animate({scrollTop : totalScroll}, 20);
                checkScreenY = event.originalEvent.changedTouches[0].screenY;
            }
        }

        if (event.target == document.getElementById('care_modal_wrap')) {
            event.preventDefault();
            event.stopPropagation();
            fullpageScrollStop(false);
        }else{
            fullpageScrollStop(true);
        }

    });
}

function slide5_map_load() {
    setTimeout(function() {
        let mapContainer = document.getElementById('content_map'),
            mapOption = {
                center: new kakao.maps.LatLng(35.15720, 129.0588),
                draggable: false,
                level: 4
            };

        let map = new kakao.maps.Map(mapContainer, mapOption);

        let imageSrc = 'https://cheongmac.blob.core.windows.net/main/ic_main_slide5_marker_1.gif',
            imageSize = new kakao.maps.Size(72.5, 100),
            imageOption = {offset: new kakao.maps.Point(36, 66)};

        let markerImage = new kakao.maps.MarkerImage(imageSrc, imageSize, imageOption),
            markerPosition = new kakao.maps.LatLng(35.15665, 129.05948);

        let marker = new kakao.maps.Marker({
            position: markerPosition,
            image: markerImage
        });

        marker.setMap(map);
        map.relayout();
    }, 1000);
}