/*
 * File       : medical.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2022-10-19
 *
 * SUMMARY:
 * 00) init
 * 01) swiper slide
 * 02) varicoseVein type change
 * 03) varicoseVein selfDiagnosis
 * 04) common Q&A
 */


/* **************************************** *
 * 00) init
 * **************************************** */
const now = new Date();
const nowYear = now.getFullYear();
const nowMonth = now.getMonth() + 1;
const nowDate = now.getDate();
const week = new Array('일', '월', '화', '수', '목', '금', '토');

const INIT_LOADING_TIME = 1700;
let isLoading = true;

setTimeout(() => {
  isLoading = false;
}, INIT_LOADING_TIME);


/* **************************************** *
 * 01) swiper slide
 * **************************************** */
const nonSurgerySlide = document.querySelector('.nonSurgery');
const equipmentSlide = document.querySelector('.equipment');
const atherosclerosisSlide = document.querySelector('.atherosclerosis_slide');

/* 하지정맥류 - 비수술 치료 */
if ( nonSurgerySlide ) {
  const nonSurgery = new Swiper(".nonSurgery", {
    slidesPerView: 1.35,
    spaceBetween: 22,
    centeredSlides: true,
    grabCursor: true,
    breakpoints: {
      1140: {
        slidesPerView: 2.5,
        spaceBetween: 20,
        centeredSlides: false,
      }
    }
  });
}

/* 하지정맥류 - 청맥병원의 다른 점 */
if ( equipmentSlide ) {
  const equipment = new Swiper(".equipment", {
    slidesPerView: 1.35,
    spaceBetween: 22,
    centeredSlides: true,
    grabCursor: true,
    breakpoints: {
      1140: {
        slidesPerView: 2.5,
        spaceBetween: 20,
        centeredSlides: false,
      }
    }
  });
}

/* 혈관질환 - 동맥경화 원인 */
if ( atherosclerosisSlide ) {
  const atherosclerosis_slide = new Swiper(".atherosclerosis_slide", {
    initialSlide: 0,
    loop: false,
    allowTouchMove: true,
    grabCursor: true,
    slidesPerView: 1.3,
    spaceBetween: 12,
    breakpoints: {
      1141: {
        slidesPerView: 2.5,
      },
      1441: {
        slidesPerView: 3,
      },
    },
  });
}


/* **************************************** *
 * 02) varicoseVein type change event
 * **************************************** */
const typeSelectorObj = document.querySelectorAll('.varicoseVein button');
if ( typeSelectorObj ) {
  const typeSelectorObjAll = document.querySelectorAll('.typeSelector');
  typeSelectorObj.forEach((buttonObj) => {
    buttonObj.addEventListener('mouseenter', () => {
      // 'active' class remove
      typeSelectorObjAll.forEach((obj) => {
        obj.classList.remove('active');
      });

      // active class add
      const selectedType = buttonObj.dataset.type;
      const selectedObj = document.querySelectorAll(`.${selectedType}`);
      selectedObj.forEach((buttonObj) => {
        buttonObj.classList.add('active');
      });
    });
  });
}


/* **************************************** *
 * 03) varicoseVein selfDiagnosis
 * **************************************** */
const weatherSun = document.querySelector('.weatherSun');
const weatherCloud = document.querySelector('.weatherCloud');
const weatherRain = document.querySelector('.weatherRain');
const weatherThunder = document.querySelector('.weatherThunder');
const question = document.querySelectorAll('.selfDiagnosis button');

const weatherXVariable = 7;
const weatherYVariable = 6.2;
const weatherScaleVariable = 0.132;

