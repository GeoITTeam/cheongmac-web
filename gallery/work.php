<?php
include_once('_head.php');

$IMG_URL = 'https://cheongmac.blob.core.windows.net/gallery';
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/gallery.css"/>

<div class="gallery pc">
    <div class="outer">
        <div class="cover works">
            <span class="bg"></span>
            <img class="title" src="<?=$IMG_URL?>/title_works_pc.png">
            <div class="scroll_down">
                <p>Scroll</p>
                <span class="scroll_move"></span>
            </div>
        </div>
        <div class="content detail work">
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
                <div class="more">
                    <div class="more_btn"><span class="arrow"></span></div>
                    <p>작가 보러가기</p>
                </div>
            </div>
            <div class="section gallery">
                <div class="preview">
                    <img id="_work_img">
                    <div class="description" id="_description"></div>
                </div>
                <div class="option_box">
                    <div class="slide_count pc_artists"><span id="_artist_activeNum"></span><span class="between">of</span><span id="_artist_length"></span></div>
                    <div class="slide_move"><span onclick="slide_change('prev')"><img src="<?=$IMG_URL?>/btn_prev.svg"></span><span class="all"><img src="<?=$IMG_URL?>/btn_all.svg"></span><span onclick="slide_change('next')"><img src="<?=$IMG_URL?>/btn_next.svg"></span></div>
                </div>
            </div>
            <div class="view_all type_2">
                <div class="section works">
                    <div class="layout btn">
                        <div class="return">
                            <div class="return_btn"><span class="arrow"></span></div>
                            <p>이전 페이지로</p>
                        </div>
                    </div>
                    <div class="layout area"></div>
                    <div class="group">
                        <div class="title">Works</div>
                        <div class="inner"></div>
                    </div>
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
                <p class="location"><img src="https://cheongmac.blob.core.windows.net/gallery/btn_location.png"><span id="_location"></span></p>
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
                <p class="title">Selected Works</p>
                <div class="swiper m_other_work_slide">
                    <div class="swiper-wrapper"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="_artistId">

