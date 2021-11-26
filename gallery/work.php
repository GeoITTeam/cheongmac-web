<?php
include_once('_head.php');

$IMG_URL = 'https://cheongmac.blob.core.windows.net/gallery';
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/gallery.css"/>

<div class="gallery pc">
    <div class="outer">
        <div class="cover works" style="display: none"> <!-- ------------------------------------------------------- -->
            <span class="bg"></span>
            <img class="title" src="<?=$IMG_URL?>/title_works_pc.png">
            <div class="scroll_down">
                <p>Scroll</p>
                <span class="scroll_move"></span>
            </div>
        </div>
        <div class="content detail work" style="opacity: 1;"> <!-- ----------------------------------------------- -->
            <div class="section introduce">
                <div class="info">
                    <h3 class="orange">WORKS</h3>
                    <h1 class="smaller"><span id="_name"></span>
                        <span id="_artist_name" class="smaller"></span>
                    </h1>
                    <h3 class="gray smaller font_noto distance" id="_info"></h3>
                    <h3 class="orange">OTHER</h3>
                    <div class="artist_list"></div>
                </div>
                <div class="more" id="_more_btn">
                    <div class="more_btn"><span class="arrow"></span></div>
                    <p>작가 보러가기</p>
                </div>
            </div>
            <div class="section gallery">
                <div class="preview">
                    <div class="swiper pc_work_priview_slide">
                        <div class="swiper-wrapper"></div>
                    </div>
                </div>
                <div class="option_box">
                    <div class="slide_count pc_artists"><span id="_artist_activeNum"></span><span class="between">of</span><span id="_artist_length"></span></div>
                    <div class="slide_move"><span class="prev" onclick="slide_change('prev')"><img src="<?=$IMG_URL?>/btn_prev.svg"></span><span class="all"><img src="<?=$IMG_URL?>/btn_all.svg"></span><span class="next" onclick="slide_change('next')"><img src="<?=$IMG_URL?>/btn_next.svg"></span></div>
                </div>
            </div>
            <div class="view_all type_2">
                <div class="section works">

                </div>
            </div>
        </div>
    </div>
</div>

