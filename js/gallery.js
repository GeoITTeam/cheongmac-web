/*
 * File       : gallery.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2022-01-26
 *
 * SUMMARY:
 * 01) INIT
 * 02) ON READY
 * 03) GET DATA
 * 04) SWIPER SLIDE
 * 05) FUNCTIONS
 */


/* **************************************** *
 * 01) INIT
 * **************************************** */

// device check
let deviceType = ( $(window).width() <= '1140' ) ? "m" : "pc";

// cover check
let isCover = Boolean($('.cover').length);

// direct parameter check
// current index
let currentIndex = (getParameterByName('id')) ? getParameterByName('id') : 0;
let directWorkIndex = (getParameterByName('work')) ? getParameterByName('work') : 0;

// global variables
// index.php
let dataArtistsPreview = [];
let dataWorksPreview = [];

// work.php
let dataWithWorks = [];

// artist.php
let dataWithMain = [];

// resize event variables
let resizeDelay = 300;
let resizeTimer = null;

// pc cover delay timer
let pcCoverRemoveDelay = 1500;

// mobile pinchzoom id
let mPinchZoomId = 0;

// font import (adobe-myungjo-std)
(function(d) { var config = { kitId: 'vyb7knu', scriptTimeout: 3000, async: true }, h=d.documentElement,t=setTimeout(function(){h.className=h.className.replace(/\bwf-loading\b/g,"")+" wf-inactive";},config.scriptTimeout),tk=d.createElement("script"),f=false,s=d.getElementsByTagName("script")[0],a;h.className+=" wf-loading";tk.src='https://use.typekit.net/'+config.kitId+'.js';tk.async=true;tk.onload=tk.onreadystatechange=function(){a=this.readyState;if(f||a&&a!="complete"&&a!="loaded")return;f=true;clearTimeout(t);try{Typekit.load(config)}catch(e){}};s.parentNode.insertBefore(tk,s) })(document);


/* **************************************** *
 * 02) ON READY
 * **************************************** */

$(document).ready(function () {
  if ( deviceType === 'pc' &&  isCover ) {
    setTimeout(function (){
      pc_cover_remove();
    }, pcCoverRemoveDelay)
  }
});


/* **************************************** *
 * 03) GET DATA
 * **************************************** */

// index.php
function getArtistsPreview() {
  dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/artists/preview';
  axios
    .get(dataURL, {
      headers: {
        accept: 'application/json',
      }
    })
    .then((res) => {
      dataArtistsPreview = res.data;
    })
    .catch(() => {
      alert('(메인 페이지) 작가 데이터를 불러오는 도중 오류가 발생하였습니다.\n메인 페이지로 돌아갑니다.');
      location.replace('https://www.yeshazi.com')
    });
}
function getWorksPreview() {
  dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/works/preview';
  axios
    .get(dataURL, {
      headers: {
        accept: 'application/json',
      }
    })
    .then((res) => {
      dataWorksPreview = res.data;
    })
    .catch(() => {
      alert('(메인 페이지) 작품 데이터를 불러오는 도중 오류가 발생하였습니다.\n메인 페이지로 돌아갑니다.');
      location.replace('https://www.yeshazi.com')
    });
}

// work.php
function getWithWorks() {
  dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/artists/preview/withWorks';
  axios
    .get(dataURL, {
      headers: {
        accept: 'application/json',
      }
    })
    .then((res) => {
      dataWithWorks = res.data;
    })
    .catch(() => {
      alert('(메인 페이지) 작품 데이터를 불러오는 도중 오류가 발생하였습니다.\n메인 페이지로 돌아갑니다.');
      location.replace('https://www.yeshazi.com')
    });
}

// artist.php
function getWithMain() {
    dataURL = 'https://cheongmacbackend.azurewebsites.net/v2/artists/preview/withMain';
    axios
        .get(dataURL, {
            headers: {
                accept: 'application/json',
            }
        })
        .then((res) => {
            dataWithMain = res.data;
        })
        .catch((e) => {
            alert('(메인 페이지) 작품 데이터를 불러오는 도중 오류가 발생하였습니다.\n메인 페이지로 돌아갑니다.');
            location.replace('https://www.yeshazi.com')
        });
}


/* **************************************** *
 * 04) SWIPER SLIDE
 * **************************************** */

function mMakeOtherWorksSwiper() {
    var m_other_work_slide = new Swiper(".m_other_work_slide", {
        slidesPerView: "auto",
        spaceBetween: 20,
    });
}


/* **************************************** *
 * 05) FUNCTIONS
 * **************************************** */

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
    $('.content.detail').addClass('view');
    $('.cover').remove();
  }, 2200);
}

function pcDetailView(selectedPage) {
    var url_protocol = location.protocol + "//";
    var url_host = location.host + "/gallery/";
    var url_address = '';

    if ( selectedPage === 'story' ) { url_address = url_protocol + url_host + selectedPage + ".php" }
    if ( selectedPage === 'artists' ) { url_address = url_protocol + url_host + selectedPage + ".php?id=" + currentIndex; }
    if ( selectedPage === 'works' ) { url_address = url_protocol + url_host + selectedPage + ".php?id=" + currentIndex; }

    location.href = url_address;
}

function mDetailView(selectedPage, selectedDirectWorkIndex) {
    var url_protocol = location.protocol + "//";
    var url_host = location.host + "/gallery/";
    var url_address = url_protocol + url_host + selectedPage + ".php?id=" + selectedDirectWorkIndex;

    location.href = url_address;
}

function mWorksDetailView(selectedDirectWorkIndex) {
    var url_protocol = location.protocol + "//";
    var url_host = location.host + "/gallery/works";
    var url_address = '';

    url_address = url_protocol + url_host + ".php?id=" + currentIndex + "&work=" + selectedDirectWorkIndex;

    location.href = url_address;
}

function mPinchZoomOpen(selectedPage, selectedIndex) {
    $("body").append(
        "<div class='pinchZoom_wrap'>" +
        "<span class='close_btn' onclick='mPinchZoomClose()'></span>" +
        "<div class='content'></div>" +
        "</div>"
    );

    $(".pinchZoom_wrap .content").html("<iframe width='100%' height='100%' src='https://cheongmacworkdetail.azurewebsites.net/"+selectedPage+"/"+selectedIndex+"'></iframe>");
}

function mPinchZoomClose() {
    $(".pinchZoom_wrap").remove();
}

function mArtistsListScrollXMove(selectedPage, changeArtistIndex) {
    var xValue = 0;
    if ( selectedPage === 'artists' ) { xValue = 75; }
    if ( selectedPage === 'works' ) { xValue = 88; }

    $(".gallery.m .section.artist_list .item").removeClass('active');
    $(".gallery.m .section.artist_list .item._" + currentIndex).addClass('active');

    $('.gallery.m .artist_list').animate( { scrollLeft: changeArtistIndex * xValue }, 300);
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