const weatherSunStyle = [
  { "id": 0, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 },
  { "id": 1, "x": `${weatherXVariable * 2}%`, "y": `${weatherYVariable * 2}%`, "scale": `${1 - weatherScaleVariable}`, opacity: 1 },
  { "id": 2, "x": `${weatherXVariable * 3}%`, "y": `${weatherYVariable * 3}%`, "scale": `${1 - weatherScaleVariable * 2}`, opacity: 1 },
  { "id": 3, "x": `${weatherXVariable * 4}%`, "y": `${weatherYVariable * 4}%`, "scale": `${1 - weatherScaleVariable * 3}`, opacity: 1 },
  { "id": 4, "x": `${weatherXVariable * 3}%`, "y": `${weatherYVariable * 3}%`, "scale": `${1 - weatherScaleVariable * 4}`, opacity: 1 },
  { "id": 5, "x": `${weatherXVariable}%`, "y": `${weatherYVariable * 2}%`, "scale": `${1 - weatherScaleVariable * 6}`, opacity: 1 },
  { "id": 6, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 }, /* disappear */
  { "id": 7, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
  { "id": 8, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
  { "id": 9, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
]

const weatherCloudStyle = [
  { "id": 0, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
  { "id": 1, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
  { "id": 2, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
  { "id": 3, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 }, /* appear */
  { "id": 4, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 },
  { "id": 5, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 }, /* moveUp */
  { "id": 6, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 },
  { "id": 7, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 },
  { "id": 8, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 },
  { "id": 9, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 },
]

const weatherRainStyle = [
  { "id": 0, "x": `0%`, "y": `31%`, opacity: 0 },
  { "id": 1, "x": `0%`, "y": `31%`, opacity: 0 },
  { "id": 2, "x": `0%`, "y": `31%`, opacity: 0 },
  { "id": 3, "x": `0%`, "y": `31%`, opacity: 0 },
  { "id": 4, "x": `0%`, "y": `31%`, opacity: 0 },
  { "id": 5, "x": `0%`, "y": `31%`, opacity: 0 },
  { "id": 6, "x": `0%`, "y": `${weatherYVariable * 5}%`, opacity: 1 },
  { "id": 7, "x": `0%`, "y": `-60%`, opacity: 1 }, /* appear */
  { "id": 8, "x": `0%`, "y": `-60%`, opacity: 0 }, /* moveDown */
  { "id": 9, "x": `0%`, "y": `-60%`, opacity: 0 },
]

const weatherThunderStyle = [
  { "id": 0, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 1, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 2, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 3, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 4, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 5, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 6, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 7, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 8, "x": `0%`, "y": `${weatherYVariable * 4}%`, opacity: 1 }, /* appear */
  { "id": 9, "x": `0%`, "y": `-60%`, opacity: 1 }, /* moveDown */
]

if ( question ) {
  question.forEach((ele) => {
    ele.addEventListener('click', (e) => {
      ele.classList.toggle('selfCheck');

      const selfCheckLength = document.querySelectorAll('.selfCheck').length;

      if ( selfCheckLength === 7 ) {
        weatherRain.classList.add('active');
      } else if ( selfCheckLength === 9 ) {
        weatherThunder.classList.add('active');
      } else {
        weatherRain.classList.remove('active');
        weatherThunder.classList.remove('active');
      }

      /* sun */
      weatherSun.style.transform = `translate(calc(-50% - ${weatherSunStyle[selfCheckLength].x}), calc(-50% - ${weatherSunStyle[selfCheckLength].y})) scale(${weatherSunStyle[selfCheckLength].scale})`;
      weatherSun.style.opacity = `${weatherSunStyle[selfCheckLength].opacity}`;
      /* cloud */
      weatherCloud.style.transform = `translate(calc(-50% - ${weatherCloudStyle[selfCheckLength].x}), calc(-50% - ${weatherCloudStyle[selfCheckLength].y})) scale(${weatherCloudStyle[selfCheckLength].scale})`;
      weatherCloud.style.opacity = `${weatherCloudStyle[selfCheckLength].opacity}`;
      /* rain */
      weatherRain.style.transform = `translate(calc(-50% - ${weatherRainStyle[selfCheckLength].x}), calc(-50% - ${weatherRainStyle[selfCheckLength].y}))`;
      weatherRain.style.opacity = `${weatherRainStyle[selfCheckLength].opacity}`;
      /* thunder */
      weatherThunder.style.transform = `translate(calc(-50% - ${weatherThunderStyle[selfCheckLength].x}), calc(-50% - ${weatherThunderStyle[selfCheckLength].y}))`;
      weatherThunder.style.opacity = `${weatherThunderStyle[selfCheckLength].opacity}`;
    });
  });
}


/* **************************************** *
 * 04) common Q&A
 * **************************************** */
const timeObj = document.querySelector('span.time');
const messageArea = document.querySelector('.messageArea');

let isFirstAddition = true;


/* mobileDevice timer */
if ( timeObj ) {
  const getClock = () => {
    const date = new Date();
    let hours = String(date.getHours()).padStart(2, "0");
    if (hours > 12) { hours = hours - 12; }
    const min = String(date.getMinutes()).padStart(2, "0");
    timeObj.innerText = `${hours}:${min}`;
  }
  getClock();
  setInterval(getClock, 1000);
}


/* Q&A data setting */
const qNaLists = document.querySelectorAll('.qNaList');
if ( qNaLists && qNaData ) {
  qNaLists.forEach((qNaList) => {
    qNaData.forEach((e) => {
      const newLi = document.createElement('li');
      const newLiSpan = document.createElement('span');
      const newLip = document.createElement('p');
      newLi.setAttribute("onclick", `qMessageAdd(${e.id})`);
      newLip.innerText =  e.q;
      newLi.appendChild(newLiSpan);
      newLi.appendChild(newLip);
      qNaList.appendChild(newLi);
    });
  });
}


/* Q&A scrollDown event */
const messageBoxScrollDown = () => {
  if ( messageArea ) {
    setTimeout(() => {
      messageArea.scrollTop = document.body.scrollHeight + 4;
    }, 100);
  }
}


/* Q&A message add event */
const qMessageAdd = (index) => {

  if ( messageArea ) {

    // prevent duplicate mouse clicks
    if (isLoading) {
      return;
    }
    isLoading = true;

    // first question check
    if ( isFirstAddition ) {
      $(messageArea).append(
        `
        <div class="date">
            <div class="info">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M13.125 1.30973L9.62194 1.30974V0.437603C9.62194 0.195827 9.42616 0 9.18444 0C8.94272 0 8.74694 0.195827 8.74694 0.437603V1.30953H5.24694V0.437603C5.24694 0.195827 5.05116 0 4.80944 0C4.56772 0 4.37194 0.195827 4.37194 0.437603V1.30953H0.875C0.391781 1.30953 0 1.7014 0 2.18473V13.1248C0 13.6081 0.391781 14 0.875 14H13.125C13.6082 14 14 13.6081 14 13.1248V2.18473C14 1.7016 13.6082 1.30973 13.125 1.30973V1.30973ZM13.125 13.1248H0.875V2.18473H4.37194V2.62562C4.37194 2.86738 4.56772 3.06322 4.80944 3.06322C5.05116 3.06322 5.24694 2.86738 5.24694 2.62562V2.18495H8.74694V2.62583C8.74694 2.86761 8.94272 3.06344 9.18444 3.06344C9.42616 3.06344 9.62194 2.86761 9.62194 2.62583V2.18495H13.125V13.1248ZM10.0625 6.99856H10.9375C11.179 6.99856 11.375 6.80252 11.375 6.56096V5.68576C11.375 5.4442 11.179 5.24815 10.9375 5.24815H10.0625C9.821 5.24815 9.625 5.4442 9.625 5.68576V6.56096C9.625 6.80252 9.821 6.99856 10.0625 6.99856ZM10.0625 10.4992H10.9375C11.179 10.4992 11.375 10.3033 11.375 10.0616V9.18636C11.375 8.9448 11.179 8.74876 10.9375 8.74876H10.0625C9.821 8.74876 9.625 8.9448 9.625 9.18636V10.0616C9.625 10.3036 9.821 10.4992 10.0625 10.4992ZM7.4375 8.74876H6.5625C6.321 8.74876 6.125 8.9448 6.125 9.18636V10.0616C6.125 10.3033 6.321 10.4992 6.5625 10.4992H7.4375C7.679 10.4992 7.875 10.3033 7.875 10.0616V9.18636C7.875 8.94502 7.679 8.74876 7.4375 8.74876ZM7.4375 5.24815H6.5625C6.321 5.24815 6.125 5.4442 6.125 5.68576V6.56096C6.125 6.80252 6.321 6.99856 6.5625 6.99856H7.4375C7.679 6.99856 7.875 6.80252 7.875 6.56096V5.68576C7.875 5.44398 7.679 5.24815 7.4375 5.24815ZM3.9375 5.24815H3.0625C2.821 5.24815 2.625 5.4442 2.625 5.68576V6.56096C2.625 6.80252 2.821 6.99856 3.0625 6.99856H3.9375C4.179 6.99856 4.375 6.80252 4.375 6.56096V5.68576C4.375 5.44398 4.179 5.24815 3.9375 5.24815ZM3.9375 8.74876H3.0625C2.821 8.74876 2.625 8.9448 2.625 9.18636V10.0616C2.625 10.3033 2.821 10.4992 3.0625 10.4992H3.9375C4.179 10.4992 4.375 10.3033 4.375 10.0616V9.18636C4.375 8.94502 4.179 8.74876 3.9375 8.74876Z" fill="white"/></svg>
                <span>${nowYear}년 ${nowMonth}월 ${nowDate}일 ${week[now.getDay()]}요일</span>
            </div>
        </div>
        `
      );
    }

    try {
      // add question
      $(messageArea).append(
        `
        <div class="message q">
            <div class="thumbnail"></div>
            <div class="item">
                <div class="txt">
                    <div class="answer"><span>${qNaData[index].q}</span></div>
                </div>
            </div>
        </div>
        `
      );

      // move to added question height
      messageBoxScrollDown();

      // add answer spinner
      setTimeout(() => {
        $(messageArea).append(
          `
          <div class="message a">
              <div class="thumbnail"></div>
              <div class="item">
                  <span class="name">청맥병원</span>
                  <div class="txt lastItem">
                      <div class="spinner"><span></span><span></span><span></span></div>
                  </div>
              </div>
          </div>
          `
        );

        // move to added question height
        messageBoxScrollDown();
      }, 600);

      // replace spinners with answers
      setTimeout(() => {
        $('.message .spinner').remove();
        $('.message .lastItem').append(
          `<div class="answer"><span>${qNaData[index].a}</span></div>`
        );
      }, 2000);

      // .lastITem class remove & preparing for additional question events
      setTimeout(()=> {
        const lastItem = document.querySelector('.lastItem');
        lastItem.classList.remove('lastItem');

        messageBoxScrollDown();

        isFirstAddition = false;
        isLoading = false;
      }, 2010)
    } catch (e) {
      console.error(e);
    }

  }

}


/* Q&A scroll event */
const qNa = document.querySelector('.qNa');
if ( qNa ) {
  window.addEventListener('scroll', () => {
    const windowYValue = window.scrollY;
    const qNaYValue = window.pageYOffset + qNa.getBoundingClientRect().top;

    if ( windowYValue + 460 > qNaYValue ) {
      setTimeout(() => {
        $('.initAnswer').addClass('view');
        $('.spinner.init').remove();
      }, INIT_LOADING_TIME);
    }
  });
}