<div class="gallery m">
    <div class="outer">
        <div class="content detail type">
            <h2>Works</h2>
            <h1><span id="_name"></span> <span id="_nameEnglish"></span></h1>
        </div>
        <div class="content detail m_artist_intro">
            <div class="section artist_list"></div>
            <div class="section main_thumbanil">
                <img class="thumbnail" id="_work_img">
                <img class="fullscreen" src="https://cheongmac.blob.core.windows.net/gallery/btn_fullscreen.svg">
            </div>
        </div>
        <div class="content detail m_introduce">
            <div class="section artist_info align_start">
                <p class="name"><span id="_work_name"></span> / <span id="_name" class="smaller"></span>作</p>
                <p class="info" id="_info"></p>
            </div>
            <p class="section work_desc" id="_description">2</p>
            <div class="section other_work">
                <div class="title">Selected Works<p class="num">11</p></div>
                <div class="swiper m_other_work_slide">
                    <div class="swiper-wrapper"></div>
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
    // $('#header').addClass('transparent');

    /* **************************************** *
     * 02) ON READY
     * **************************************** */
    $(document).ready(function () {
        var type = getParameterByName('num');
        var artist_num = (type) ? type : 1;

        get_artist_all();
        setTimeout(function () {
            get_work(artist_num);
            get_artist(artist_num);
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

    function make_pc_work_priview_slide() {
        var pc_work_priview_slide = new Swiper(".pc_work_priview_slide", {
            effect: "fade",
            navigation: {
                nextEl: ".next",
                prevEl: ".prev",
            },
            on: {
                init: function () {
                    const pc_work_priview_slide = document.querySelector('.pc_work_priview_slide').swiper;
                    var works_slide_length = pc_work_priview_slide.slides.length;

                    if ( works_slide_length === 0 ) {
                        works_slide_length = 1;
                    }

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

    function get_artist_all() {
        dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/Artists/preview';
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {
                let data = res.data;

                var deviceWidth = $(window).width();
                if (deviceWidth <= '1140') {
                    // 모바일
                    data.forEach(function(e){
                        $('.gallery.m .section.artist_list').append(
                            "<div class='item _"+e.id+"' onclick='get_work("+e.id+")'>"+e.name+"作</div>"
                        );
                    });
                } else {
                    // PC
                    data.forEach(function(e){
                        $('.gallery.pc .detail .introduce .artist_list').append(
                            "<div class='item _"+e.id+"' onclick='get_work("+e.id+")' data-num="+e.id+">"+e.name+"</div>"
                        );
                    });
                }

            })
            .catch(() => {
                alert('오류가 발생하였습니다.');
                location.replace('https://www.yeshazi.com')
            });
    }

    function get_artist(num) {
        dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/Works/artistId/' + num;
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {
                let data = res.data;

                var deviceWidth = $(window).width();
                if (deviceWidth <= '1140') {
                    // 모바일
                    $('.gallery.m .artist_list .item').removeClass('active');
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

                    make_m_other_work_slide();
                } else {
                    // PC
                    $(".pc_work_priview_slide .swiper-wrapper .swiper-slide").remove();

                    data.forEach(function(e){
                        $('.gallery.pc .pc_work_priview_slide .swiper-wrapper').append(
                            "<div class='swiper-slide'>" +
                            "<img src='"+e.imageUrl+"'>" +
                            "</div>"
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
            })
            .catch(() => {
                alert('오류가 발생하였습니다.');
                location.replace('https://www.yeshazi.com')
            });
    }

    function get_work(num) {
        dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/Works/id/' + num;
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {
                let data = res.data;

                var deviceWidth = $(window).width();
                if (deviceWidth <= '1140') {
                    // 모바일
                    /*
                    $('.gallery.m .artist_list .item').removeClass('active');
                    $('.gallery.m .artist_list .item._' + num).addClass('active');

                    $('.gallery.m #_name').text(data[0].artist.name);
                    $('.gallery.m #_nameEnglish').text(data[0].artist.nameEnglish);
                    $('.gallery.m #_work_img').attr('src', data[0].artist.imageUrl);
                    $('.gallery.m #_location').text(data[0].location);
                    $('.gallery.m #_info').text(data[0].artist.info);
                    $('.gallery.m #_description').text(data[0].artist.description);

                    $(".m_other_work_slide .swiper-wrapper .swiper-slide").remove();
                    data.forEach(function(e){
                        $(".m_other_work_slide .swiper-wrapper").append(
                            "<div class='swiper-slide'>" +
                            "<div class='item' onclick=\"detail_view('work', "+e.artist.id+")\">" +
                            "<img class='thumbnail' src='"+e.imageUrl+"'>" +
                            "<p class='work_name'>"+e.artist.name+" 作</p>" +
                            "<p class='name'>"+e.name+"</p>" +
                            "</div>" +
                            "</div>");
                    });
                    make_m_other_work_slide();
                    */
                } else {
                    // PC
                    $('.gallery.pc .artist_list .item').removeClass('active');
                    $('.gallery.pc .artist_list .item._' + num).addClass('active');

                    $('.gallery.pc #_name').text(data.name);
                    $('.gallery.pc #_artist_name').text("/ " + data.artist.name + "作");
                    $('.gallery.pc #_info').text(data.info);
                }
                get_artist(num);
            })
            .catch(() => {
                alert('오류가 발생하였습니다.');
                location.replace('https://www.yeshazi.com')
            });
    }

    function slide_change(direction) {
        /*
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

        get_work(active_slide);
        */
    }

    $('.gallery.pc .slide_move .all').click(function () {
        /*
        $('.gallery.pc .view_all').addClass('view');
        */
    });

    $('.gallery.pc .view_all .return').click(function () {
        /*
        $('.gallery.pc .view_all').removeClass('view');
        */
    });

    $('.gallery.pc .introduce .more').click(function () {
        var artist_list_length = $(".gallery.pc .artist_list .item").length;
        for ( var i=1; i <= artist_list_length; i++) {
            if ( $(".gallery.pc .artist_list .item._" + i).hasClass("active") ) {
                detail_view('artist', i);
            }
        }
    });
</script>