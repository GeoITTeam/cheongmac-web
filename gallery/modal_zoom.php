<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/zoom.css"/>
<div class="zoom_content">
    <span class="zoom_close_btn"><img class="zoom_close_btn_img" src="<?= ST_BTN_URL ?>/btn_root03_video_close.png"></span>
    <div class="zoom_obj">
        <img id="zoom_img" src="">
    </div>
</div>
<div class="zoom_content_bg"></div>
<script src='<?=JS_URL?>/jquery.zoom-min.js'></script>
<script src='<?=JS_URL?>/jquery.Wheelzoom.js'></script>
<script>
    function zoom_open(url) {

        $(".zoom_obj #zoom_img").attr('src',url);
        $(".zoom_content").addClass('show');
        $(".zoom_content_bg").addClass('show');

        $("img").each(function () {
            $(this).css("width", "100%");
            $(this).css("height", Math.ceil(parseInt($(this).css("width")) * 480 / 854) + "px");
        });

        $('#zoom_img').wheelzoom();

        $(".zoom_close_btn, .zoom_content_bg").click(function () {
            $(".thumbnail").attr('style','');
            $(".fullscreen").attr('style','');
            $(".source").attr('style','');
            $(".zoom_close_btn_img").attr('style','');
            if($('.artist_img').length){
                $('.artist_img').attr('style','');
            }
            $('.zoom_content').removeClass('show');
            $('.zoom_content_bg').removeClass('show');
        });
    }
</script>

//include_once('modal_zoom.php');
//$('.gallery.m .fullscreen').attr('onclick','zoom_open(\'' + dataWorks[selectedIndex].imageUrl + '\');');