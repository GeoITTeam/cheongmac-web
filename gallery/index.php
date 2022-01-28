<?php
include_once('_head.php');

$IMG_URL = 'https://cheongmac.blob.core.windows.net/gallery';

$preparing = true;
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/gallery.css"/>

<?php if ( $preparing ) {
?>
<script>
    $('#header').addClass('transparent');
</script>

<div class="gallery pc">
    <div class="outer" style="height: 100%;">
        <video class="bg_obj" src="<?=$IMG_URL?>/bg_video_h.mp4" muted autoplay loop playsinline></video>
        <div class="swiper pc_slide_intro">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="content intro">
                        <img class="title" src="<?=$IMG_URL?>/title_preparing.png" style="width: 515px;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="gallery m">
    <div class="outer" style="height: 100%;">
        <video class="bg_obj" src="<?=$IMG_URL?>/bg_video_v.mp4" muted loop autoplay playsinline></video>
        <div class="inner">
            <div class="content intro">
                <img class="title" src="<?=$IMG_URL?>/title_preparing.png" style="width: 66%;">
            </div>
        </div>
    </div>
</div>
<?php
} else { // 원본
?>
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
                            <div class="story" onclick="detail_view('story', '1')">
                                <h1>STORY</h1>
                                <p>청맥은 다양한 문화가치를
                                    환우분들과 공유하고자 합니다.</p>
                                <span class="more_btn"></span>
                                <span class="bg"></span>
                                <span class="bg_darkly"></span>
                            </div>
                            <div class="works" onclick="detail_view('work', '1')">
                                <h1>WORKS</h1>
                                <p>현재 전시 중인 작품과
                                    작품해설을 안내드립니다.</p>
                                <span class="more_btn"></span>
                                <span class="bg"></span>
                                <span class="bg_darkly"></span>
                            </div>
                            <div class="artist" onclick="detail_view('artist', '1')">
                                <h1>ARTIST</h1>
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
                                    <div class="item slide_1" onclick="detail_view('story', '0')">
                                        <p class="title">Story</p>
                                        <p class="desc">박용범 원장 : 청맥 갤러리 기념사</p>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="item slide_2" onclick="detail_view('story', '1')">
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
         * 01) INIT
         * **************************************** */
        $('#header').addClass('transparent');

        /* **************************************** *
         * 02) ON READY
         * **************************************** */
        $(document).ready(function () {
            m_ios_check();
        });

        /* **************************************** *
         * 03) ON LOAD
         * **************************************** */
        window.onload = function () {
            // mobile init
            var deviceWidth = $(window).width();
            if (deviceWidth <= '1140') {
                m_init();
                m_slide_make();
            } else {
                pc_height_match();
            }
        };

        /* **************************************** *
         * 04) SWIPER SLIDE
         * **************************************** */
        var pc_slide_intro = new Swiper(".pc_slide_intro", {
            direction: "vertical",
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
                touchStart: function () {
                    pc_slide_intro.slideNext();
                },
                keyPress: function (e, keyCode) {
                    if ( keyCode === 13 || keyCode === 40 ) {
                        pc_slide_intro.slideNext();
                    }
                }
            }
        });

        var m_slide_intro_story = new Swiper(".m_slide_intro_story", {
            pagination: {
                el: ".swiper-pagination",
            },
        });

        function make_m_slide_intro_works() {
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

        function make_m_slide_intro_artist() {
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
         * 05) ON TOUCH EVENT (MOBILE)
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
         * 06) FUNCTIONS
         * **************************************** */
        function pc_height_match() {
            var height_array = $(".gallery.pc .content.menu p").map(function () {
                return $(this).height();
            }).get();
            var max_height = Math.max.apply(Math, height_array);
            $(".gallery.pc .content.menu p").height(max_height);
        }

        function m_init() {
            $('body').addClass('anti_scroll');
            setTimeout(function () {
                scrollTo(0, 0);
            }, 100);
        }

        function m_ios_check() {
            // 100vh error solving
            var varUA = navigator.userAgent.toLowerCase();
            if ( varUA.indexOf("iphone") > -1||varUA.indexOf("ipad") > -1||varUA.indexOf("ipod") > -1 ) {
                $('.gallery.m .intro').addClass('ios');
            }
        }

        function m_slide_make() {
            get_works_all();
            get_artist_all();
        }

        /* **************************************** *
         * 07) DATA
         * **************************************** */
        function get_works_all() {
            dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/works/preview';
            axios
                .get(dataURL, {
                    headers: {
                        accept: 'application/json',
                    }
                })
                .then((res) => {
                    let data = res.data;
                    data.forEach(function(e){
                        $(".m_slide_intro_works .swiper-wrapper").append(
                            "<div class='swiper-slide'>" +
                            "<div class='item' onclick=\"detail_view('work', "+e.artist.id+")\">" +
                            "<img class='thumbnail' src='"+e.imageUrl+"'>" +
                            "<span class='bg_darkly'></span>" +
                            "<p class='desc'>"+e.artist.name+" 作</p>" +
                            "<p class='name'>"+e.name+"</p>" +
                            "</div>" +
                            "</div>");
                    });
                    make_m_slide_intro_works();
                })
                .catch(() => {
                    alert('오류가 발생하였습니다.');
                    location.replace('https://www.yeshazi.com')
                });
        }

        function get_artist_all() {
            dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/artists/preview';
            axios
                .get(dataURL, {
                    headers: {
                        accept: 'application/json',
                    }
                })
                .then((res) => {
                    let data = res.data;
                    data.forEach(function(e){
                        $(".m_slide_intro_artist .swiper-wrapper").append(
                            "<div class='swiper-slide'>" +
                            "<div class='item' onclick=\"detail_view('artist', "+e.id+")\">" +
                            "<img class='thumbnail' src='"+e.imageUrl+"'>" +
                            "<span class='bg_darkly'></span>" +
                            "<p class='desc'>"+e.name+"</p>" +
                            "<p class='name'>"+e.nameEnglish+"</p>" +
                            "</div>" +
                            "</div>");
                    });
                    make_m_slide_intro_artist();
                })
                .catch(() => {
                    alert('오류가 발생하였습니다.');
                    location.replace('https://www.yeshazi.com')
                });
        }
    </script>
<?php
}
?>