<script type="text/javascript" src="/js/gallery.js"></script>
<script>
    let dataWorks = [];
    let currentArtistIndex = 0;
    let currentWorkIndex = 0;

    let withWorks = [];

    /* **************************************** *
     * 01) ON READY
     * **************************************** */
    $(document).ready(function () {
        var type = getParameterByName('num');
        var artist_num = (type) ? type : 1;
        $('#_artistId').val(artist_num);

        var direct = getParameterByName('direct');
        var direct_num = (direct) ? direct : 0;

        get_artist_all();
        get_withWorks();
        setTimeout(function () {
            get_works(artist_num, direct_num);
        }, 200);
    });

    /* **************************************** *
     * 02) MOUSE WHEEL EVENT (PC)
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
     * 03) SWIPER SLIDE
     * **************************************** */
    function make_m_other_work_slide() {
        var m_other_work_slide = new Swiper(".m_other_work_slide", {
            slidesPerView: "auto",
            spaceBetween: 20,
        });
    }

    /* **************************************** *
     * 04) FUNCTIONS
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
                            "<div class='item _"+e.id+"' onclick='get_works("+e.id+")'>"+e.name+"作</div>"
                        );
                    });
                } else {
                    // PC
                    $('#header').addClass('transparent');

                    data.forEach(function(e){
                        $('.gallery.pc .detail .introduce .artist_list').append(
                            "<div class='item _"+e.id+"' onclick='get_works("+e.id+")'>"+e.name+"</div>"
                        );
                    });
                }

            })
            .catch(() => {
                alert('오류가 발생하였습니다.');
                location.replace('https://www.yeshazi.com')
            });
    }

    function get_works(artistId, worksId) {
        dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/Works/artistId/' + artistId;
        var worksId = (worksId) ? worksId : 0;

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
                    $('.gallery.m .artist_list .item._' + artistId).addClass('active');

                    dataWorks = data;
                    const findedIndex = data.findIndex((d) => d.id === worksId);
                    if (findedIndex !== -1) {
                        currentWorkIndex = findedIndex;
                    } else {
                        currentWorkIndex = 0;
                    }
                    m_adjustHtml(currentWorkIndex);

                    $(".m_other_work_slide .swiper-wrapper .swiper-slide").remove();

                    data.forEach(function(e, i){
                        $(".m_other_work_slide .swiper-wrapper").append(
                            "<div class='swiper-slide'>" +
                            "<div class='item' onclick=\"other_work_direct("+e.artist.id+", "+i+")\">" +
                            "<img class='thumbnail' src='"+e.imageUrl+"'>" +
                            "<p class='work_name'>"+e.name+"</p>" +
                            "<p class='name'>"+e.artist.name+" 作</p>" +
                            "</div>" +
                            "</div>");
                    });

                    make_m_other_work_slide();

                } else {
                    // PC
                    // $('#_artistId').val(artistId);
                    $('.gallery.pc .artist_list .item').removeClass('active');
                    $('.gallery.pc .artist_list .item._' + artistId).addClass('active');

                    dataWorks = data;
                    const findedIndex = data.findIndex((d) => d.id === worksId);
                    if (findedIndex !== -1) {
                        currentWorkIndex = findedIndex;
                    } else {
                        currentWorkIndex = 0;
                    }
                    pc_adjustHtml(currentWorkIndex);
                }
            })
            .catch(() => {
                alert('오류가 발생하였습니다.');
                location.replace('https://www.yeshazi.com')
            });
    }

    function get_withWorks() {
        dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/Artists/preview/withWorks';
        axios
            .get(dataURL, {
                headers: {
                    accept: 'application/json',
                }
            })
            .then((res) => {
                let data = res.data;
                withWorks = data;
            })
            .catch(() => {
                alert('오류가 발생하였습니다.');
                location.replace('https://www.yeshazi.com')
            });
    }

    function pc_adjustHtml(selectedIndex) {
        $('.gallery.pc #_name').text(dataWorks[selectedIndex].name);
        $('.gallery.pc #_artist_name').text("/ " + dataWorks[selectedIndex].artist.name + "作");
        $('.gallery.pc #_info').text(dataWorks[selectedIndex].info);
        $('.gallery.pc #_work_img').attr('src',dataWorks[selectedIndex].imageUrl);
        $('.gallery.pc #_description').text(dataWorks[selectedIndex].description);
        $('.gallery.pc #_artist_activeNum').text(dataWorks[selectedIndex].artist.id);
        $('.gallery.pc #_artist_length').text(dataWorks.length);

        $('.gallery.pc .view_all').removeClass('view');
        $('.gallery.pc .section.works .group .inner .item').remove();

        currentWorkIndex = selectedIndex;
        $('.gallery.pc #_artist_activeNum').text(selectedIndex + 1);

        setTimeout(function () {
            $('.gallery.pc #_description').css('width', $('.gallery.pc #_work_img').width());
            $('.gallery.pc #_description').css('height', $('.gallery.pc #_work_img').height());
        }, 300);
    }

    function m_adjustHtml(selectedIndex) {
        $('.gallery.m #_name').text(dataWorks[selectedIndex].artist.name);
        $('.gallery.m #_nameEnglish').text(dataWorks[selectedIndex].artist.nameEnglish);
        $('.gallery.m #_location').text(dataWorks[selectedIndex].location);
        $('.gallery.m #_artist_name').text("/ " + dataWorks[selectedIndex].artist.name + "作");
        $('.gallery.m #_work_name').text(dataWorks[selectedIndex].name);
        $('.gallery.m #_info').text(dataWorks[selectedIndex].info);
        $('.gallery.m #_work_img').attr('src', dataWorks[selectedIndex].imageUrl);
        $('.gallery.m #_description').text(dataWorks[selectedIndex].description);
    }

    function slide_change(direction) {
        var active_slide = parseInt($('.gallery.pc #_artist_activeNum').text());
        var slide_length = parseInt($('.gallery.pc #_artist_length').text());
        // var _artistId = $('#_artistId').val();

        if ( direction === 'prev') {
            if ( active_slide - 1 >= 1 ) {
                pc_adjustHtml(currentWorkIndex - 1);
            }
        }

        if ( direction === 'next') {
            if ( active_slide + 1 <= slide_length ) {
                pc_adjustHtml(currentWorkIndex + 1);
            }
        }
    }

    $('.gallery.pc .slide_move .all').click(function () {
        $('.gallery.pc .view_all').addClass('view');
        view_works_all();
    });

    $('.gallery.pc .view_all .return').click(function () {
        $('.gallery.pc .view_all').removeClass('view');
        $('.gallery.pc .section.works .group .inner .item').remove();
        $('.gallery.pc .section.works .group').removeClass('col_1');
        $('.gallery.pc .section.works .group').removeClass('col_2');
        $('.gallery.pc .section.works .group').removeClass('col_3');
        $('.gallery.pc .section.works .group').removeClass('col_4');

    });

    $('.gallery.pc .introduce .more').click(function () {
        var artist_list_length = $(".gallery.pc .artist_list .item").length;
        for ( var i=1; i <= artist_list_length; i++) {
            if ( $(".gallery.pc .artist_list .item._" + i).hasClass("active") ) {
                detail_view('artist', i);
            }
        }
    });
    
    function other_work_direct(artistId, worksId) {
        $('.gallery.m #_location').text(withWorks[artistId - 1].works[worksId].location);
        $('.gallery.m #_work_name').text(withWorks[artistId - 1].works[worksId].name);
        $('.gallery.m #_info').text(withWorks[artistId - 1].works[worksId].info);
        $('.gallery.m #_work_img').attr('src', withWorks[artistId - 1].works[worksId].imageUrl);
        $('.gallery.m #_description').text(withWorks[artistId - 1].works[worksId].description);
        $('.gallery.m .m_artist_intro').focus();

        $('html, body').animate({scrollTop: 0}, 200);
    }

    function view_works_all() {
        var _col = '';
        switch (dataWorks.length) { case 1: _col = '_1'; break; case 2: _col = '_2'; break; case 3: _col = '_3'; break; default: _col = '_4'; break; }

        $('.gallery.pc .section.works .group').addClass('col' + _col);

        dataWorks.forEach(function(e, i){
            $('.gallery.pc .section.works .group .inner').append(
                "<div class='item' onclick='pc_adjustHtml("+i+")'>" +
                "<img class='thumbnail' src='"+e.imageUrl+"'>" +
                "<div class='description' id='_description'>" +
                "<span class='name'>"+e.name+"</span>" +
                "<span class='artist_name'>"+e.artist.name+"作</span>" +
                "</div>" +
                "</div>");
        });

        setTimeout(function () {
            $('.gallery.pc .group .description').css({
                "width" : $('.gallery.pc .group .thumbnail').width(),
                "height" : $('.gallery.pc .group .thumbnail').height(),
                "top" : $('.gallery.pc .group .thumbnail').offset().top
            });

        }, 300);
    }
</script>