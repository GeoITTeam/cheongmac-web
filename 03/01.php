<?php
include_once('../head.php');
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/sub.css"/>
<div class="info_wrap">
    <div class="info_container">
        <div class="info_title">
            <p>무엇을 진료하나요?</p>
        </div>
        <ul>
            <li info_div="info_bg_1">
                <a href="<?=URL_MENU_03?>/02.php">
                    <p>Varicose vein</p>
                    <h2><b>하지<br>정맥류</b>정확한 진단으로 혈관에 맞는 수술을 진행합니다.</h2>
                    <div style="width: 100%; position: relative">
                        <div class="info_bg_1 arrow_box left">
                            <span class="arrow"></span>
                        </div>
                        <span class="opa_item target"></span>
                        <span class="opa_item title"></span>
                    </div>
                </a>
            </li>
            <li info_div="info_bg_2">
                <a href="<?=URL_MENU_03?>/04.php">
                    <p>Atherosclerosis</p>
                    <h2><b>동맥<br>질환</b>초음파 검사 혈관 CT등 최신장비와 함께합니다.</h2>
                    <div style="width: 100%; position: relative">
                        <div class="info_bg_2 arrow_box left">
                            <span class="arrow"></span>
                        </div>
                        <span class="opa_item target"></span>
                        <span class="opa_item title"></span>
                    </div>
                </a>
            </li>
            <li info_div="info_bg_3">
                <a href="<?=URL_MENU_03?>/05.php">
                    <p>Dialysis</p>
                    <h2><b>투석<br>질환</b>국소 마취와 최소 침습으로 신체부담을 최소화합니다.</h2>
                    <div style="width: 100%; position: relative">
                        <div class="info_bg_3 arrow_box left">
                            <span class="arrow"></span>
                        </div>
                        <span class="opa_item target"></span>
                        <span class="opa_item title"></span>
                    </div>
                </a>
            </li>
            <li info_div="info_bg_4">
                <a href="<?=URL_MENU_03?>/06.php">
                    <p>Blood vessel</p>
                    <h2><b>혈관<br>질환</b>3D CT 장비로 미세 혈관 질환을 정확하게 촬영합니다.</h2>
                    <div style="width: 100%; position: relative">
                        <div class="info_bg_4 arrow_box left">
                            <span class="arrow"></span>
                        </div>
                        <span class="opa_item target"></span>
                        <span class="opa_item title"></span>
                    </div>
                </a>
            </li>
            <li info_div="info_bg_5">
                <a href="<?=URL_MENU_03?>/07.php">
                    <p>Myoma uteri</p>
                    <h2><b>자궁근종<br>색전술</b>자궁의 손상없이 근종만 제거하는 치료를 진행합니다.</h2>
                    <div style="width: 100%; position: relative">
                        <div class="info_bg_5 arrow_box left">
                            <span class="arrow"></span>
                        </div>
                        <span class="opa_item target"></span>
                        <span class="opa_item title"></span>
                    </div>
                </a>
            </li>
            <br>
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
        <div class="info_bg_5 info_bg_wrap" id="info_bg_5"></div>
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

        resizeYoutube();

        let h2_height_array = $(".info_wrap .info_container ul li h2").map(function () {
            return $(this).height();
        }).get();
        let p_height_array = $(".info_wrap .info_container ul li p").map(function () {
            return $(this).height();
        }).get();
        let h2_max_height = Math.max.apply(Math, h2_height_array);
        $(".info_wrap .info_container ul li h2").height(h2_max_height);
        let p_max_height = Math.max.apply(Math, p_height_array);
        $(".info_wrap .info_container ul li p").height(p_max_height);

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
