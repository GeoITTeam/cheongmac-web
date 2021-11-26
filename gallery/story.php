<?php
include_once('_head.php');

$IMG_URL = 'https://cheongmac.blob.core.windows.net/gallery';
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/gallery.css"/>

<div class="gallery pc">
    <div class="outer">
        <div class="cover story" style="display: none;">
            <span class="bg"></span>
            <img class="title" src="<?=$IMG_URL?>/title_story_pc.png">
            <div class="scroll_down">
                <p>Scroll</p>
                <span class="scroll_move"></span>
            </div>
        </div>
        <div class="content detail story"  style="opacity: 1;">
            <div class="section introduce">
                <div class="info">
                    <h3 class="subtitle">INTERVIEW</h3>
                    <h1 class="title">
                        박용범 원장<br>
                        <span class="sub">: 청맥 갤러리 기념사</span>
                    </h1>
                    <h3 class="description">
                        환자분들에게 전해드리고 싶은 감사와
                        응원의 마음으로 청맥갤러리를 오픈하게
                        되었습니다.
                    </h3>
                </div>
                <div class="option_box more">
                    <div class="slide_move">
                        <span class="prev" onclick="slide_change('prev')">
                            <img src="<?=$IMG_URL?>/btn_prev.svg">
                        </span>
                        <span class="all">
                            <span id="_artist_activeNum">1</span>
                            <span class="between"> / </span>
                            <span id="_artist_length">2</span>
                        </span>
                        <span class="next" onclick="slide_change('next')">
                            <img src="<?=$IMG_URL?>/btn_next.svg">
                        </span>
                    </div>
                </div>
            </div>
            <div class="section gallery">
                <div class="swiper pc_work_priview_slide">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <video src="<?=$IMG_URL?>/bg_video_h.mp4" muted autoplay loop playsinline></video>
                        </div>
                        <div class="swiper-slide">
                            <video src="<?=$IMG_URL?>/bg_video_v.mp4" muted autoplay loop playsinline></video>
                        </div>
                        <div class="swiper-slide">
                        </div>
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
        var type = getParameterByName('num');
        var artist_num = (type) ? type : 1;

        setTimeout(function () {
            get_story(artist_num);
        }, 200);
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
     * 04) SWIPER SLIDE
     * **************************************** */
    function make_m_other_work_slide() {
        var m_other_work_slide = new Swiper(".m_other_work_slide", {
            slidesPerView: "auto",
            spaceBetween: 20,
        });
    }

    function make_pc_story_priview_slide() {
        var pc_work_priview_slide = new Swiper(".pc_work_priview_slide", {
            slidesPerView: 2,
            navigation: {
                nextEl: ".next",
                prevEl: ".prev",
            },
            on: {
                init: function () {
                    const pc_work_priview_slide = document.querySelector('.pc_work_priview_slide').swiper;
                    let works_slide_length = pc_work_priview_slide.slides.length;

                    if ( works_slide_length === 0 ) {
                        works_slide_length = 1;
                    }

                    console.log(works_slide_length);

                    $('#_artist_activeNum').text(this.realIndex + 1);
                    $('#_artist_length').text(works_slide_length);
                },
                slideChange: function () {
                    $('#_artist_activeNum').text(this.realIndex + 1);
                },
            }
        });
    }

    /* **************************************** *
     * 05) FUNCTIONS
     * **************************************** */
    function get_story(num) {
        let data = res.data;
        var deviceWidth = $(window).width();
        if (deviceWidth <= '1140') {
            // 모바일
            /*                    $('.gallery.m .artist_list .item').removeClass('active');
                                $('.gallery.m .artist_list .item._' + num).addClass('active');

                                $('.gallery.m #_name').text(data[0].artist.name);
                                $('.gallery.m #_nameEnglish').text(data[0].artist.nameEnglish);
                                $('.gallery.m #_work_img').attr('src', data[0].imageUrl);
                                $('.gallery.m #_work_name').text(data[0].name);
                                $('.gallery.m #_info').text(data[0].info);
                                $('.gallery.m #_description').text(data[0].artist.description);

                                $(".m_other_work_slide .swiper-wrapper .swiper-slide").remove();
                                data.forEach(function(e){
                                    $(".m_other_work_slide .swiper-wrapper").append(
                                        "<div class='swiper-slide'>" +
                                        "<div class='item' onclick=\"detail_view('work', "+e.artist.id+")\">" +
                                        "<img class='thumbnail' src='"+e.imageUrl+"'>" +
                                        "<p class='work_name'>"+e.name+"</p>" +
                                        "<p class='name'>"+e.artist.name+" 作</p>" +
                                        "</div>" +
                                        "</div>");
                                });

                                make_m_other_work_slide();*/
        } else {
            // PC
            $(".pc_work_priview_slide .swiper-wrapper .swiper-slide").remove();

            data.forEach(function(e){
                $('.gallery.pc .pc_work_priview_slide .swiper-wrapper').append(

                );
            });

            make_pc_work_priview_slide();
            /*
            $('.gallery.pc #_name').text(data[0].artist.name);
            $('.gallery.pc #_nameEnglish').text(data[0].artist.nameEnglish);
            $('.gallery.pc #_info').text(data[0].artist.info);
            $('.gallery.pc #_about').text(data[0].artist.about);
            $('.gallery.pc #_work_img').attr('src', data[0].imageUrl);
            $('.gallery.pc #_artist_img').attr('src', data[0].artist.imageUrl);
            $('.gallery.pc #_description').text(data[0].artist.abo);

            $('.gallery.pc #_artist_activeNum').text(data[0].artist.id);
            */
        }
    }

    function slide_change(direction) {
        var active_slide = parseInt($('.gallery.pc #_artist_activeNum').text());
        var slide_length = parseInt($('.gallery.pc #_artist_length').text());

        if ( direction === 'prev' ) {
            if ( active_slide - 1 < 1 ) {
                active_slide = slide_length;
            } else {
                active_slide--;
            }
            $('.gallery.pc #_artist_activeNum').text(active_slide);
        }

        if ( direction === 'next' ) {
            if ( active_slide + 1 > slide_length ) {
                active_slide = 1;
            } else {
                active_slide++;
            }
            $('.gallery.pc #_artist_activeNum').text(active_slide);
        }

        get_story(active_slide);
    }
    ;
</script>