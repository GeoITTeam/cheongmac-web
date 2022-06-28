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
        </div>
        <div class="content detail">
            <div class="view_all">
                <div class="section info">
                    <div class="title">
                        <h1>Artists</h1>
                        <h2>작가들의 작품을
                            모아 보실 수 있습니다.</h2>
                    </div>
                    <div class="return" onclick="pcAllArtistViewOff()">
                        <div class="return_btn"><span class="arrow"></span></div>
                        <p>이전페이지로</p>
                    </div>
                </div>
                <div class="section list">
                    <div class="item_list"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="gallery m">
    <div class="outer">
        <div class="content detail type">
            <h2>Works</h2>
            <h1 onclick="pcDetailView('artists')"><span id="_name"></span> <span id="_nameEnglish"></span></h1>
        </div>
        <div class="content detail m_artist_intro">
            <div class="section artist_list"></div>
            <div class="section main_thumbanil">
                <div class="img_shadow"></div>
                <img class="thumbnail" id="_work_img">
                <p class="location"><img src="https://cheongmac.blob.core.windows.net/gallery/btn_location.png"><span id="_location"></span></p>
                <img class="fullscreen" src="https://cheongmac.blob.core.windows.net/gallery/btn_fullscreen.svg" onclick="mPinchZoomOpen('work', mPinchZoomId)">
            </div>
        </div>
        <div class="content detail m_introduce">
            <div class="section artist_info align_start">
                <p class="name"><span id="_work_name"></span> / <span id="_name" class="smaller"></span>作</p>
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
        // init ( desktop )
        if ( deviceType === 'pc' ) {
            $('#header').addClass('transparent');
        }

        // get data ( desktop + mobile )
        getWithWorks();
    });

    /* **************************************** *
     * 02) ON LOAD
     * **************************************** */
    $(window).load(function() {
        // desktop init
        if ( deviceType === 'pc' ) {
            setTimeout(function () {
                // 1. artist count
                for (var i=0; i<dataWithWorks.length; i++) {
                    $(".gallery.pc .content.detail").append(
                        "<div class='swiper contentWrapper _"+i+"'>" +
                        "<div class='swiper-wrapper'>" +
                        "</div>" +
                        "</div>"
                    );

                    // 1-1. artist works data append
                    for (var j=0; j<dataWithWorks[i].works.length; j++) {
                        $(".gallery.pc .content.detail .contentWrapper._"+[i]+" .swiper-wrapper").append(
                            "<div class='swiper-slide'>" +
                            "<div class='section introduce'>" +
                            "<div class='info'>" +
                            "<h3 class='orange'>WORKS</h3>" +
                            "<h1 class='smaller'><span>"+dataWithWorks[i].works[j].name+"</span>" +
                            "<br/>" +
                            "<span class='smaller'> / "+dataWithWorks[i].name+"作</span>" +
                            "</h1>" +
                            "<h3 class='gray smaller font_noto distance'>"+dataWithWorks[i].works[j].info+"</h3>" +
                            "<h3 class='orange'>OTHER</h3>" +
                            "<div class='other_works'></div>" +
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
                            "<span class='btn_more_artists' onclick='pcDetailView("+'"artists"'+")'>" +
                            "<img src='<?=$IMG_URL?>/btn_more_artists.svg'>" +
                            "</span>" +
                            "</div>" +
                            "</div>" +
                            "</div>" +
                            "</div>" +
                            "<div class='section gallery'>" +
                            "<div class='preview'>" +
                            "<img src="+dataWithWorks[i].works[j].imageUrl+">" +
                            "<div class='description'>" +
                            "<p class='description_title'>작품해설</p>" +
                            "<span>"+dataWithWorks[i].works[j].description+"</span>" +
                            "</div>" +
                            "</div>" +
                            "<div class='option_box'>" +
                            "<div class='slide_move'><span class='all' onclick='pcAllArtistViewOn()'><img src='<?=$IMG_URL?>/btn_all.svg'></span></div>" +
                            "</div>" +
                            "<div class='arrow_box'><span class='prev'></span><span class='next'><span></div>" +
                            "</div>" +
                            "</div>"
                        );
                    }

                    // 1-2. all artist append & height setting
                    $('.gallery.pc .view_all .section.list .item_list').append(
                        "<div class='item' onclick='pcChangeWorksSwiper("+i+")'>"+dataWithWorks[i].name+" "+dataWithWorks[i].nameEnglish+"</div>"
                    );
                    var rowNum = Math.ceil(dataWithWorks.length / 2);
                    $('.gallery.pc .view_all .section.list .item_list').addClass('row_' + rowNum);


                    // 1-3. artist other works append
                    for (var w=0; w<dataWithWorks[i].works.length; w++) {
                        $(".gallery.pc .content.detail .contentWrapper._"+[i]+" .swiper-wrapper .other_works").append(
                            (w === 0 ? "<div class='item _"+w+" active' onclick='pcChangeOtherWorks("+w+")'>" : "<div class='item _"+w+"' onclick='pcChangeOtherWorks("+w+")'>") +
                            "<img src="+dataWithWorks[i].works[w].imageUrl+">" +
                            "</div>"
                        );
                    }
                }

                // 1-4. other works active event (init)
                $(".gallery.pc .contentWrapper._" + currentIndex + "").addClass('active');

                // 1-5. other works square size (init)
                pcOtherWorksSquareSize();

                // 2. swiper slide add (init)
                pcMakeWorksSwiper();

                // 3. description hover event (init)
                pcMouseEventOn();
            }, 1000);
        }

        // mobile init
        if ( deviceType === 'm' ) {
            function mDataCreate() {
                // 1. top artists append
                for (var i=0; i<dataWithWorks.length; i++) {
                    $('.gallery.m .section.artist_list').append(
                        "<div class='item _"+i+"' onclick='mWorksAristListClickDataChange("+i+")'>"+dataWithWorks[i].name+"作</div>"
                    );
                }

                // 1-2. top artists select scroll event
                mArtistsListScrollXMove('works', currentIndex);

                // 2. bottom other works append
                mWorksOtherWorksDataChange();

                // 3. data input (init)
                mWorksDataChange();
            }

            try {
                mDataCreate();
            } catch {
                setTimeout(function () {
                    mDataCreate();
                },700)
            }
        }
    });


    /* **************************************** *
     * 03) RESIZE EVENT
     * **************************************** */
    $(window).on('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            pcOtherWorksSquareSize();
        }, resizeDelay);
    });


    /* **************************************** *
     * 04) SWIPER SLIDE
     * **************************************** */
    function pcMakeWorksSwiper() {
        var worksSwiper = new Swiper(".contentWrapper._" + currentIndex, {
            effect: "fade",
            touchRatio: 0,
            navigation: {
                nextEl: ".gallery.pc .arrow_box .next",
                prevEl: ".gallery.pc .arrow_box .prev",
            },
            on: {
                init: function () {
                    $('.gallery.pc .arrow_box span').removeClass('hide');
                    $('.gallery.pc .arrow_box .prev').addClass('hide');
                },
                activeIndexChange: function () {
                    $('.gallery.pc .other_works .item').removeClass('active');
                    $('.gallery.pc .other_works .item._' + this.realIndex).addClass('active');

                    $('.gallery.pc .arrow_box span').removeClass('hide');
                },
                reachBeginning: function () {
                    setTimeout(function (){
                        $('.gallery.pc .arrow_box .prev').addClass('hide');
                    }, 0);
                },
                reachEnd: function () {
                    setTimeout(function (){
                        $('.gallery.pc .arrow_box .next').addClass('hide');
                    }, 0);
                },
            }
        });
    }


    /* **************************************** *
     * 05) FUNCTIONS
     * **************************************** */
    function pcChangeWorksSwiper(changeCurrentIndex) {
        const swiper = document.querySelector('.contentWrapper._'+currentIndex).swiper;
        swiper.slideTo(0);
        swiper.destroy();

        currentIndex = ( changeCurrentIndex !== undefined ) ? changeCurrentIndex : currentIndex;

        $('.gallery.pc .detail .contentWrapper').removeClass('active');
        $('.gallery.pc .detail .contentWrapper._' + currentIndex).addClass('active');

        pcMakeWorksSwiper();
        pcOtherWorksSquareSize();
        pcAllArtistViewOff();
    }

    function pcChangeOtherWorks(changeOtherWorkIndex) {
        const swiper = document.querySelector('.contentWrapper._'+currentIndex).swiper;
        swiper.slideTo(changeOtherWorkIndex);
    }

    function pcMouseEventOn() {
        $('.gallery.pc .preview').hover(function() {
            $('.gallery.pc .description').css('width', $('.gallery.pc .swiper-slide-active .preview img').width());
            $('.gallery.pc .description').css('height', $('.gallery.pc .swiper-slide-active .preview img').height());
            $('.gallery.pc .description').addClass('view');
        }, function(){
            $('.gallery.pc .description').removeClass('view');
        });

        $('.gallery.pc .view_all .return').click(function () {

        });
    }

    function pcOtherWorksSquareSize() {
        $('.gallery.pc .detail .swiper-slide .introduce .other_works .item img').each(function() {
            $(this).height($(this).width());
        });
    }

    function pcAllArtistViewOn() {
        $('.gallery.pc .view_all').addClass('view');
    }

    function pcAllArtistViewOff() {
        $('.gallery.pc .view_all').removeClass('view');
        $('.gallery.pc .section.works .group .inner .item').remove();
        $('.gallery.pc .section.works .group').removeClass('col_1');
        $('.gallery.pc .section.works .group').removeClass('col_2');
        $('.gallery.pc .section.works .group').removeClass('col_3');
        $('.gallery.pc .section.works .group').removeClass('col_4');
    }

    function mWorksDataChange() {
        try {
            $('.gallery.m #_name').text(dataWithWorks[currentIndex].name);
            $('.gallery.m #_nameEnglish').text(dataWithWorks[currentIndex].nameEnglish);
            $('.gallery.m #_location').text(dataWithWorks[currentIndex].works[directWorkIndex].location);
            $('.gallery.m #_artist_name').text("/ " + dataWithWorks[currentIndex].name + "作");
            $('.gallery.m #_work_name').text(dataWithWorks[currentIndex].works[directWorkIndex].name);
            $('.gallery.m #_info').text(dataWithWorks[currentIndex].works[directWorkIndex].info);
            $('.gallery.m #_work_img').attr('src', dataWithWorks[currentIndex].works[directWorkIndex].imageUrl);
            $('.gallery.m #_description').text(dataWithWorks[currentIndex].works[directWorkIndex].description);
            mPinchZoomId = dataWithWorks[currentIndex].works[directWorkIndex].id;
        } catch ( e ){
            alert('(작품 소개 페이지)\n작품 데이터를 불러오는 도중 오류가 발생하였습니다.\n메인 페이지로 돌아갑니다.');
            location.replace('https://www.yeshazi.com')
        } finally {
            $('html, body').animate({scrollTop: 0}, 200);
        }
    }

    function mWorksAristListClickDataChange(changeCurrentIndex) {
        currentIndex = changeCurrentIndex;
        directWorkIndex = 0;

        mWorksDataChange();
        mArtistsListScrollXMove('works', currentIndex);
        mWorksOtherWorksDataChange();
    }

    function mWorksOtherWorksDataChange() {
        $(".m_other_work_slide .swiper-wrapper .swiper-slide").remove();

        for (var i=0; i<dataWithWorks[currentIndex].works.length; i++) {
            $(".m_other_work_slide .swiper-wrapper").append(
                "<div class='swiper-slide'>" +
                "<div class='item _"+i+"' onclick='mWorksOtherWorkClickDataChange("+i+")'>" +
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

    function mWorksOtherWorkClickDataChange(changeDirectWorkIndex) {
        directWorkIndex = changeDirectWorkIndex;
        mWorksDataChange();
    }
</script>
