<?php
include_once('../head.php');
?>
<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/sub.css"/>
<div class="equipment_wrap">
    <div class="equipment_container">
        <div class="equipment_title">
            <p>어떤 시설과 장비가 있나요?</p>
        </div>
        <ul>
            <li equipment_div="equipment_bg_1">
                <a href="<?=URL_MENU_04?>/02.php">
                    <p>Special Equipment</p>
                    <h2><b>특수장비</b>최첨단 특수 장비들로 알맞은 케어를 받으실 수 있습니다.</h2>
                    <div style="width: 100%; position: relative">
                        <div class="equipment_bg_1 arrow_box left">
                            <span class="arrow"></span>
                        </div>
                        <span class="opa_item target"></span>
                        <span class="opa_item title"></span>
                    </div>
                </a>
            </li>
            <li equipment_div="equipment_bg_2">
                <a href="<?=URL_MENU_04?>/03.php">
                    <p>Diagnosis Equipment</p>
                    <h2><b>진단장비</b>정확한 진단을 통해 디테일한 케어를 받으실 수 있습니다.</h2>
                    <div style="width: 100%; position: relative">
                        <div class="equipment_bg_2 arrow_box left">
                            <span class="arrow"></span>
                        </div>
                        <span class="opa_item target"></span>
                        <span class="opa_item title"></span>
                    </div>
                </a>
            </li>
            <li equipment_div="equipment_bg_3">
                <a href="<?=URL_MENU_04?>/04.php">
                    <p>Etc Equipment</p>
                    <h2><b>기타장비</b>환자 상태에 맞춰 추가적인 케어를 받으실 수 있습니다.</h2>
                    <div style="width: 100%; position: relative">
                        <div class="equipment_bg_3 arrow_box left">
                            <span class="arrow"></span>
                        </div>
                        <span class="opa_item target"></span>
                        <span class="opa_item title"></span>
                    </div>
                </a>
            </li>
            <li equipment_div="equipment_bg_4">
                <a href="<?=URL_MENU_04?>/05.php">
                    <p>Operation Equipment</p>
                    <h2><b>수술장비</b>실시간 확인이 가능한 장비로 수술을 보다 정확하게 할 수 있습니다.</h2>
                    <div style="width: 100%; position: relative">
                        <div class="equipment_bg_4 arrow_box left">
                            <span class="arrow"></span>
                        </div>
                        <span class="opa_item target"></span>
                        <span class="opa_item title"></span>
                    </div>
                </a>
            </li>
            <li equipment_div="equipment_bg_5">
                <a href="<?=URL_MENU_04?>/06.php">
                    <p>Hospital Room</p>
                    <h2><b>입원실</b>온돌바닥 및 넓은 내부로 편안하게 회복에 집중할 수 있습니다.</h2>
                    <div style="width: 100%; position: relative">
                        <div class="equipment_bg_5 arrow_box left">
                            <span class="arrow"></span>
                        </div>
                        <span class="opa_item target"></span>
                        <span class="opa_item title"></span>
                    </div>
                </a>
            </li>
            <br>
            <a class="equipment_play_btn"> "청맥의 시설과 장비" 전체 영상 <img src="<?=ST_BTN_URL?>/btn_root03_video_play_in.png"></a>
        </ul>
    </div>
    <div class="equipment_video_bg"></div>
    <div class="equipment_image_bg">
        <div class="equipment_bg_1 equipment_bg_wrap" id="equipment_bg_1"></div>
        <div class="equipment_bg_2 equipment_bg_wrap" id="equipment_bg_2"></div>
        <div class="equipment_bg_3 equipment_bg_wrap" id="equipment_bg_3"></div>
        <div class="equipment_bg_4 equipment_bg_wrap" id="equipment_bg_4"></div>
        <div class="equipment_bg_5 equipment_bg_wrap" id="equipment_bg_5"></div>
    </div>
</div>
<div class="equipment_video_window">
    <span class="equipment_video_close_btn"><img src="<?=ST_BTN_URL?>/btn_root03_video_close.png"></span>
    <div class="equipment_pop_content"></div>
</div>
<div class="equipment_back_bg"></div>
<script>
    $(window).resize(function () {
        location.reload();
    });

    $(function () {
        $('#header').addClass('transparent');

        resizeYoutube();

        var h2_height_array = $(".equipment_wrap .equipment_container ul li h2").map(function () {
            return $(this).height();
        }).get();
        var p_height_array = $(".equipment_wrap .equipment_container ul li p").map(function () {
            return $(this).height();
        }).get();
        var h2_max_height = Math.max.apply(Math, h2_height_array);
        $(".equipment_wrap .equipment_container ul li h2").height(h2_max_height);
        var p_max_height = Math.max.apply(Math, p_height_array);
        $(".equipment_wrap .equipment_container ul li p").height(p_max_height);
    });

    function resizeYoutube() {
        $("iframe").each(function () {
            if (/^https?:\/\/www.youtube.com\/embed\//g.test($(this).attr("src"))) {
                $(this).css("width", "100%");
                $(this).css("height", Math.ceil(parseInt($(this).css("width")) * 480 / 854) + "px");
            }
        });
    }

    $('.equipment_container li').mouseenter(function () {
        var tab_id = $(this).attr('equipment_div');

        $('.equipment_bg_wrap').removeClass('current');
        $("#" + tab_id).addClass('current');
        $("." + tab_id).addClass('move');
    });

    $('.equipment_container').mouseleave(function () {
        $('.equipment_bg_wrap').removeClass('current');
    });

    $('.equipment_container li').mouseleave(function () {
        $('.arrow_box').removeClass('move');
    });

    $(".equipment_play_btn").click(function () {
        $(".equipment_pop_content").html('<iframe src="https://www.youtube.com/embed/S9kPxXO8k0Q" title="YouTube video player"' +
            ' frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"' +
            ' allowfullscreen></iframe>');

        $(".equipment_video_window").addClass('show');
        $(".equipment_back_bg").addClass('show');

        resizeYoutube();
    });

    $(".equipment_video_close_btn").click(function () {
        $('.equipment_video_window').removeClass('show');
        $('.equipment_back_bg').removeClass('show');
    });

    $(".equipment_back_bg").click(function () {
        $('.equipment_video_window').removeClass('show');
        $('.equipment_back_bg').removeClass('show');
    });

</script>