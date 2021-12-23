/*
 * File       : common.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2021-12-20
 *
 * SUMMARY:
 * 01) FUNCTION
 * 02) ON READY
 * 03) EVENT (TEMP)
 */


/* **************************************** *
 * 01) FUNCTION
 * **************************************** */

function chkNum(temp) {
    if (temp.search(/^[0-9]+$/) == -1) {
        return true;//올바르지 않은 번호
    }
    return false;//올바른 번호
}

function img_change(e) {
    let url_change = $(e).attr('src').slice(0, -4) + '_c.png';
    $(e).attr('src', url_change)
}

function img_return(e) {
    let url_change = $(e).attr('src').slice(0, -6) + '.png';
    $(e).attr('src', url_change)
}

function sns_select(e) {
    let sns_url = '';

    if (e == 1) { // 유튜브
        sns_url = 'https://www.youtube.com/channel/UCGNtVzTi0VM4T_fOrXstv8w';
    }

    if (e == 2) { // 인스타
        sns_url = 'https://www.instagram.com/yeshazi_cheongmac';
    }

    if (e == 3) { // 네이버 블로그
        sns_url = 'https://blog.naver.com/yeshazi';
    }

    let blank_window = window.open("about:blank");
    blank_window.location.href = sns_url;
}

function sns_div_view() {
    if ($('.sns_div').css('display') == 'block') {
        $('.sns_div').hide();
    } else {
        $('.sns_div').show();
    }
}

function about_div_view() {
    if ($('.about_div').css('display') == 'block') {
        $('.about_div').hide();
    } else {
        $('.about_div').show();
    }
}

function board_go_page(page) {
    let now_url = window.location.href;
    now_url = now_url.replace('#', '');

    document.form3.page.value = page;
    document.form3.action = now_url;
    document.form3.submit();
}

function board_view(idx, loginCheck = true) {
    let now_url = window.location.href.split('/');
    let replace_url = now_url[0] + '//' + now_url[2] + '/' + now_url[3] + '/' + now_url[4].substr(0, 2) + '_01.php';

    document.form3.idx.value = idx;
    document.form3.action = replace_url;


    let alt_modal = document.getElementById('alt_modal');
    let alt_title = document.getElementById('alt_title');
    let alt_msg = document.getElementsByClassName('alt_msg');
    document.getElementById("alt_complate").style.display = 'block';
    document.getElementById("alt_fail").style.display = 'none';
    document.getElementById("alt_button").style.display = 'block';
    document.getElementById("alt_confirm").style.display = 'none';
    alt_title.innerText="치료후기";
    check = loginCheck;

    document.getElementById("alt_ok").onclick = function() {
        document.getElementById('alt_modal').style.display = 'none';
    };
    document.getElementById("alt_check").onclick = function() {
        document.getElementById('alt_modal').style.display = 'none';
    };

    if(check){
        document.getElementById("alt_complate").style.display = 'block';
        document.getElementById("alt_fail").style.display = 'none';
        document.getElementById("alt_button").style.display = 'none';
        document.getElementById("alt_confirm").style.display = 'block';
        alt_msg[0].innerHTML = "더 자세한 내용은 로그인 후 보실수 있습니다. 계속 진행 하시겠습니까?";

        document.getElementById("alt_ok").onclick = function() {
            document.getElementById('alt_modal').style.display = 'none';
            document.form3.submit();
        };
        alt_modal.style.display = 'block';
        return false;
    }else{
        document.form3.submit();
        return false;
    }
}

function board_list_return(){
    let now_url = window.location.href.split('/');
    let replace_url = now_url[0] + '//' + now_url[2] + '/' + now_url[3] + '/' + now_url[4].substr(0, 2) + '.php';

    document.form2.action = replace_url;
    document.form2.submit();
}

function board_view_continue(idx){
    let now_url = window.location.href.split('/');
    let replace_url = now_url[0] + '//' + now_url[2] + '/' + now_url[3] + '/' + now_url[4];

    document.form2.idx.value = idx;
    document.form2.action = replace_url;
    document.form2.submit();
}

