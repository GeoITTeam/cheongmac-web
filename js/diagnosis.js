/*
 * File       : common.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2021-11-08
 *
 * SUMMARY:
 * 01) FUNCTION
 * 02) ON READY
 */

/* **************************************** *
 * 01) FUNCTION
 * **************************************** */

/* bg motion */
let shape_cnt = 7;
let $shape = $(".shape");
let mouseX, mouseY, time_1 = 1, time_2 = 2, density = 10;
let timer = null;

for (let i = 1; i <= shape_cnt; i++) {
    if (i % 2) {
        $("<div/>", {id: "item_" + i}).addClass("layer1").appendTo($shape);
    } else {
        $("<div/>", {id: "item_" + i}).addClass("layer2").appendTo($shape);
    }
}

function shape_move(e) {
    mouseX = e.pageX / density;
    mouseY = e.pageY / density;
    TweenLite.to(".layer1", time_1, {x: mouseX, y: -mouseY, ease: Power4.easeOut}),
        TweenLite.to(".layer2", time_2, {x: -mouseX, y: mouseY, ease: Power4.easeOut});
}


/* **************************************** *
 * 02) ON READY
 * **************************************** */

$('body').on('mousemove', shape_move);

/* mouse hover event */
$('#diagnosis .item').mouseenter(function () {
    let theme_num = $(this).attr('theme_num');
    let subject = '';
    let desc = '';
    let color_hex = '';
    let type = '';
    let description = '';

    if ( theme_num == '1' ) { // 하지정맥류
        desc = '손쉽게 해보는!';
        subject = '하지정맥류';
        color_hex = '#3c7eed';
        type = '테스트';
        description = '나의 건강상태를 확인해 보세요.';
    } else if ( theme_num == '2' ) { // 나에게 맞는 의료진
        desc = '나에게 필요한!';
        subject = '의료진 찾기';
        color_hex = '#f6743e';
        type = '테스트';
        description = '나의 건강상태를 확인해 보세요.';
    } else if ( theme_num == '3' ) { // 자궁근종
        /* 자궁 근종
        desc = '소중한 내 몸을 위한';
        subject = '자궁근종';
        color_hex = '#ea7075';
        type = '테스트';
        description = '';
        */
        desc = '재밌게 해보는';
        subject = '산타 찾기';
        color_hex = '#E84B53';
        type = '이벤트!';
        description = '연말 맞이 이벤트에 참여해 보세요.';
    }

    // reset
    $('#diagnosis .title').removeClass('active');
    $('#diagnosis .title .desc').text('');
    $('#diagnosis .title .subject').text('');
    $('#diagnosis h1 .subject').css('color', 'transparent');

    // setting
    $('#diagnosis .title').addClass('active');
    $('#diagnosis .desc').text(desc);
    $('#diagnosis .subject').text(subject);
    $('#diagnosis .type').text(type);
    $('#diagnosis .description').text(description);
    $('#diagnosis p').css("background-color", color_hex);

    timer = setTimeout(function () {
        $('#diagnosis .title h1 .subject').css('color', color_hex);
    }, 500);
});

/* mouse leave event */
$('#diagnosis .item').mouseleave(function () {
    // reset
    clearTimeout(timer);
    $('#diagnosis .title').removeClass('active');
    $('#diagnosis .desc').text('손쉽게 해보는');
    $('#diagnosis .subject').text('자가진단');
    $('#diagnosis .type').text('테스트');
    $('#diagnosis .description').text('나의 건강상태를 확인해 보세요.');
    $('#diagnosis h1 .subject').css('color', '#3c7eed');
    $('#diagnosis p').css("background-color", '#f6753e');
});

/* mouse click event (test modal on/off) */
$('#diagnosis .item').on('click', function () {
    let $theme_num = $(this).attr('theme_num'),
        $test_url = '',
        $modal_wrap = $('.modal_wrap'),
        $modal_close = $('.modal_close');

    if ( $theme_num == '1' ) {
        $test_url = 'https://xn--6j1bm74b.com/';
    } else if ( $theme_num == '2' ) {
        $test_url = 'https://xn--6j1bm74b.com/recommendation';
    } else if ( $theme_num == '3' ) {
        gtag('event', 'click_diagnosis_santa');
        window.open("https://blog.naver.com/yeshazi/222601589702");
        return;
        // $test_url = 'https://xn--6j1bm74b.com/uterus';
    }

    $(".modal_content").html('<iframe width="100%" height="100%" src="'+ $test_url +'" title="YouTube video player" frameborder="0" scrolling="no" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>');
    $modal_wrap.show();

    // alert창 바깥 배경 클릭 시
    $modal_wrap.on('click', function (e) {
        if ($modal_wrap.has(e.target).length === 0) {
            modal_close();
        }
    });

    // 닫기 버튼 클릭 시
    $modal_close.on('click', function () {
        modal_close();
    });

    /* modal close event */
    function modal_close() {
        $modal_wrap.hide();
    }
});

