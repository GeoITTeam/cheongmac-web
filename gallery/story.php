<?php
include_once('_head.php');

$IMG_URL = 'https://cheongmac.blob.core.windows.net/gallery';
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/gallery.css"/>

<div class="gallery pc">
    <div class="outer">
        <div class="cover story">
            <span class="bg"></span>
            <img class="title" src="<?=$IMG_URL?>/title_story_pc.png">
        </div>

        <div class="content detail story">
            <div class="section introduce">
                <div class="info">
                    <h3 id="subtitle" class="subtitle"></h3>
                    <h1 id="story_title" class="title"></h1>
                    <h2 id="story_title_sub" class="sub"></h2>
                    <h3 id="description" class="description"></h3>
                </div>
                <div class="option_box more">
                    <div class="slide_move">
                        <span class="btn_more_works" onclick="pcDetailView('works')">
                            <img src="<?=$IMG_URL?>/btn_more_works.svg">
                        </span>
                        <span class="all">
                            <span class="between"> / </span>
                        </span>
                        <span class="btn_more_artists" onclick="pcDetailView('artists')">
                            <img src="<?=$IMG_URL?>/btn_more_artists.svg">
                        </span>
                    </div>
                </div>
            </div>
            <div class="section gallery">
                <div class="swiper pc_work_priview_slide">
                    <div class="swiper-wrapper"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="gallery m story">
    <div class="outer">
        <div class="content detail type">
            <h2>Story</h2>
            <h1 id="_type"></h1>
        </div>
        <div class="content detail m_artist_intro">
            <div class="section artist_list"></div>
            <div class="section main_thumbanil">
                <img class="thumbnail" id="_work_img">
            </div>
        </div>
        <div class="content detail m_introduce">
            <div class="section artist_info align_start">
                <p class="name"><span id="_name"></span></p>
                <p class="info mt_8"><span id="_hit"></span> <span id="_date"></span></p>
            </div>
            <p class="section work_desc" id="_description"></p>
        </div>
    </div>
</div>

<script type="text/javascript" src="/js/gallery.js"></script>
<script>
    /* **************************************** *
     * 01) INIT
     * **************************************** */
    // data input
    let dataStories = [
        {
            type: "Interview",
            imageUrl: "https://cheongmac.blob.core.windows.net/gallery/story_0_" + deviceType + ".png",
            videoUrl: "https://cheongmac.blob.core.windows.net/video/gallery_story_introduction.mp4",
            mainTitle: "박용범 원장",
            subTitle: ": 청맥 갤러리 기념사",
            description: "모든 분들의 얼굴에도 그림처럼 웃음 꽃이 피게 되길 간절히 소망합니다.",
            date: "2021.12.14"
        },
        {
            type: "Episode",
            imageUrl: "https://cheongmac.blob.core.windows.net/gallery/story_1_" + deviceType + ".png",
            videoUrl: "https://www.youtube.com/embed/hMJ1DagLMrI",
            mainTitle: "갤러리 설치기",
            subTitle: ": 청맥 속 '웃는 얼굴'",
            description: "환자분들을 생각하며 오픈한 청맥갤러리 설치 과정을 담았습니다.",
            date: "2021.12.14"
        }
    ];


    /* **************************************** *
     * 02) ON READY
     * **************************************** */
    $(document).ready(function () {
        // init ( desktop )
        if ( deviceType === 'pc' ) {
            $('#header').addClass('transparent');
        }
    });


    /* **************************************** *
     * 03) ON LOAD
     * **************************************** */
    $(window).load(function() {
        // desktop init
        if ( deviceType === 'pc' ) {
            // 1. stories data append
            dataStories.forEach(function(e, i){
                $('.gallery.pc .pc_work_priview_slide .swiper-wrapper').append(
                    "<div class='swiper-slide'>" +
                    "<div class='thumnail'>" +
                    "<img src='https://cheongmac.blob.core.windows.net/gallery/story_"+i+"_pc.png' onclick='gb_video_open("+i+")'/>" +
                    "</div>" +
                    "</div>"
                );
            });

            // 2. dummy slide item
            $('.gallery.pc .pc_work_priview_slide .swiper-wrapper').append("<div class='swiper-slide'></div>");

            // 3. make slide
            pcMakeStoriesSwiper();
        }

        // mobile init
        if ( deviceType === 'm' ) {
            // 1. stories data append
            dataStories.forEach(function(e, i){
                $('.gallery.m .artist_list').append(
                    "<div class='item _"+i+"' onclick='mStoriesDataChange("+i+")'>"+e.mainTitle+"</div>"
                );
            });

            mStoriesDataChange(currentIndex);
        }
    });


    /* **************************************** *
     * 04) SWIPER SLIDE
     * **************************************** */
    function pcMakeStoriesSwiper() {
        let pc_work_priview_slide = new Swiper(".pc_work_priview_slide", {
            slidesPerView: 1.9,
            mousewheel: true,
            loop: false,
            on: {
                init: function () {
                    pcStoriesDataChange(this.realIndex);
                    let currentIndex = 0;
                    let swiperLength = this.slides.length - 1;
                    let isPaused = false;
                    let storyIntervalTimer = 4000;

                    $(".pc_work_priview_slide").mouseenter(function(){ isPaused = true; });
                    $(".pc_work_priview_slide").mouseleave(function(){ isPaused = false; });

                    setTimeout(function (){
                        var timer = setInterval(function () {
                            if (!isPaused) {
                                ++currentIndex;
                                if (currentIndex >= swiperLength) {
                                    currentIndex = 0;
                                    pc_work_priview_slide.slideTo(0, 1000);
                                } else {
                                    pc_work_priview_slide.slideTo(currentIndex, 1000);
                                }
                            }
                        }, storyIntervalTimer);
                    }, pcCoverRemoveDelay)

                },
                activeIndexChange: function () {
                    pcStoriesDataChange(this.realIndex);
                },
            }
        });
    }


    /* **************************************** *
     * 05) FUNCTIONS
     * **************************************** */
    function pcStoriesDataChange(selectedIndex) {
        $('#subtitle').text(dataStories[selectedIndex].type);
        $('#story_title').text(dataStories[selectedIndex].mainTitle);
        $('#story_title_sub').text(dataStories[selectedIndex].subTitle);
        $('#description').text(dataStories[selectedIndex].description);
    }

    function mStoriesDataChange(selectedIndex) {
        try {
            $('#_type').text(dataStories[selectedIndex].type);
            $('#_work_img').attr('src', dataStories[selectedIndex].imageUrl);
            $('#_work_img').attr('onclick', "gb_video_open(" + selectedIndex + ")");
            $('#_name').text(dataStories[selectedIndex].mainTitle + " " + dataStories[selectedIndex].subTitle);
            $('#_date').text(dataStories[selectedIndex].date);
            $('#_description').text(dataStories[selectedIndex].description);

            $('.gallery.m .artist_list .item').removeClass('active');
            setTimeout(function () {
                $('.gallery.m .artist_list .item._' + selectedIndex).addClass('active');
            }, 100);
        } catch ( e ){
            location.replace('https://www.yeshazi.com/gallery/story.php?id=0')
        } finally {
            $('html, body').animate({scrollTop: 0}, 200);
        }
    }
</script>