
/*
 * File       : equipment.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2021-10-27
 *
 * SUMMARY:
 * 01) FUNCTIONS
 * 02) ON READY
 */

/* **************************************** *
 * 01) FUNCTIONS
 * **************************************** */
function notice_open() {
    $('.notice_wrap').show();
    let cnt = 3;
    $(".notice_content .timer").text(cnt);
    timer = setInterval(function () {
        cnt--;
        if (cnt == 0) {
            clearInterval(timer);
            location.href='https://yeshazi.com/04/02.php';
        } else {
            $(".notice_content .timer").text(cnt);
        }
    }, 1000)
}

// routing popup off
function notice_close() {
    $('.notice_wrap').hide();
    clearInterval(timer);
}

/* **************************************** *
 * 02) ON READY
 * **************************************** */

$(document).ready(function(){
    let divece_width = window.innerWidth;
    if ( divece_width <= '1140' ) { // mobile
        let video_slide = new Swiper(".video_slide", {
            slidesPerView: 2.2,
            spaceBetween: 12,
            freeMode: true,
            loop: false,
            loopFillGroupWithBlank: true,
        });
    } else if ( divece_width > '1140' && divece_width <= '1440' ) { // mobile
        let video_slide = new Swiper(".video_slide", {
            slidesPerView: 2.85,
            spaceBetween: 32,
            slidesPerGroup: 3,
            loop: false,
            loopFillGroupWithBlank: true,
        });
    } else if ( divece_width > '1440' ) { // pc
        let video_slide = new Swiper(".video_slide", {
            slidesPerView: 4.4,
            spaceBetween: 32,
            slidesPerGroup: 4,
            loop: false,
            loopFillGroupWithBlank: true,
        });
    }

    // main video mute on/off
    $('.icon.mute').click(function () {
        $(this).toggleClass('off');
        $('#intro_video').prop("muted", !$('#intro_video').prop("muted"));
    });

    // main video mute on/off
    $('.icon.fullscreen').click(function () {
        $('#intro_video').prop('muted', false);
        document.getElementById("intro_video").requestFullscreen();
    });

    // main video ending event (routing popup on)
    document.getElementById('intro_video').addEventListener('ended', notice_open, false);

    // another video click event (modal open)
    $('.content .swiper-slide').click(function () {
        let youtube_link = "https://www.youtube.com/embed/" + $(this).attr('data-url');

        $('#intro_video').get(0).pause();
        $(".modal_content").html('<iframe src="' + youtube_link + '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>');

        $(".video_modal").addClass('show');
        $(".video_modal_bg").addClass('show');

        $("iframe").each(function () {
            $(this).css("width", "100%");
            $(this).css("height", Math.ceil(parseInt($(this).css("width")) * 480 / 854) + "px");
        });
    });

    // modal close event
    $(".modal_close_btn, .video_modal_bg").click(function () {
        $(".modal_content iframe").remove();
        $('.video_modal').removeClass('show');
        $('.video_modal_bg').removeClass('show');
        $('#intro_video').get(0).play();
    });
});
