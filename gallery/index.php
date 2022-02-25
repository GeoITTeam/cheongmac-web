<?php
include_once('_head.php');

$IMG_URL = 'https://cheongmac.blob.core.windows.net/gallery';
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/gallery.css"/>

<div class="gallery pc">
    <div class="outer">
        <video class="bg_obj" src="<?=$IMG_URL?>/bg_video_h.mp4" muted autoplay loop playsinline></video>
        <div class="swiper pc_slide_intro">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="content intro">
                        <img class="title" src="<?=$IMG_URL?>/title_intro_pc.png">
                        <div class="scroll_down">
                            <p>Scroll</p>
                            <span class="scroll_move"></span>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="content menu">
                        <div class="story" onclick="pcDetailView('story')">
                            <h1>STORY</h1>
                            <p>청맥은 다양한 문화가치를
                                환우분들과 공유하고자 합니다.</p>
                            <span class="more_btn"></span>
                            <span class="bg"></span>
                            <span class="bg_darkly"></span>
                        </div>
                        <div class="works" onclick="pcDetailView('works')">
                            <h1>WORKS</h1>
                            <p>현재 전시 중인 작품과
                                작품해설을 안내드립니다.</p>
                            <span class="more_btn"></span>
                            <span class="bg"></span>
                            <span class="bg_darkly"></span>
                        </div>
                        <div class="artist" onclick="pcDetailView('artists')">
                            <h1>ARTISTS</h1>
                            <p>청맥갤러리와
                                함께하는 작가들을 소개합니다.</p>
                            <span class="more_btn"></span>
                            <span class="bg"></span>
                            <span class="bg_darkly"></span>
                        </div>
                        <div class="anti_drag"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="gallery m">
    <div class="outer">
        <video class="bg_obj" src="<?=$IMG_URL?>/bg_video_v.mp4" muted loop autoplay playsinline></video>
        <div class="inner">
            <div class="content intro">
                <img class="title" src="<?=$IMG_URL?>/title_intro_m.png">
                <div class="scroll_down">
                    <p>Scroll</p>
                    <span class="scroll_move"></span>
                </div>
            </div>
            <div class="content menu">
                <div class="story">
                    <div class="swiper m_slide_intro_story">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="item slide_1" onclick="mDetailView('story', 0)">
                                    <p class="title">Story</p>
                                    <p class="desc">박용범 원장 : 청맥 갤러리 기념사</p>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="item slide_2" onclick="mDetailView('story', 1)">
                                    <p class="title">Story</p>
                                    <p class="desc">청맥병원 속 ‘웃는얼굴’</p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
                <div class="works">
                    <p class="title">Works</p>
                    <div class="slide_count"><span class="works_active_slide"></span>/<span class="works_slide_length"></span></div>
                    <div class="swiper m_slide_intro_works">
                        <div class="swiper-wrapper"></div>
                    </div>
                </div>
                <div class="artist">
                    <p class="title">Artist</p>
                    <div class="slide_count"><span class="artist_active_slide"></span>/<span class="artist_slide_length"></span></div>
                    <div class="swiper m_slide_intro_artist">
                        <div class="swiper-wrapper"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="/js/gallery.js"></script>