function modal_open(obj) {
    $('.modal').on('scroll touchmove mousewheel', function(event) {
        if (obj.substr(0,8) == 'popup_03'){
            return true;
        }
        event.preventDefault();
        event.stopPropagation();
        return false;
    });

    let offsetWidth = document.body.offsetWidth;
    let modal_wrap = document.getElementById('modal_wrap');
    let modal_close = document.getElementsByClassName("close")[0];
    let modal_obj = document.getElementById(obj);

    modal_wrap.style.display = 'block';
    modal_obj.style.display = 'block';

    // 오시는 길 안내 시 현재 사이즈에 맞게끔 지도 크기 새롭게 로드.
    let location_x = '35.15665';
    let location_y = '129.05948';

    if(obj == 'modal_location' || obj == 'new_modal_location'){

        setTimeout(function() { // 딜레이를 줘서 지도 불러올 때 문제가 생기지 않게 방지.

            let mapId = 'map';

            if(obj == 'new_modal_location'){
                mapId = 'map_new';
            }
            let mapContainer = document.getElementById(mapId), // 지도를 표시할 div
                mapOption = {
                    center: new kakao.maps.LatLng(35.15720, 129.0588), // 지도의 중심좌표
                    level: 4 // 지도의 확대 레벨
                };

            let map = new kakao.maps.Map(mapContainer, mapOption);

            let imageSrc = 'https://cheongmac.blob.core.windows.net/common/ic_quick_marker.svg', // 마커 이미지 주소
                imageSize = new kakao.maps.Size(32.5, 50), // 마커 이미지 크기
                imageOption = {offset: new kakao.maps.Point(17, 52)}; // 마커 이미지 옵션 (마커의 좌표와 일치시킬 이미지 안에서의 좌표 설정)

            // 마커의 이미지정보를 가지고 있는 마커이미지 생성
            let markerImage = new kakao.maps.MarkerImage(imageSrc, imageSize, imageOption),
                markerPosition = new kakao.maps.LatLng(location_x, location_y); // 마커 표시 위치

            // 마커 생성
            let marker = new kakao.maps.Marker({
                position: markerPosition,
                image: markerImage // 마커 이미지 설정
            });

            // 마커가 지도 위에 표시되도록 설정
            marker.setMap(map);

            // 커스텀 오버레이에 표출될 내용
            let content = '<div class="customoverlay">' +/*
            '  <a href="https://map.kakao.com/map/980793639" target="_blank">' +
            */
                '  <a href="https://map.naver.com/v5/search/%EB%B6%80%EC%82%B0%EC%B2%AD%EB%A7%A5%EB%B3%91%EC%9B%90/place/13350806?c=14366796.8940400,4185213.3403052,16,0,0,0,dh" target="_blank">' +
                '    <span class="title">부산청맥병원</span>' +
                '  </a>' +
                '</div>';

            // 커스텀 오버레이가 표시될 위치
            let position = new kakao.maps.LatLng(location_x, location_y);

            // 커스텀 오버레이를 생성
            let customOverlay = new kakao.maps.CustomOverlay({
                map: map,
                position: position,
                content: content,
                yAnchor: 1
            });

        }, 100);

    }

    if ( offsetWidth >= '768' && obj == 'modal_time' || offsetWidth >= '768' && obj == 'modal_telephone' || offsetWidth >= '768' && obj == 'modal_reservation' ) {
        $(".modal_inner").addClass("wi20p");
    } else {
        $(".modal_inner").removeClass("wi20p");
    }

    if (obj.substr(0,8) == 'popup_03'){
        $(".modal_inner").addClass("modal_popup");
        $(".modal").css('background-color','rgba(65,65,68,0.7)');
    } else {
        $(".modal_inner").removeClass("modal_popup");
        $(".modal").css('background-color','');
    }

    if (obj.substr(0,3) == 'new'){
        $(".modal_inner").addClass("new_modal_popup");
    } else {
        $(".modal_inner").removeClass("new_modal_popup");
    }

    if( obj == 'modal_doctors' ) {
        $(".modal").addClass("exception");
        $(".modal_inner").addClass("exception");
        $(".close").addClass("exception");
    } else {
        $(".modal").removeClass("exception");
        $(".modal_inner").removeClass("exception");
        $(".close").removeClass("exception");
    }

    $(".close").attr("onclick","");
    $(".modal").removeClass("counselPC");

    modal_close.onclick = function() {
        $('.modal').off('scroll touchmove mousewheel');
        let el = document.getElementsByClassName('reserv_input');

        modal_wrap.style.display = 'none';
        modal_obj.style.display = 'none';
        for(let i=0; i<el.length; i++){
            el[i].value = '';
        }
    };


    window.onclick = function(event) {
        if (event.target == modal_wrap) {

            $('.modal').off('scroll touchmove mousewheel');

            modal_wrap.style.display = 'none';
            modal_obj.style.display = 'none';

            let el = document.getElementsByClassName('reserv_input');

            for(let i=0; i<el.length; i++){
                el[i].value = '';
            }

        }
    }

}

