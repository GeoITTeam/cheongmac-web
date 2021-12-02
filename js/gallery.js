/*
 * File       : gallery.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2021-11-30
 *
 * SUMMARY:
 * 01) INIT
 * 02) ON READY
 * 03) ON LOAD
 * 04) ON RESIZE
 * 05) FUNCTIONS
 */

/* **************************************** *
 * 01) INIT
 * **************************************** */


/* **************************************** *
 * 02) ON READY
 * **************************************** */


/* **************************************** *
 * 03) ON LOAD
 * **************************************** */

/* **************************************** *
 * 04) ON RESIZE
 * **************************************** */
function init_resize(){
    resize_reload();
}

$(window).on('resize',init_resize);


/* **************************************** *
 * 05) FUNCTIONS
 * **************************************** */

function resize_reload() {
    var before_device = $(window).width() >= 1140 ? 'pc' : 'm';

    var timer = null;
    clearTimeout(timer);

    timer = setTimeout(function () {
        var after_device = $(window).width() >= 1140 ? 'pc' : 'm';

        if ( before_device != after_device ) {
            location.reload()
        }
    }, 300);
}

function detail_view(page, num, direct) {
    var url_protocol = location.protocol + "//";
    var url_host = location.host + "/gallery/";
    if ( !num ) {
        var gallery_url = url_protocol + url_host + page + ".php";
    } else {
        var gallery_url = url_protocol + url_host + page + ".php?num=" + num;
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