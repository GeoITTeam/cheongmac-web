<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/video.css"/>
<div class="video_content">
    <span class="video_close_btn"><img src="<?= ST_MAIN_URL ?>/btn_main_slide1_close_btn.svg"></span>
    <div class="video_obj"></div>
</div>
<div class="video_content_bg"></div>
<script>
    function video_open(url) {

        $(".video_obj").html(url);
        $(".video_content").addClass('show');
        $(".video_content_bg").addClass('show');

        $("iframe").each(function () {
            $(this).css("width", "100%");
            $(this).css("height", Math.ceil(parseInt($(this).css("width")) * 480 / 854) + "px");
        });

        $(".video_close_btn, .video_content_bg").click(function () {
            $(".video_obj iframe").remove();
            $('.video_content').removeClass('show');
            $('.video_content_bg').removeClass('show');
        });
    }
</script>