function getCookie(name) {
    let nameOfCookie = name + "=";
    let x = 0;

    while ( x <= document.cookie.length ) {
        let y = (x+nameOfCookie.length);
        if ( document.cookie.substring( x, y ) == nameOfCookie ) {
            if ( (endOfCookie=document.cookie.indexOf( ";",y )) == -1 )
                endOfCookie = document.cookie.length;
            return unescape( document.cookie.substring(y, endOfCookie ) );
        }
        x = document.cookie.indexOf( " ", x ) + 1;
        if ( x == 0 )
            break;
    }
    return "";
}

function setCookie(name, value, expiredays) {

    // 오늘 날짜를 구하고
    let todayDate = new Date();

    // 여기서 시간단위를 자유롭게 설정할 수 있다.
    todayDate.setDate( todayDate.getDate() + expiredays );

    //쿠키를 새롭게 등록한다.
    document.cookie = name + "=" + escape( value ) + "; path=/; expires=" + todayDate.toGMTString() + ";"

}

function strip_tags (input, allowed) {
    allowed = (((allowed || "") + "").toLowerCase().match(/<[a-z][a-z0-9]*>/g) || []).join('');

    let tags = /<\/?([a-z][a-z0-9]*)\b[^>]*>/gi,
        commentsAndPhpTags = /<!--[\s\S]*?-->|<\?(?:php)?[\s\S]*?\?>/gi;

    return input.replace(commentsAndPhpTags, '').replace(tags, function ($0, $1) {
        return allowed.indexOf('<' + $1.toLowerCase() + '>') > -1 ? $0 : '';
    });
}

function resize_reload() {
    let before_device = $(window).width() >= 1140 ? 'pc' : 'm';

    let timer = null;
    clearTimeout(timer);

    timer = setTimeout(function () {
    let after_device = $(window).width() >= 1140 ? 'pc' : 'm';

    if ( before_device != after_device ) {
        location.reload()
    }
    }, 300);
}


function gb_video_open(selectedIndex) {
    var video_url = '';
    if ( selectedIndex === 0 ) { // 청맥 갤러리 기념사
        video_url = 'https://cheongmac.blob.core.windows.net/video/gallery_story_introduction.mp4';
    } else if ( selectedIndex === 1 ) { // 갤러리 설치기
        video_url = 'https://www.youtube.com/embed/hMJ1DagLMrI'
    }

    $('body').append(
        "<div class='gb_video_outer'><div class='gb_video_inner'><div class='gb_video_content'></div><span class='gb_video_close_btn' onclick='gb_video_close()'></span></div></div>"
    );
    $(".gb_video_content").html('<iframe src="'+video_url+'" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>');

    $("iframe").each(function () {
        $(this).css("width", "100%");
        $(this).css("height", Math.ceil(parseInt($(this).css("width")) * 480 / 854) + "px");
    });

    $('body').addClass('anti_scroll');
}

function gb_video_close() {
    $('.gb_video_outer').fadeOut(100, function(){ $(this).remove();});
    $('body').removeClass('anti_scroll');
}

/* **************************************** *
 * 02) ON READY
 * **************************************** */

