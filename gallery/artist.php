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
        <div class="cover artist">
            <span class="bg"></span>
            <img class="title" src="<?=$IMG_URL?>/title_preparing.png" style="width: 515px;">
        </div>
    </div>
</div>

<div class="gallery m artist">
    <div class="outer" style="height: 100%;">
        <div class="cover story" style="width: 100%; height: 100%; background: url('https://cheongmac.blob.core.windows.net/gallery/bg_artist.png') no-repeat center center/cover; ">
            <img class="title" src="<?=$IMG_URL?>/title_preparing.png" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 66%;">
        </div>
    </div>
</div>
<?php
} else { // 원본
?>
    <div class="gallery pc">
        <div class="outer">
            <div class="cover artist">
                <span class="bg"></span>
                <img class="title" src="<?=$IMG_URL?>/title_artists_pc.png">
                <div class="scroll_down">
                    <p>Scroll</p>
                    <span class="scroll_move"></span>
                </div>
            </div>
            <div class="swiper pc_artist_slide">
                <div class="swiper-wrapper"></div>
            </div>
            <div class="view_all">
                <div class="section info">
                    <div class="title">
                        <h1>Artists</h1>
                        <h2>청맥갤러리와
                            함께하는 작가들을 소개합니다.</h2>
                    </div>
                    <div class="return" onclick="artist_all_view_close()">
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
    <div class="gallery m">
        <div class="outer">
            <div class="content detail type">
                <h2>Artists</h2>
                <h1><span id="_name"></span> <span id="_nameEnglish"></span></h1>
            </div>
            <div class="content detail m_artist_intro">
                <div class="section artist_list"></div>
                <div class="section main_thumbanil">
                    <img class="thumbnail" id="_work_img">
                    <p class="location"><img src="https://cheongmac.blob.core.windows.net/gallery/btn_location.png"><span id="_location"></span></p>
                    <img class="fullscreen" src="https://cheongmac.blob.core.windows.net/gallery/btn_fullscreen.svg" onclick="pinchZoom_open('artist', active_artist_num)">
                </div>
            </div>
            <div class="content detail m_introduce">
                <div class="section artist_info">
                    <img class="artist_img" id="_work_img">
                    <p class="name"><span id="_name"></span>작가</p>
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
        /* **************************************** *
         * 01) ON READY
         * **************************************** */
        $(document).ready(function () {
            get_withWorks();
            get_artist(artist_num);
        });

        /* **************************************** *
         * 02) ON LOAD
         * **************************************** */
        $(window).load(function() {
            if ( device_type === 'pc' ) {
                let pc_artist_slide = document.querySelector('.pc_artist_slide').swiper;
                pc_artist_slide.slideTo(artist_num, 500, false);
            } else if ( device_type === 'm' ) {
                scrollX_move(artist_num-1);
            }
        });

        /* **************************************** *
         * 03) SWIPER SLIDE
         * **************************************** */
        function make_pc_artist_slide() {
            let pc_artist_slide = new Swiper(".pc_artist_slide", {
                loop: true,
                touchRatio: 0,
                allowTouchMove: true,
                grabCursor: false,
                effect: 'fade',
                navigation: {
                    nextEl: ".next",
                    prevEl: ".prev",
                },
                on: {
                    slideChange: function () {
                        const pc_artist_slide = document.querySelector('.pc_artist_slide').swiper;
                        $('.gallery.pc #_artist_activeNum').text(pc_artist_slide.realIndex + 1);
                    },
                }
            });
        }

        function make_m_other_work_slide() {
            var m_other_work_slide = new Swiper(".m_other_work_slide", {
                slidesPerView: "auto",
                spaceBetween: 20,
            });
        }

        /* **************************************** *
         * 04) FUNCTIONS
         * **************************************** */
        function get_artist(num) {
            dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/works/artistId/' + num;
            axios
                .get(dataURL, {
                    headers: {
                        accept: 'application/json',
                    }
                })
                .then((res) => {
                    let data = res.data;

                    if ( device_type  === 'm' ) {
                        // 모바일
                        $('.gallery.m .artist_list .item').removeClass('active');
                        setTimeout(function () {
                            $('.gallery.m .artist_list .item._' + num).addClass('active');
                        }, 200);

                        $('.gallery.m #_name').text(data[0].artist.name);
                        $('.gallery.m #_nameEnglish').text(data[0].artist.nameEnglish);
                        $('.gallery.m #_work_img').attr('src', data[0].artist.imageUrl);
                        $('.gallery.m #_location').text(data[0].location);
                        $('.gallery.m #_info').text(data[0].artist.info);
                        $('.gallery.m #_description').text(data[0].artist.description);

                        active_artist_num = data[0].artist.id;

                        $(".m_other_work_slide .swiper-wrapper .swiper-slide").remove();
                        data.forEach(function(e, i){
                            $(".m_other_work_slide .swiper-wrapper").append(
                                "<div class='swiper-slide'>" +
                                "<div class='item' onclick=\"detail_view('work', "+e.artist.id+", "+ i +")\">" +
                                "<img class='thumbnail' src='"+e.imageUrl+"'>" +
                                "<p class='work_name'>"+e.name+"</p>" +
                                "<p class='name'>"+e.artist.name+" 作</p>" +
                                "</div>" +
                                "</div>");
                        });
                        make_m_other_work_slide();
                    }
                })
                .catch(() => {
                    alert('오류가 발생하였습니다.');
                    location.replace('https://www.yeshazi.com')
                });
        }

        function get_withWorks() {
            dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/artists/preview/withMain';
            axios
                .get(dataURL, {
                    headers: {
                        accept: 'application/json',
                    }
                })
                .then((res) => {
                    let data = res.data;

                    if ( device_type === 'm' ) {
                        // 모바일
                        data.forEach(function(e){
                            $('.gallery.m .section.artist_list').append(
                                "<div class='item _"+e.id+"' onclick='get_artist("+e.id+"); scrollX_move("+(e.id-1)+")'>"+e.name+"</div>"
                            );
                        });
                    } else {
                        // PC
                        $('#header').addClass('transparent');

                        data.forEach(function(e){
                            $('.gallery.pc .pc_artist_slide .swiper-wrapper').append(
                                "<div class='swiper-slide'>" +
                                "<div class='content detail artist'>" +

                                "<div class='section introduce'>" +
                                "<div class='info'>" +
                                "<h3 class='orange'>ARTIST</h3>" +
                                "<h1 class='font_adobe'>" + e.name + "<br/>" + e.nameEnglish + "</h1>" +
                                "<h3 class='gray font_noto distance'>" + e.info + "</h3>" +
                                "<h3 class='orange'>ABOUT</h3>" +
                                "<h2 class='orange'>" + e.about + "</h2>" +
                                "</div>" +
                                "<div class='more' onclick='works_view("+ e.id +")'>" +
                                "<div class='more_btn'><span class='arrow'></span></div>" +
                                "<p>작품 보러가기</p>" +
                                "</div>" +
                                "</div>" +

                                "<div class='section art gradient_divier'>" +
                                "<div class='preview'>" +
                                "<div class='representative division_line'>" +
                                "<img src='" + e.work.imageUrl + "'>" +
                                "</div>" +
                                "<div class='author division_line'>" +
                                "<img src='" + e.imageUrl + "'>" +
                                "<p>" + e.descriptionPreview + "</p>" +
                                "</div>" +
                                "</div>" +
                                "<div class='option_box'>" +
                                "<div class='slide_count pc_artists'><span id='_artist_activeNum'></span><span class='between'>of</span><span id='_artist_length'></span></div>" +
                                "<div class='slide_move'><span class='prev'><img src='<?=$IMG_URL?>/btn_prev.svg'></span><span class='all' onclick='artist_all_view()'><img src='<?=$IMG_URL?>/btn_all.svg'></span><span class='next'><img src='<?=$IMG_URL?>/btn_next.svg'></span></div>" +
                                "</div>" +
                                "</div>" +

                                "</div>" +
                                "</div>"
                            );
                        });

                        data.forEach(function(e){
                            $('.gallery.pc .view_all .section.list .item_list').append(
                                "<div class='item' onclick='artist_direct_select("+e.id+")'>"+e.name+" "+e.nameEnglish+"</div>"
                            );
                        });

                        var rowNum = Math.ceil(data.length / 2);
                        $('.gallery.pc .view_all .section.list .item_list').addClass('row_' + rowNum);


                        $('.gallery.pc #_artist_length').text(data.length);

                        make_pc_artist_slide();
                    }
                })
                .catch(() => {
                    alert('오류가 발생하였습니다.');
                    location.replace('https://www.yeshazi.com')
                });
        }

        function artist_direct_select(e) {
            $('.gallery.pc .view_all').removeClass('view');

            const pc_artist_slide = document.querySelector('.pc_artist_slide').swiper;
            pc_artist_slide.slideTo(e, 500, false);
        }

        function artist_all_view() {
            $('.gallery.pc .view_all').addClass('view');
        }

        function artist_all_view_close() {
            $('.gallery.pc .view_all').removeClass('view');
        }

        function works_view(num) {
            detail_view('work', num);
        }

        function scrollX_move(e) {
            $('.gallery.m .artist_list').animate( { scrollLeft: e*75 }, 300);
        }
    </script>
<?php
}
?>
