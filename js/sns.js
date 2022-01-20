/*
 * File       : sns.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2022-01-19
 *
 * SUMMARY:
 * 01) ON READY
 * 02) MOUSE EVENT (PC)
 * 03) FUNCTION
 */


/* **************************************** *
 * 01) ON READY
 * **************************************** */

$(window).load(function() {
  /* PC */
  $('.pc_layout .title').addClass('active');
  setTimeout(function () {
    $('.pc_layout .item.youtube').addClass('active');
  }, 600);
  setTimeout(function () {
    $('.pc_layout .item.instagram').addClass('active');
  }, 1200);
  setTimeout(function () {
    $('.pc_layout .item.blog').addClass('active');
  }, 1800);

  /* MOBILE */
  setTimeout(function () {
    $('.m_layout .title').addClass('active');
    $('.m_layout .item').addClass('active');
  }, 600);
});


/* **************************************** *
 * 02) MOUSE EVENT (PC)
 * **************************************** */

/* mouse hover event */
$('.pc_layout .item').mouseenter(function () {
  let sns_type = $(this).attr('sns_type');
  let setTitle = '';
  let setSubject = '';
  let colorCode = '';

  if ( sns_type === 'instagram' ) {
    setTitle = '한 손에 즐겨보는';
    setSubject = '청맥 인스타';
    colorCode = '#F6BC24'
  } else if ( sns_type === 'youtube' ) {
    setTitle = '한 눈에 확인하는';
    setSubject = '청맥 유튜브';
    colorCode = '#E6291E'
  } else if ( sns_type === 'blog' ) {
    setTitle = '한 번에 이해하는';
    setSubject = '청맥 블로그';
    colorCode = '#09C65B'
  }

  // reset
  $('#setTitle').text('');
  $('#setSubject').text('').css('color', colorCode);
  $('.pc_layout .item').removeClass('active');

  // setting
  $('#setTitle').text(setTitle);
  $('#setSubject').text(setSubject);
  $('.pc_layout .item.'+sns_type).addClass('active');
});

/* mouse leave event */
$('.pc_layout .item').mouseleave(function () {
  // reset
  $('#setTitle').text('새롭게 그려내는');
  $('#setSubject').text('').css('color', '#111111');
  $('#setSubject').append('청맥병원 <span class="light red">S</span><span class="light yellow">N</span><span class="light green">S</span>');
  $('.pc_layout .item').addClass('active');
});


/* **************************************** *
 * 03) FUNCTION
 * **************************************** */

function sns_view(selectedItem) {
  let sns_link = '';
  if ( selectedItem === 'instagram' ) {
    sns_link = 'https://www.instagram.com/yeshazi_cheongmac/';
  }
  if ( selectedItem === 'youtube' ) {
    sns_link = 'https://www.youtube.com/channel/UCGNtVzTi0VM4T_fOrXstv8w';
  }
  if ( selectedItem === 'blog' ) {
    sns_link = 'https://blog.naver.com/yeshazi';
  }

  location.href = sns_link;
}