// 모바일 터치 active
$(document).on("touchstart", function(){ });
$(document).ready(function() {
    let floatPosition = parseInt($(".quick_bar").css('top'));

    $(window).scroll(function() {
        let scrollTop = $(window).scrollTop();
        let newPosition = scrollTop + floatPosition + "px";


        $(".quick_bar").stop().animate({
            "top" : newPosition
        }, 500);
    }).scroll();


    //  Section On
    $(window).scroll(function(e) {
        // console.log($(window).scrollTop());
        let winScl = $(window).scrollTop();
        let winHg = $(window).height();
        $("section").each(function(){
            let con = $(this);
            let conTop = con.offset().top;
            let conHg = con.height();
            // console.log("section", conTop, conHg);
            if (winScl + winHg >= conTop && winScl < conTop + conHg)
            {
                con.addClass("on");
            } else
            {
                con.removeClass("on");
            }
        });
    });

    window.addEventListener('scroll', function () {
        if ( screen.width <= '1140' ) {
            $('.sns_div').hide();
            $('.about_div').hide();
        }
    });
});


/* **************************************** *
 * 03) EVENT (TEMP)
 * **************************************** */
$(document).ready(function(){
    var deviceWidth = $(window).width();
    var device_type = (deviceWidth <= '1140') ? "m" : "pc";

    var appear_probability = Math.floor(Math.random() * 10); // 0~9

    var fifty_fifty_chance = Math.floor(Math.random() * 2); // 0~1
    var url_path = window.location.pathname;

    if ( appear_probability > 3 ) { // 60%
        if ( /*url_path != '/05/03.php' &&*/ url_path != '/02/01.php' ) {
            if ( fifty_fifty_chance === 0 || device_type === 'm' ) {
                $("body").append(
                    "<div class='event_santa'>" +
                    "<div class='content'>" +
                    "<img class='event_obj' onclick='event_view()' src='https://cheongmac.blob.core.windows.net/common/event_santa_hat2.png' alt='event_santa_hat'/>" +
                    "<span class='event_close' onclick='event_close()'><img src='https://cheongmac.blob.core.windows.net/common/event_close_btn.png' alt='event_close_btn'></span>" +
                    "</div>" +
                    "</div>"
                );

                if ( device_type === 'pc' ) {
                    $('.event_santa .content').each(function() {
                        $(this).css({
                            left : Math.random() * ($('body').width() - 140 - $(this).width()),
                            top : (Math.random() * ($('body').height() - 300 - $(this).height()) + 80),
                            width : 100
                        });
                    });
                }

                if ( device_type === 'm' ) {
                    $('.event_santa .content').each(function() {
                        $(this).css({
                            left : Math.random() * ($('body').width() - $(this).width()),
                            top : (Math.random() * ($('body').height() - 240 - $(this).height()) + 80),
                            width : 72
                        });
                    });

                    $('.event_santa .event_close').each(function() {
                        $(this).css({
                            top : '-10px',
                            right : '-16px',
                            width : '22px',
                            height : '22px'
                        });
                    });
                }

            } else if ( fifty_fifty_chance === 1 ) {
                $(".quick_wrap .quick_container").append(
                    "<div class='event_santa quick_bar'>" +
                    "<div class='content'>" +
                    "<img class='event_obj' onclick='event_view()' src='https://cheongmac.blob.core.windows.net/common/event_santa_hat.png' alt='event_santa_hat'/>" +
                    "<span class='event_close' onclick='event_close()'><img src='https://cheongmac.blob.core.windows.net/common/event_close_btn.png' alt='event_close_btn'></span>" +
                    "</div>" +
                    "</div>"
                );

                $('.event_santa .content').each(function() {
                    $('.event_santa').css({
                        top : '1px',
                        left : "auto",
                        right : '12px',
                        width : '57px',
                    });
                });

                $('.quick_wrap .text_box').css('top', '-52px');
            }
        }
    }
});

function event_view() {
    location.href = 'https://blog.naver.com/yeshazi/222601589702';
}

function event_close() {
    $('.event_santa').fadeOut(300, function(){ $(this).remove();});
}
