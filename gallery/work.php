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
        <div class="cover works">
            <span class="bg"></span>
            <img class="title" src="<?=$IMG_URL?>/title_preparing.png" style="width: 515px;">
        </div>
    </div>
</div>

<div class="gallery m works">
    <div class="outer" style="height: 100%;">
        <div class="cover story" style="width: 100%; height: 100%; background: url('https://cheongmac.blob.core.windows.net/gallery/bg_works.png') no-repeat center center/cover; ">
            <img class="title" src="<?=$IMG_URL?>/title_preparing.png" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 66%;">
        </div>
    </div>
</div>
<?php
} else { // 원본
?>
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
                        <div class="description">
                            <p class="description_title">작품해설</p>
                            <span id="_description"></span>
                            <span class="blur_preview_date">2021.12.30
                            최초 공개</span>
                        </div>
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
                <h1 onclick="detail_view('artist', active_artist_num)"><span id="_name"></span> <span id="_nameEnglish"></span></h1>
            </div>
            <div class="content detail m_artist_intro">
                <div class="section artist_list"></div>
                <div class="section main_thumbanil">
                    <div class="blur_preview">
                        <p class="blur_preview_date">2021.12.30
                            최초 공개
                        </p>
                    </div>
                    <img class="thumbnail" id="_work_img">
                    <p class="location"><img src="https://cheongmac.blob.core.windows.net/gallery/btn_location.png"><span id="_location"></span></p>
                    <img class="fullscreen" src="https://cheongmac.blob.core.windows.net/gallery/btn_fullscreen.svg" onclick="pinchZoom_open('work', active_num)">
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
            get_artist_all();
            get_withWorks();
            setTimeout(function () {
                get_works(artist_num, direct_num);
            }, 200);
        });

        /* **************************************** *
         * 02) ON LOAD
         * **************************************** */
        $(window).load(function() {
            if ( device_type === 'm' ) {
                scrollX_move(artist_num-1);
            }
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
            dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/artists/preview';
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
                                "<div class='item _"+e.id+"' onclick='get_works("+e.id+", 0); scrollX_move("+(e.id-1)+")'>"+e.name+"作</div>"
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

                        var rowNum = Math.ceil(data.length / 2);
                        $('.gallery.pc .detail .introduce .artist_list').addClass('row_' + rowNum);
                    }
                })
                .catch(() => {
                    alert('오류가 발생하였습니다.');
                    location.replace('https://www.yeshazi.com')
                });
        }

        function get_works(artistId, worksId) {
            dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/works/artistId/' + artistId;

            axios
                .get(dataURL, {
                    headers: {
                        accept: 'application/json',
                    }
                })
                .then((res) => {
                    let data = res.data;
                    dataWorks = data;

                    var deviceWidth = $(window).width();
                    if (deviceWidth <= '1140') {
                        // 모바일
                        $('.gallery.m .artist_list .item').removeClass('active');
                        setTimeout(function () {
                            $('.gallery.m .artist_list .item._' + artistId).addClass('active');
                        }, 200);

                        m_adjustHtml(worksId);

                        $(".m_other_work_slide .swiper-wrapper .swiper-slide").remove();

                        data.forEach(function(e, i){
                            var tmp = '';
                            e.isComingSoon === false ? tmp = 'work' : tmp = 'blur_preview';

                            $(".m_other_work_slide .swiper-wrapper").append(
                                "<div class='swiper-slide'>" +
                                "<div class='item "+tmp+"' onclick='other_work_direct("+e.artist.id+", "+i+")'>" +
                                "<p class='blur_preview_date'>2021.12.30<br>최초 공개</p></div>" +
                                "<img class='thumbnail' src='"+e.imageUrl+"'>" +
                                "<p class='work_name'>"+e.name+"</p>" +
                                "<p class='name'>"+e.artist.name+" 作</p>" +
                                "</div>" +
                                "</div>");
                        });

                        make_m_other_work_slide();

                    } else {
                        // PC
                        $('.gallery.pc .artist_list .item').removeClass('active');
                        $('.gallery.pc .artist_list .item._' + artistId).addClass('active');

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
            dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/artists/preview/withWorks';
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

            if ( dataWorks[selectedIndex].isComingSoon === true ) {
                $('.gallery.pc #_work_img').addClass('blur_preview');
                $('.gallery.pc .description').addClass('blur_preview');
                $('.gallery.pc .description').addClass('view');
                $('.gallery.pc .description_title').addClass('hide');
                $('.gallery.pc #_description').addClass('blur_preview');
            } else {
                $('.gallery.pc #_work_img').removeClass('blur_preview');
                $('.gallery.pc .description').removeClass('blur_preview');
                $('.gallery.pc .description').removeClass('view');
                $('.gallery.pc .description_title').removeClass('hide');
                $('.gallery.pc #_description').removeClass('blur_preview');
            }

            $('.gallery.pc .view_all').removeClass('view');
            $('.gallery.pc .section.works .group .inner .item').remove();

            currentWorkIndex = selectedIndex;
            $('.gallery.pc #_artist_activeNum').text(selectedIndex + 1);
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

            if ( dataWorks[selectedIndex].isComingSoon === true ) {
                $('.gallery.m .blur_preview').addClass('view');
            } else {
                $('.gallery.m .blur_preview').removeClass('view');
            }

            active_num = dataWorks[selectedIndex].id;
        }

        function slide_change(direction) {
            var active_slide = parseInt($('.gallery.pc #_artist_activeNum').text());
            var slide_length = parseInt($('.gallery.pc #_artist_length').text());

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

            active_page = 'work';
            active_num = withWorks[artistId - 1].works[worksId].id;

            $('html, body').animate({scrollTop: 0}, 200);
        }

        function view_works_all() {
            var _col = '';
            switch (dataWorks.length) { case 1: _col = '_1'; break; case 2: _col = '_2'; break; case 3: _col = '_3'; break; default: _col = '_4'; break; }

            $('.gallery.pc .section.works .group').addClass('col' + _col);

            dataWorks.forEach(function(e, i){
                var tmp = '';
                e.isComingSoon === false ? tmp = 'work' : tmp = 'blur_preview';

                if ( dataWorks.length > 4 ) {
                    $('.gallery.pc .group .title').addClass('full');
                } else {
                    $('.gallery.pc .group .title').removeClass('full');
                }

                if ( i < 8 ) {
                    $('.gallery.pc .section.works .group .inner').append(
                        "<div class='item "+tmp+"' onclick='pc_adjustHtml("+i+")'>" +
                        "<img class='thumbnail' src='"+e.imageUrl+"'>" +
                        "<div class='description' id='_description'>" +
                        "<span class='name'>"+e.name+"</span>" +
                        "<span class='artist_name'>"+e.artist.name+"作</span>" +
                        "</div>" +
                        "<p class='blur_preview_date'>2021.12.30<br>최초 공개</p>" +
                        "</div>");
                }
            });

            setTimeout(function () {
                $('.gallery.pc .group .description').css({
                    "width" : $('.gallery.pc .group .thumbnail').width(),
                    "height" : $('.gallery.pc .group .thumbnail').height(),
                    // "top" : $('.gallery.pc .group .thumbnail').offset().top
                });

            }, 300);
        }

        function scrollX_move(e) {
            $('.gallery.m .artist_list').animate( { scrollLeft: e*88 }, 300);
        }

        $('.section.gallery .preview').hover(function() {
            $('.gallery.pc .description').css('width', $('.gallery.pc #_work_img').width());
            $('.gallery.pc .description').css('height', $('.gallery.pc #_work_img').height());
            $('.gallery.pc .description').addClass('view');
        }, function(){
            if( $('.gallery.pc .description.blur_preview').length === 0 ) {
                $('.gallery.pc .description').removeClass('view');
            }
        });
    </script>
<?php
}
?>
