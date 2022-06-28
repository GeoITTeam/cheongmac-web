<?php
include_once('_head.php');

$IMG_URL = 'https://cheongmac.blob.core.windows.net/gallery';
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/gallery.css"/>

<div class="gallery pc">
    <div class="outer">
        <div class="cover artist">
            <span class="bg"></span>
            <img class="title" src="<?=$IMG_URL?>/title_artists_pc.png">
        </div>
        <div class="swiper pc_artist_slide">
            <div class="swiper-wrapper"></div>
        </div>
    </div>
</div>

<div class="gallery m">
    <div class="outer">
        <div class="content detail type">
            <h2>Artists</h2>
            <h1><span id="_name"></span> <span id="_nameEnglish"></span></h1>
        </div>
        <div class="content detail m_artist_intro">
            <div class="section artist_list"></div>
            <div class="section main_thumbanil">
                <div class="img_shadow"></div>
                <img class="thumbnail" id="_work_img">
                <p class="location"><img src="https://cheongmac.blob.core.windows.net/gallery/btn_location.png"><span id="_location"></span></p>
                <img class="fullscreen" src="https://cheongmac.blob.core.windows.net/gallery/btn_fullscreen.svg" onclick="mPinchZoomOpen('artist', mPinchZoomId)">
            </div>
        </div>
        <div class="content detail m_introduce">
            <div class="section artist_info">
                <img class="artist_img" id="_work_img">
                <p class="name"><span id="_name"></span>작가</p>
                <p class="info" id="_info"></p>
            </div>
            <p class="section work_desc" id="_description"></p>
            <div class="section other_work">
                <p class="title">Selected Works</p>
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
     * 01) ON READY
     * **************************************** */
    $(document).ready(function () {
        // init + get data ( desktop )
        if ( deviceType === 'pc' ) {
            $('#header').addClass('transparent');
            getWithMain();
        }

        // get data ( mobile )
        if ( deviceType === 'm' ) {
            getWithWorks();
        }
    });


    /* **************************************** *
     * 02) ON LOAD
     * **************************************** */
    $(window).load(function() {
        // desktop init
        if ( deviceType === 'pc' ) {
            setTimeout(function (){
                // 1. artist count & data input (init)
                for (let i=0; i<dataWithMain.length; i++) {
                    $('.gallery.pc .pc_artist_slide .swiper-wrapper').append(
                        "<div class='swiper-slide'>" +
                        "<div class='content detail artist'>" +

                        "<div class='section introduce'>" +
                        "<div class='info'>" +
                        "<h3 class='orange'>ARTIST</h3>" +
                        "<h1 class='font_adobe'>"+dataWithMain[i].name+"<br/>"+dataWithMain[i].nameEnglish+"</h1>" +
                        "<h3 class='gray font_noto distance'>"+dataWithMain[i].info+"</h3>" +
                        "<h3 class='orange'>OTHER</h3>" +
                        "<div class='artist_list'></div>" +
                        "</div>" +
                        "<div class='more'>" +
                        "<div class='option_box more left'>" +
                        "<div class='slide_move'>" +
                        "<span class='btn_more_works' onclick='pcDetailView("+'"story"'+")'>" +
                        "<img src='<?=$IMG_URL?>/btn_more_story.svg'>" +
                        "</span>" +
                        "<span class='all'>" +
                        "<span class='between'> | </span>" +
                        "</span>" +
                        "<span class='btn_more_artists' onclick='pcDetailView("+'"works"'+")'>" +
                        "<img src='<?=$IMG_URL?>/btn_more_works_right.svg'>" +
                        "</span>" +
                        "</div>" +
                        "</div>" +
                        "</div>" +
                        "</div>" +
                        "<div class='section art gradient_divier'>" +
                        "<div class='preview'>" +
                        "<div class='author division_line'>" +
                        "<img src='"+dataWithMain[i].imageUrl+"'>" +
                        "</div>" +
                        "<div class='representative division_line'>" +
                        "<img src='"+dataWithMain[i].work.imageUrl+"'>" +
                        "</div>" +
                        "<p class='description'>"+dataWithMain[i].descriptionPreview+"</p>" +
                        "</div>" +
                        "</div>" +
                        "</div>" +
                        "</div>"
                    );
                }

                // 2. artists list append (init)
                for (var j=0; j<dataWithMain.length; j++) {
                    $('.gallery.pc .detail .introduce .artist_list').append(
                        "<div class='item _"+j+"' onclick='pcArtistClickSwiperChange("+dataWithMain[j].id+")'>"+dataWithMain[j].name+"</div>"
                    );
                }

                // 2-1. artists list height fix (init)
                var rowNum = Math.ceil(dataWithMain.length / 2);
                $('.gallery.pc .detail .introduce .artist_list').addClass('row_' + rowNum);

                // 3. swiper slide add (init)
                pcMakeArtistSwiper();
            }, 1000)
        }

        // mobile init
        if ( deviceType === 'm' ) {
            function mDataCreate() {
                // 1. top artists append
                for (var i=0; i<dataWithWorks.length; i++) {
                    $('.gallery.m .section.artist_list').append(
                        "<div class='item _"+i+"' onclick='mArtistArtistListClickDataChange("+i+")'>"+dataWithWorks[i].name+"</div>"
                    );
                }

                // 1-2. top artists select scroll event
                mArtistsListScrollXMove('artists', currentIndex);

                // 2. bottom other works append
                mArtistsOtherWorksDataChange();

                // 3. data input (init)
                mArtistDataChange();
            }

            try {
                mDataCreate();
            } catch {
                setTimeout(function (){
                    mDataCreate();
                },500)
            }
        }
    });


    /* **************************************** *
     * 03) SWIPER SLIDE
     * **************************************** */
    function pcMakeArtistSwiper() {
        let pc_artist_slide = new Swiper(".pc_artist_slide", {
            loop: true,
            allowTouchMove: true,
            touchRatio: 0,
            grabCursor: false,
            effect: 'fade',
            on: {
                init: function () {
                    // swiper slide에서는 0이 아니라 1부터 시작함.
                    setTimeout(function () {
                        var swiperRealNumber = parseInt(currentIndex) + 1;
                        pcArtistClickSwiperChange(swiperRealNumber);
                    }, 0);
                },
                activeIndexChange: function () {
                    $('.gallery.pc .detail .introduce .artist_list .item').removeClass('active');
                    $('.gallery.pc .detail .introduce .artist_list .item._' + this.realIndex).addClass('active');
                },
            }
        });
    }


    /* **************************************** *
     * 04) FUNCTIONS
     * **************************************** */
    function pcArtistClickSwiperChange(selectedArtistIndex) {
        const swiper = document.querySelector('.pc_artist_slide').swiper;
        swiper.slideTo(selectedArtistIndex);

        currentIndex = selectedArtistIndex - 1;
    }

    function mArtistDataChange() {
        try {
            $('.gallery.m #_name').text(dataWithWorks[currentIndex].name);
            $('.gallery.m #_nameEnglish').text(dataWithWorks[currentIndex].nameEnglish);
            $('.gallery.m #_location').text(dataWithWorks[currentIndex].works[directWorkIndex].location);
            $('.gallery.m #_artist_name').text("/ " + dataWithWorks[currentIndex].name + "作");
            $('.gallery.m #_work_name').text(dataWithWorks[currentIndex].works[directWorkIndex].name);
            $('.gallery.m #_info').text(dataWithWorks[currentIndex].info);
            $('.gallery.m #_work_img').attr('src', dataWithWorks[currentIndex].imageUrl);
            $('.gallery.m #_description').text(dataWithWorks[currentIndex].description);
            mPinchZoomId = dataWithWorks[currentIndex].id;
        } catch ( e ){
            alert('(작가 소개 페이지)\n작품 데이터를 불러오는 도중 오류가 발생하였습니다.\n메인 페이지로 돌아갑니다.');
            location.replace('https://www.yeshazi.com')
        }
    }

    function mArtistArtistListClickDataChange(changeCurrentIndex) {
        currentIndex = changeCurrentIndex;
        directWorkIndex = 0;

        mArtistDataChange();
        mArtistsListScrollXMove('artists', currentIndex);
        mArtistsOtherWorksDataChange();
    }

    function mArtistsOtherWorksDataChange() {
        $(".m_other_work_slide .swiper-wrapper .swiper-slide").remove();

        for (var i=0; i<dataWithWorks[currentIndex].works.length; i++) {
            $(".m_other_work_slide .swiper-wrapper").append(
                "<div class='swiper-slide'>" +
                "<div class='item _"+i+"' onclick='mWorksDetailView("+i+")'>" +
                "<img class='thumbnail' src='"+dataWithWorks[currentIndex].works[i].imageUrlMobile+"'/>" +
                "<p class='work_name'>"+dataWithWorks[currentIndex].works[i].name+"</p>" +
                "<p class='name'>"+dataWithWorks[currentIndex].name+" 作</p>" +
                "</div>" +
                "</div>"
            );
        }

        mMakeOtherWorksSwiper();

        $('html, body').animate({scrollTop: 0}, 200);
    }
</script>
