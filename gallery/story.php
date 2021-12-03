<?php
include_once('_head.php');
include_once('modal_gvideo.php');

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
                        환자분들에게 전해드리고 싶은 감사와<br>
                        응원의 마음으로 청맥갤러리를 오픈하게<br>
                        되었습니다.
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
                                <img id="story_video1" src="<?=$IMG_URL?>/story_1_pc.png" onclick="gvideo_open('<iframe src=\'<?=ST_VIDEO_URL?>/root04_1_4_mov.mp4\' title=\'YouTube video player\'' +
                                        ' frameborder=\'0\' allow=\'control; playsinline; accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\'' +
                                        ' allowfullscreen></iframe>')"/>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="thumnail" >
                                <img id="story_video2" src="<?=$IMG_URL?>/story_2_pc.png" onclick=""/>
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

<div class="gallery m">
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
    let type = getParameterByName('num');
    let artist_num = (type) ? type : 0;

    let direct = getParameterByName('direct');
    let direct_num = (direct) ? direct : 0;

    let dataStorys = [
            {
                type: "Episode",
                imageUrl: "https://cheongmac.blob.core.windows.net/gallery/story_1.png",
                title: "청맥병원 속‘웃는얼굴’",
                date: "2021.12.14",
                description: "더 나은 내일을 위해 찾아오는 발걸음 이지만 병원이 주는 차갑고\n낯선 느낌들이 환자들에게 가까이 다가가기 어렵게 하는 것은\n아닌가. 라는 고민으로 작지만 청맥으로 찾아오시는 걸음을 행복\n하게 해드리고 싶어 오래전 부터 준비해오던 것이 ‘청맥갤러리’\n였습니다.\n병실은 물론 복도에도 설치될 그림들을 통해 청맥병원과 함께 하\n시는 모든 분들에 얼굴에도 그림처럼 웃음 꽃이 피게 되길 간절히\n소망합니다."
            },
            {
                type: "Interview",
                imageUrl: "https://cheongmac.blob.core.windows.net/gallery/story_2.png",
                title: "박용범 원장 : 청맥 갤러리 기념사",
                date: "2021.12.14",
                description: "더 나은 내일을 위해 찾아오는 발걸음 이지만 병원이 주는 차갑고\n낯선 느낌들이 환자들에게 가까이 다가가기 어렵게 하는 것은\n아닌가. 라는 고민으로 작지만 청맥으로 찾아오시는 걸음을 행복\n하게 해드리고 싶어 오래전 부터 준비해오던 것이 ‘청맥갤러리’\n였습니다.\n병실은 물론 복도에도 설치될 그림들을 통해 청맥병원과 함께 하\n시는 모든 분들에 얼굴에도 그림처럼 웃음 꽃이 피게 되길 간절히\n소망합니다."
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
                            $('#story_video1').attr('onclick',"gvideo_open(\'<iframe src=\\'https://cheongmac.blob.core.windows.net/video/root04_1_4_mov.mp4\\' title=\\'YouTube video player\\' frameborder=\\'0\\' allow=\\'control; playsinline; accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture allowfullscreen\\'></iframe>\')");
                            $('#story_video2').attr('onclick',"");
                            $('#subtitle').text('INTERVIEW');
                            $('#story_title').html('박용범 원장<br><span class=\"sub\">: 청맥 갤러리 기념사</span>');
                            $('#description').html('환자분들에게 전해드리고 싶은 감사와<br>응원의 마음으로 청맥갤러리를 오픈하게<br>되었습니다.');
                            break;
                        default:
                            $('#story_video1').attr('onclick',"");
                            $('#story_video2').attr('onclick',"gvideo_open(\'<iframe src=\\'https://cheongmac.blob.core.windows.net/video/root04_1_4_mov.mp4\\' title=\\'YouTube video player\\' frameborder=\\'0\\' allow=\\'control; playsinline; accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture allowfullscreen\\'></iframe>\')");
                            $('#subtitle').text('Episode');
                            $('#story_title').html('청맥병원 속<br><span class=\"sub\">: 웃는얼굴</span>');
                            $('#description').html('환자분들에게 전해드리고 싶은 감사와<br>응원의 마음으로 청맥갤러리를 오픈하게<br>되었습니다.');
                    }
                },
            }
        });

        $('.gallery.m .artist_list .item').removeClass('active');
        $('.gallery.m .artist_list .item._' + artist_num).addClass('active');

        $('#_type').text(dataStorys[artist_num].type);
        $('#_work_img').attr('src', dataStorys[artist_num].imageUrl);
        $('#_name').text(dataStorys[artist_num].title);
        $('#_date').text(dataStorys[artist_num].date);
        $('#_description').text(dataStorys[artist_num].description);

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
        $('#_type').text(dataStorys[selectedIndex].type);
        $('#_work_img').attr('src', dataStorys[selectedIndex].imageUrl);
        $('#_name').text(dataStorys[selectedIndex].title);
        $('#_hit').text(dataStorys[selectedIndex].hit);
        $('#_date').text(dataStorys[selectedIndex].date);
        $('#_description').text(dataStorys[selectedIndex].description);

        $('html, body').animate({scrollTop: 0}, 200);
    }
</script>