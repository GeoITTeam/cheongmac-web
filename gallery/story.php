<?php
include_once('_head.php');
include_once('modal_gvideo.php');

$IMG_URL = 'https://cheongmac.blob.core.windows.net/gallery';

$preparing = false;
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/gallery.css"/>

<?php if ( $preparing ) {
?>
<script>
    $('#header').addClass('transparent');
</script>

<div class="gallery pc">
    <div class="outer" style="height: 100%;">
        <div class="cover story">
            <span class="bg"></span>
            <img class="title" src="<?=$IMG_URL?>/title_preparing.png" style="width: 515px;">
        </div>
    </div>
</div>

<div class="gallery m story">
    <div class="outer" style="height: 100%;">
        <div class="cover story" style="width: 100%; height: 100%; background: url('https://cheongmac.blob.core.windows.net/gallery/bg_story.png') no-repeat center center/cover; ">
            <img class="title" src="<?=$IMG_URL?>/title_preparing.png" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 66%;">
        </div>
    </div>
</div>
<?php
} else { // 원본
?>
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
                        <h3 id="subtitle" class="subtitle"></h3>
                        <h1 id="story_title" class="title"></h1>
                        <h2 id="story_title_sub" class="sub"></h2>
                        <h3 id="description" class="description"></h3>
                    </div>
                    <div class="option_box more">
                        <div class="slide_move">
                        <span class="prev">
                            <img src="<?=$IMG_URL?>/btn_prev.svg">
                        </span>
                            <span class="all">
                            <span id="_artist_activeNum"></span>
                            <span class="between"> / </span>
                            <span id="_artist_length"></span>
                        </span>
                            <span class="next">
                            <img src="<?=$IMG_URL?>/btn_next.svg">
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

    <script type="text/javascript" src="/js/gallery_tmp.js"></script>
    <script>
        /* **************************************** *
         * 01) INIT
         * **************************************** */
        let dataStorys = [
            {
                type: "Interview",
                imageUrl: "https://cheongmac.blob.core.windows.net/gallery/story_0_" + device_type + ".png",
                videoUrl: "https://cheongmac.blob.core.windows.net/video/gallery_story_introduction.mp4",
                mainTitle: "박용범 원장",
                subTitle: ": 청맥 갤러리 기념사",
                description: "모든 분들의 얼굴에도 그림처럼 웃음 꽃이 피게 되길 간절히 소망합니다.",
                date: "2021.12.14"
            },
            {
                type: "Episode",
                imageUrl: "https://cheongmac.blob.core.windows.net/gallery/story_1_" + device_type + ".png",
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
            if ( device_type === 'pc' ) {
                pc_make_artist_list();
            }
            if ( device_type === 'm' ) {
                m_make_artist_list();
                m_story_change(artist_num);
            }
        });


        /* **************************************** *
         * 03) FUNCTIONS
         * **************************************** */
        function make_pc_artist_slide() {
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
                        pc_story_change(this.realIndex);
                    },
                    activeIndexChange: function () {
                        pc_story_change(this.realIndex);
                    },
                }
            });
        }

        function pc_make_artist_list() {
            // slide item create
            dataStorys.forEach(function(e, i){
                $('.gallery.pc .pc_work_priview_slide .swiper-wrapper').append(
                    "<div class='swiper-slide'>" +
                    "<div class='thumnail'>" +
                    "<img src='https://cheongmac.blob.core.windows.net/gallery/story_"+i+"_pc.png' onclick='gb_video_open("+i+")'/>" +
                    "</div>" +
                    "</div>"
                );
            });

            // dummy slide item
            $('.gallery.pc .pc_work_priview_slide .swiper-wrapper').append("<div class='swiper-slide'></div>");

            // make slide
            make_pc_artist_slide();
        }

        function pc_story_change(selectedIndex) {
            $('#subtitle').text(dataStorys[selectedIndex].type);
            $('#story_title').text(dataStorys[selectedIndex].mainTitle);
            $('#story_title_sub').text(dataStorys[selectedIndex].subTitle);
            $('#description').text(dataStorys[selectedIndex].description);
            $('#_artist_length').text(dataStorys.length);
            $('#_artist_activeNum').text(selectedIndex + 1);
        }

        function m_make_artist_list() {
            dataStorys.forEach(function(e, i){
                $('.gallery.m .artist_list').append(
                    "<div class='item _"+i+"' onclick='m_story_change("+i+")'>"+e.mainTitle+"</div>"
                );
            });
        }

        function m_story_change(selectedIndex) {
            $('#_type').text(dataStorys[selectedIndex].type);
            $('#_work_img').attr('src', dataStorys[selectedIndex].imageUrl);
            $('#_work_img').attr('onclick', "gb_video_open(" + selectedIndex + ")");
            $('#_name').text(dataStorys[selectedIndex].mainTitle + " " + dataStorys[selectedIndex].subTitle);
            $('#_date').text(dataStorys[selectedIndex].date);
            $('#_description').text(dataStorys[selectedIndex].description);

            $('.gallery.m .artist_list .item').removeClass('active');
            setTimeout(function () {
                $('.gallery.m .artist_list .item._' + selectedIndex).addClass('active');
            }, 100);

            $('html, body').animate({scrollTop: 0}, 200);
        }
    </script>
<?php
}
?>
