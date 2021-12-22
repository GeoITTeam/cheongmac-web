<?php
include_once('_head.php');
include_once('modal_gvideo.php');
include_once('../04/modal_video.php');

$IMG_URL = 'https://cheongmac.blob.core.windows.net/gallery';
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/gallery.css"/>

<div class="gallery pc">
    <div class="outer">
        <div class="cover story">
            <span class="bg"></span>
            <img class="title" src="<?=$IMG_URL?>/title_story_pc.png">
            <div class="scroll_down">
                <p>Scroll</p>
                <span class="scroll_move"></span>
            </div>
        </div>
        <div class="content detail story">
            <div class="section introduce">
                <div class="info">
                    <h3 id="subtitle" class="subtitle">INTERVIEW</h3>
                    <h1 id="story_title" class="title">
                        박용범 원장<br>
                        <span class="sub">: 청맥 갤러리 기념사</span>
                    </h1>
                    <h3 id="description" class="description">
                        모든 분들의 얼굴에도 그림처럼 웃음 꽃이 피게 되길 간절히 소망합니다.
                    </h3>
                </div>
                <div class="option_box more">
                    <div class="slide_move">
                        <span class="prev">
                            <img src="<?=$IMG_URL?>/btn_prev.svg">
                        </span>
                        <span class="all">
                            <span id="_artist_activeNum">1</span>
                            <span class="between"> / </span>
                            <span id="_artist_length">2</span>
                        </span>
                        <span class="next">
                            <img src="<?=$IMG_URL?>/btn_next.svg">
                        </span>
                    </div>
                </div>
            </div>
            <div class="section gallery">
                <div class="swiper pc_work_priview_slide">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="thumnail" >
                                <img id="story_video2" src="<?=$IMG_URL?>/story_1_pc.png" onclick="video_open('<iframe src=\'<?=ST_VIDEO_URL?>/gallery_story_introduction.mp4\' title=\'YouTube video player\' frameborder=\'0\' allow=\'control; playsinline; accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\' allowfullscreen></iframe>')" />
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="thumnail" >
                                <img id="story_video1" src="<?=$IMG_URL?>/story_2_pc.png" onclick="gvideo_open('<iframe src=\'https://www.youtube.com/embed/hMJ1DagLMrI\' title=\'YouTube video player\'' +
                                        ' frameborder=\'0\' allow=\'control; playsinline; accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\'' +
                                        ' allowfullscreen></iframe>')"/>
                            </div>
                        </div>
                        <div class="swiper-slide">
                        </div>
                    </div>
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
            <div class="section artist_list">
                <div class='item _0' onclick='story_change(0)'>박용범 원장</div>
                <div class='item _1' onclick='story_change(1)'>갤러리 설치기</div>
            </div>
            <div class="section main_thumbanil">
                <img class="thumbnail" id="_work_img" onclick="gvideo_open('<iframe src=\'https://www.youtube.com/embed/hMJ1DagLMrI\' title=\'YouTube video player\'' +
                                        ' frameborder=\'0\' allow=\'control; playsinline; accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\'' +
                                        ' allowfullscreen></iframe>')">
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

    let dataStorys = [
        {
            type: "Interview",
            imageUrl: "https://cheongmac.blob.core.windows.net/gallery/story_1_m.png",
            title: "박용범 원장 : 청맥 갤러리 기념사",
            date: "2021.12.14",
            description: "모든 분들의 얼굴에도 그림처럼 웃음 꽃이 피게 되길 간절히 소망합니다."
        },
        {
            type: "Gallery Episode",
            imageUrl: "https://cheongmac.blob.core.windows.net/gallery/story_2_m.png",
            title: "청맥병원 속 ‘웃는얼굴’",
            date: "2021.12.14",
            description: "환자분들을 생각하며 오픈한 청맥갤러리 설치 과정을 담았습니다."
        }
    ];

    /* **************************************** *
     * 02) ON READY
     * **************************************** */
    $(document).ready(function () {
        let pc_work_priview_slide = new Swiper(".pc_work_priview_slide", {
            slidesPerView: 1.9,
            mousewheel: true,
            loop: false,
            navigation: {
                nextEl: ".next",
                prevEl: ".prev",
            },
            on: {
                init: function () {
                    const pc_work_priview_slide = document.querySelector('.pc_work_priview_slide').swiper;
                },
                slideChange: function () {
                    let works_slide_length = pc_work_priview_slide.slides.length;
                    $('#_artist_activeNum').text(this.realIndex + 1);
                    $('#_artist_length').text(works_slide_length - 1);

                    switch(this.realIndex + 1){
                        case 1:
                            $('#story_video1').attr('onclick',"");
                            $('#story_video2').attr('onclick',"video_open(\'<iframe src=\\'<?=ST_VIDEO_URL?>/gallery_story_introduction.mp4\\' title=\\'YouTube video player\\' frameborder=\\'0\\' allow=\\'control; playsinline; accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\\' allowfullscreen></iframe>\')");
                            $('#subtitle').text('INTERVIEW');
                            $('#story_title').html('박용범 원장<br><span class=\"sub\">: 청맥 갤러리 기념사</span>');
                            $('#description').html('모든 분들의 얼굴에도 그림처럼 웃음 꽃이 피게 되길 간절히 소망합니다.');
                            break;
                        default:
                            $('#story_video1').attr('onclick',"gvideo_open(\'<iframe src=\\'https://www.youtube.com/embed/hMJ1DagLMrI\\' title=\\'YouTube video player\\' frameborder=\\'0\\' allow=\\'control; playsinline; accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture allowfullscreen\\'></iframe>\')");
                            $('#story_video2').attr('onclick',"");
                            $('#subtitle').text('EPISODE');
                            $('#story_title').html('갤러리 설치기<br><span class=\"sub\">: 청맥 속 ‘웃는얼굴’</span>');
                            $('#description').html('환자분들을 생각하며 오픈한 청맥갤러리 설치 과정을 담았습니다.');
                    }
                },
            }
        });

        $('.gallery.m .artist_list .item').removeClass('active');
        $('.gallery.m .artist_list .item._0').addClass('active');

        $('#_type').text(dataStorys[0].type);
        $('#_work_img').attr('src', dataStorys[0].imageUrl);
        $('#_name').text(dataStorys[0].title);
        $('#_date').text(dataStorys[0].date);
        $('#_description').text(dataStorys[0].description);

    });

    /* **************************************** *
     * 03) MOUSE WHEEL EVENT (PC)
     * **************************************** */
    $('.cover').bind('wheel', function(){
        $('.cover .scroll_down, .cover .title').addClass('remove');

        setTimeout(function () {
            $('.content.detail').addClass('view');
        }, 200);

        setTimeout(function () {
            $('.cover').addClass('remove');
            $('#header').removeClass('transparent');
            $('.content.detail').addClass('view');
        }, 900);

        setTimeout(function () {
            $('.cover').remove();
        }, 2200);
    });


    /* **************************************** *
     * 04) FUNCTIONS
     * **************************************** */
    function story_change(selectedIndex) {
        $('.gallery.m .artist_list .item').removeClass('active');
        $('.gallery.m .artist_list .item._' + selectedIndex).addClass('active');
        $('#_type').text(dataStorys[selectedIndex].type);
        $('#_work_img').attr('src', dataStorys[selectedIndex].imageUrl);
        $('#_name').text(dataStorys[selectedIndex].title);
        $('#_date').text(dataStorys[selectedIndex].date);
        $('#_description').text(dataStorys[selectedIndex].description);

        switch(selectedIndex){
            case 1:
                $('#_work_img').attr('onclick',"gvideo_open(\'<iframe src=\\'https://www.youtube.com/embed/hMJ1DagLMrI\\' title=\\'YouTube video player\\' frameborder=\\'0\\' allow=\\'control; playsinline; accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture allowfullscreen\\'></iframe>\')");
                break;
            default:
                $('#_work_img').attr('onclick', "video_open(\'<iframe src=\\'<?=ST_VIDEO_URL?>/gallery_story_introduction.mp4\\' title=\\'YouTube video player\\' frameborder=\\'0\\' allow=\\'control; playsinline; accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\\' allowfullscreen></iframe>\')");
        }

        $('html, body').animate({scrollTop: 0}, 200);
    }
</script>