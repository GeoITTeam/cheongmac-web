<div class="gvideo_content">
    <span class="gvideo_close_btn"><img src="<?= ST_MAIN_URL ?>/btn_main_slide1_close_btn.svg"></span>
    <div class="gvideo_obj"></div>
</div>
<div class="gvideo_content_bg"></div>
<script>
    function gvideo_open(url) {

        $(".gvideo_obj").html(url);
        $(".gvideo_content").addClass('show');
        $(".gvideo_content_bg").addClass('show');

        $("iframe").each(function () {
            $(this).css("width", "100%");
            $(this).css("height", Math.ceil(parseInt($(this).css("width")) * 480 / 854) + "px");
        });

        $(".gvideo_close_btn, .gvideo_content_bg").click(function () {
            $(".gvideo_obj iframe").remove();
            $('.gvideo_content').removeClass('show');
            $('.gvideo_content_bg').removeClass('show');
        });
    }
</script>