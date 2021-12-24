/*
 * File       : gallery.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2021-12-24
 *
 * SUMMARY:
 * 01) INIT
 * 02) SCROLL EVENT
 * 03) FUNCTIONS
 */

/* **************************************** *
 * 01) INIT
 * **************************************** */
(function(d) {
    var config = {
            kitId: 'vyb7knu',
            scriptTimeout: 3000,
            async: true
        },
        h=d.documentElement,t=setTimeout(function(){h.className=h.className.replace(/\bwf-loading\b/g,"")+" wf-inactive";},config.scriptTimeout),tk=d.createElement("script"),f=false,s=d.getElementsByTagName("script")[0],a;h.className+=" wf-loading";tk.src='https://use.typekit.net/'+config.kitId+'.js';tk.async=true;tk.onload=tk.onreadystatechange=function(){a=this.readyState;if(f||a&&a!="complete"&&a!="loaded")return;f=true;clearTimeout(t);try{Typekit.load(config)}catch(e){}};s.parentNode.insertBefore(tk,s)
})(document);

let deviceWidth = $(window).width();
let device_type = (deviceWidth <= '1140') ? "m" : "pc";

let type = getParameterByName('num');
let artist_num = (type) ? type : 1;

let direct = getParameterByName('direct');
let direct_num = (direct) ? direct : 0;

let active_work_num = 0;
let active_artist_num = 0;

let isOpen = false;

/* **************************************** *
 * 02) SCROLL EVENT (PC)
 * **************************************** */
$('.cover').bind('wheel', function(){
    pc_cover_remove();
});

$('.cover').bind('click', function(){
    pc_cover_remove();
});

$(document).keydown(function(event){
    var key = event.keyCode;
    if( isOpen === false && key === 40 || isOpen === false && key === 13 ) {
        pc_cover_remove();
        isOpen = true;
    }
});

/* **************************************** *
 * 03) FUNCTIONS
 * **************************************** */
function resize_reload() {
    var delay = 300;
    var timer = null;

    timer = setTimeout(function () {
        location.reload();
    }, delay);
}

function pc_cover_remove() {
    $('.cover .scroll_down, .cover .title').addClass('remove');

    setTimeout(function () {
        $('.content.detail').addClass('view');
    }, 200);

    setTimeout(function () {
        $('.cover').addClass('remove');
        $('#header').removeClass('transparent');
        $('.content.detail').addClass('view');
    }, 900);

    setTimeout(function () {
        $('.cover').remove();
    }, 2200);
}

function detail_view(page, num, direct) {
    var url_protocol = location.protocol + "//";
    var url_host = location.host + "/gallery/";

    if ( num && !direct ) {
        var gallery_url = url_protocol + url_host + page + ".php?num=" + num;
    } else if ( !num && direct ) {
        var gallery_url = url_protocol + url_host + page + ".php?direct=" + direct;
    } else if ( num && direct ) {
        var gallery_url = url_protocol + url_host + page + ".php?num=" + num + "&direct=" + direct;
    } else {
        var gallery_url = url_protocol + url_host + page + ".php";
    }
    location.href = gallery_url;
}

function getParameterByName(name, url) {
    if (!url) url = window.location.href;
    name = name.replace(/[\[\]]/g, "\\$&");
    var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)"),
        results = regex.exec(url);
    if (results) {
        return results[2];
    }
}

function pinchZoom_open(selectedPage, selectedIndex) {
    $("body").append(
        "<div class='pinchZoom_wrap'>" +
        "<span class='close_btn' onclick='pinchZoom_close()'></span>" +
        "<div class='content'></div>" +
        "</div>"
    );

    $(".pinchZoom_wrap .content").html("<iframe width='100%' height='100%' src='https://cheongmacworkdetail.azurewebsites.net/"+selectedPage+"/"+selectedIndex+"'></iframe>");
}

function pinchZoom_close() {
    $(".pinchZoom_wrap").remove();
}