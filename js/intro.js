/*
 * File       : intro.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2021-11-08
 *
 * SUMMARY:
 * 01) FUNCTION
 */

/* **************************************** *
 * 01) FUNCTION
 * **************************************** */

/* typo */
let typingBool = false;
let typingIdx = 0;
let typingTxt = '3차원 전신용 CT를 겸비한';
typingTxt = typingTxt.split("");

if (typingBool == false) {
    typingBool = true;
    let tyInt = setInterval(typing, 60);
}

function typing() {
    if (typingIdx < typingTxt.length) {
        $(".title_sub").append(typingTxt[typingIdx]);
        typingIdx++;
    } else {
        clearInterval(tyInt);
    }
}

/* video end event (modal open) */
let timer = '';

document.getElementById('video_obj').addEventListener('ended', myHandler, false);
function myHandler() {
    notice_open();
}

function notice_open() {
    $notice_wrap.show();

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

/* video mute off */
$('.mute_off_btn').on('click', function () {
    $('#video_obj').prop('muted', false);
    $(this).fadeOut();
});

/* modal close */
let $notice_wrap = $('.notice_wrap'),
    $notice_close = $('.notice_close');

$notice_close.on('click', function () {
    notice_close();
});

$notice_wrap.on('click', function (e) {
    if ($notice_wrap.has(e.target).length === 0) {
        notice_close();
    }
});

function notice_close() {
    $notice_wrap.hide();
    clearInterval(timer);
}