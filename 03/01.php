<?php
include_once('../head.php');
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/sub.css"/>
<div class="info_wrap">
    <div class="info_container" style="z-index: 49; ">
        <div class="info_title">
            <p>무엇을 진료하나요?</p>
        </div>
        <ul>
            <li info_div="info_bg_1">
                <a href="<?=URL_MENU_03?>/02.php">
<!--                    <p>Varicose vein</p>-->
                    <h2><?=$MENU_NAME_3_2?></h2>
                </a>
            </li>
            <li info_div="info_bg_2">
                <a href="<?=URL_MENU_03?>/03.php">
<!--                    <p>Arteriopathy</p>-->
                    <h2><?=$MENU_NAME_3_3?></h2>
                </a>
            </li>
            <li info_div="info_bg_3">
                <a href="<?=URL_MENU_03?>/04.php">
<!--                    <p>Pelvic congestion obesity</p>-->
                    <h2><?=$MENU_NAME_3_4?></h2>
                </a>
            </li>
            <li info_div="info_bg_4">
                <a href="<?=URL_MENU_03?>/05.php">
<!--                    <p>Metabolic disease</p>-->
                    <h2><?=$MENU_NAME_3_5?></h2>
                </a>
            </li>
<!--            <li info_div="info_bg_5">-->
<!--                <a href="--><?//=URL_MENU_03?><!--/06.php">-->
<!--                    <p>Metabolic disease</p>-->
<!--                    <h2>--><?//=$MENU_NAME_3_6?><!--</h2>-->
<!--                </a>-->
<!--            </li>-->
            <br/>
            <br/>
            <br/>
            <br/>
            <a class="info_play_btn">"우리 몸의 뿌리, 하지정맥류" 전체 영상 <img src="<?=ST_BTN_URL?>/btn_root03_video_play_in.png"></a>
        </ul>
    </div>
    <div class="info_video_bg">
        <video autoplay muted loop playsinline>
            <source src="https://smartgeo.blob.core.windows.net/cheongmac/210629_CHEONGMAC_3D_preview.mp4" type="video/mp4">
        </video>
    </div>
    <div class="info_image_bg">
        <div class="info_bg_1 info_bg_wrap" id="info_bg_1"></div>
        <div class="info_bg_2 info_bg_wrap" id="info_bg_2"></div>
        <div class="info_bg_3 info_bg_wrap" id="info_bg_3"></div>
        <div class="info_bg_4 info_bg_wrap" id="info_bg_4"></div>
    </div>
</div>
<div class="info_video_window">
    <span class="info_video_close_btn"><img src="<?=ST_BTN_URL?>/btn_root03_video_close.png"></span>
    <div class="info_pop_content"></div>
</div>
<div class="info_back_bg"></div>
<script>
    $(window).resize(function () {
        location.reload();
    });

    $(function () {
        $('#header').addClass('transparent');

        const menuItemWidth = $(".info_container ul li").map(function () {
            return $(this).width();
        }).get();
        let widthValue = Math.max.apply(Math, menuItemWidth) + 2;
        $(".info_container ul li").width(widthValue);

        resizeYoutube();
    });

    function resizeYoutube() {
        $("iframe").each(function () {
            if (/^https?:\/\/www.youtube.com\/embed\//g.test($(this).attr("src"))) {
                $(this).css("width", "100%");
                $(this).css("height", Math.ceil(parseInt($(this).css("width")) * 480 / 854) + "px");
            }
        });
    }

    $('.info_container li').mouseenter(function () {
        let tab_id = $(this).attr('info_div');

        $('.info_bg_wrap').removeClass('current');
        $("#" + tab_id).addClass('current');
        $("." + tab_id).addClass('move');
    });

    $('.info_container').mouseleave(function () {
        $('.info_bg_wrap').removeClass('current');
    });

    $('.info_container li').mouseleave(function () {
        $('.arrow_box').removeClass('move');
    });

    $(".info_play_btn").click(function () {
        $(".info_pop_content").html('<iframe src="https://www.youtube.com/embed/dus0Ulpugus"' +
            ' title="YouTube video player"' +
            ' frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"' +
            ' allowfullscreen></iframe>');

        $(".info_video_window").addClass('show');
        $(".info_back_bg").addClass('show');

        resizeYoutube();
    });

    $(".info_video_close_btn").click(function () {
        $('.info_video_window').removeClass('show');
        $('.info_back_bg').removeClass('show');
    });

    $(".info_back_bg").click(function () {
        $('.info_video_window').removeClass('show');
        $('.info_back_bg').removeClass('show');
    });
</script>
