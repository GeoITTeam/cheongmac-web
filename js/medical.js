$(document).ready(function () {
  const atherosclerosis_slide = new Swiper(".atherosclerosis_slide", {
    initialSlide: 0,
    loop: false,
    allowTouchMove: true,
    grabCursor: true,
    breakpoints: {
      1141: {
        slidesPerView: 2.5,
      },
      1441: {
        slidesPerView: 3,
      },
    },
  });
});