<script>
    /* **************************************** *
     * 01) ON READY
     * **************************************** */
    $(document).ready(function () {
        $('#header').addClass('transparent');

        // init ( m )
        if ( deviceType === 'm' ) {
            mIosDeviceCheck();

            // get data ( mobile )
            getWorksPreview();
            getArtistsPreview();
        }
    });


    /* **************************************** *
     * 02) ON LOAD
     * **************************************** */
    $(window).load(function() {
        // desktop init
        if ( deviceType === 'pc' ) {
            // 1. make menu swiper slide
            pcMakeMenuSwiper();

            // 2. menu desc height match
            pcMenuDescriptionHeightMatch();
        }

        // mobile init
        if ( deviceType === 'm' ) {
            // init
            mInitSetting();

            // 1/3. story make swiper slide
            mMakeStorySwiper();

            // 2/3. works data append + make swiper slide
            for (var i=0; i<dataWorksPreview.length; i++) {
                $(".m_slide_intro_works .swiper-wrapper").append(
                    "<div class='swiper-slide'>" +
                    "<div class='item' onclick='mDetailView("+'"works", '+i+")'>" +
                    "<img class='thumbnail' src='"+dataWorksPreview[i].imageUrl+"'>" +
                    "<span class='bg_darkly'></span>" +
                    "<p class='desc'>"+dataWorksPreview[i].artist.name+" 作</p>" +
                    "<p class='name'>"+dataWorksPreview[i].name+"</p>" +
                    "</div>" +
                    "</div>"
                );
            }
            mMakeWorksSwiper();


            // 3/3. artists data append + make swiper slide
            for (var j=0; j<dataArtistsPreview.length; j++) {
                $(".m_slide_intro_artist .swiper-wrapper").append(
                    "<div class='swiper-slide'>" +
                    "<div class='item' onclick='mDetailView("+'"artists", '+j+")'>" +
                    "<img class='thumbnail' src='"+dataArtistsPreview[j].imageUrl+"'>" +
                    "<span class='bg_darkly'></span>" +
                    "<p class='desc'>"+dataArtistsPreview[j].name+"</p>" +
                    "<p class='name'>"+dataArtistsPreview[j].nameEnglish+"</p>" +
                    "</div>" +
                    "</div>"
                );
            }
            mMakeArtistsSwiper();
        }
    });


    /* **************************************** *
     * 03) SWIPER SLIDE
     * **************************************** */
    function pcMakeMenuSwiper() {
        var pc_slide_intro = new Swiper(".pc_slide_intro", {
            direction: "vertical",
            touchRatio: 0,
            mousewheel: true,
            keyboard: true,
            speed : 700,
            on: {
                slideChange: function () {
                    if ( this.realIndex == '1' ) {
                        clearTimeout(timer);
                        var timer = setTimeout(function () {
                            $('.anti_drag').addClass('unset');
                        }, 2200);
                    }
                },
                activeIndexChange: function () {
                    $('.anti_drag').removeClass('unset');
                },
                keyPress: function (e, keyCode) {
                    if ( keyCode === 13 || keyCode === 40 ) {
                        pc_slide_intro.slideNext();
                    }
                },
                touchEnd: function () {
                    pc_slide_intro.slideNext();
                },
            }
        });
    }

    function mMakeStorySwiper() {
        var m_slide_intro_story = new Swiper(".m_slide_intro_story", {
            pagination: {
                el: ".swiper-pagination",
            },
        });
    }

    function mMakeWorksSwiper() {
        var m_slide_intro_works = new Swiper(".m_slide_intro_works", {
            slidesPerView: 2.3,
            spaceBetween: 20,
            // freeMode: true,
            on: {
                init: function () {
                    const m_slide_intro_works = document.querySelector('.m_slide_intro_works').swiper;
                    var works_slide_length = m_slide_intro_works.slides.length;

                    $('.works_active_slide').text(this.realIndex + 1);
                    $('.works_slide_length').text(works_slide_length);
                },
                slideChange: function () {
                    $('.works_active_slide').text(this.realIndex + 1);
                },
            }
        });
    }

    function mMakeArtistsSwiper() {
        var m_slide_intro_artist = new Swiper(".m_slide_intro_artist", {
            slidesPerView: 1.2,
            spaceBetween: 20,
            // freeMode: true,
            on: {
                init: function () {
                    const m_slide_intro_artist = document.querySelector('.m_slide_intro_artist').swiper;
                    var works_slide_length = m_slide_intro_artist.slides.length;

                    $('.artist_active_slide').text(this.realIndex + 1);
                    $('.artist_slide_length').text(works_slide_length);
                },
                slideChange: function () {
                    $('.artist_active_slide').text(this.realIndex + 1);
                },
            }
        });
    }


    /* **************************************** *
     * 04) ON TOUCH EVENT (MOBILE)
     * **************************************** */
    var ts;
    $('.gallery.m .content.intro').bind('touchstart', function (e) {
        ts = e.originalEvent.touches[0].clientY;
    });
    $('.gallery.m .content.intro').bind('touchend', function (e) {
        var te = e.originalEvent.changedTouches[0].clientY;
        // touch down->up
        if (ts > te + 5 && $(document).scrollTop() <= 50 ) {
            setTimeout(function () {
                $('body').removeClass('anti_scroll');
            }, 100);
            $('.gallery.m .content.menu').addClass('begin');
            $('.content.intro').remove();
        }
    });


    /* **************************************** *
     * 05) FUNCTIONS
     * **************************************** */
    function pcMenuDescriptionHeightMatch() {
        var height_array = $(".gallery.pc .content.menu p").map(function () {
            return $(this).height();
        }).get();
        var max_height = Math.max.apply(Math, height_array);
        $(".gallery.pc .content.menu p").height(max_height);
    }

    function mIosDeviceCheck() {
        // 100vh error solving
        var varUA = navigator.userAgent.toLowerCase();
        if ( varUA.indexOf("iphone") > -1||varUA.indexOf("ipad") > -1||varUA.indexOf("ipod") > -1 ) {
            $('.gallery.m .intro').addClass('ios');
        }
    }

    function mInitSetting() {
        $('body').addClass('anti_scroll');
        setTimeout(function () {
            scrollTo(0, 0);
        }, 100);
    }
</script>