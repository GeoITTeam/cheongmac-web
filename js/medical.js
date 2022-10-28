/*
 * File       : medical.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2022-10-26
 *
 * SUMMARY:
 * 01) init
 * 02) global main title width (desktop only)
 * 03) varicoseVein type change
 * 04) varicoseVein cause width (desktop only)
 * 05) varicoseVein treatment tab change
 * 06) varicoseVein selfDiagnosis
 * 07) vascularDisease tab change
 * 08) common Q&A
 * 09) swiper slide
 */


/* **************************************** *
 * 01) init
 * **************************************** */
/* device width */
const deviceWidth = window.innerWidth;

/* path 체크 및 Q&A data set */
let path = window.location.pathname;
path = path.split('.')[0].slice(-2);

let qNaData = '';
if ( path === "02" ) {
  qNaData = [
    {
      "id": 0,
      "q": "하지정맥류 수술을 꼭 해야 하나요?",
      "a": "하지정맥류는 한 번 발생하면 자연적으로 낫지 않는 진행성 질환입니다.\n\n따라서 보존적 치료만으로도 충분한 초기 단계가 아니라면 증상을 조절하거나 질환의 진행을 늦추기 어렵습니다.\n\n정맥 내 혈액 역류가 0.5초 이상 지속되거나 합병증이 동반된 경우에는 적극적인 시술 및 수술을 통한 근본 치료가 필요합니다."
    },
    {
      "id": 1,
      "q": "재발이 잘 되나요?",
      "a": "많은 분들이 ‘하지정맥류는 재발이 잘 되는 질병‘이라고 오해합니다.\n\n하지만 문제가 되는 근본 혈관을 충분히 치료했다면 하지정맥류는 거의 재발하지 않습니다.\n\n전 세계적으로 하지정맥류 수술 후 재발률은 약 5% 정도로 보고되기 때문에 대부분 재발되지 않는다고 생각하셔도 됩니다.\n\n그럼에도 ‘치료 후 하지정맥류가 재발했다’라고 말하는 것은 당시 치료 기관에서 정확한 진단이 이뤄지지 않아 문제 혈관이 아닌 육안으로 보이는 혈관만을 일부 치료하는 등 치료 과정에서의 문제가 있었기 때문이라 생각합니다.\n\n그래서 증상은 그대로 남아있고 시간이 지나면서 다시 재발한 것처럼 보이는 것입니다."
    },
    {
      "id": 2,
      "q": "초기증상은 어떤 것이 있나요?",
      "a": "하지정맥류가 있는 경우 나타나는 증상은 매우 다양합니다.\n\n사람에 따라 느끼는 증상도 다르고 전형적인 증상부터 그렇지 않은 것까지 있기 때문입니다.\n\n많은 분들이 호소하는 대표적인 하지정맥류 초기 증상은 다리 부종/통증/무거움/저림/쥐(경련) 등이 있습니다.\n\n이런 증상이 반복적으로 나타난다면 혈관 초음파 검사를 통해 진단을 받아보고 적절한 치료를 하는 것이 좋습니다."
    },
    {
      "id": 3,
      "q": "합병증에는 어떤 것이 있나요?",
      "a": "하지정맥류는 한 번 생기면 자연적으로 낫지 않는 진행성 질환이자 만성질환입니다.\n\n하지만 환자들이 느끼는 증상은 없거나 경미한 수준이어서 초기 신호를 놓치거나 하지정맥류가 아닌 다른 질환으로 착각해 치료 시기가 늦어지는 경우가 있습니다.\n\n이렇게 질환 발생 후 방치하게 되면 피부색 변화, 피부 궤양, 피부 괴사, 혈전증 등 다양한 합병증을 유발하게 됩니다."
    },
    {
      "id": 4,
      "q": "수술 후 회복은 얼마나 걸리나요?",
      "a": "수술 후 회복은 개인마다 차이가 있으며 치료 방법에 따라 퇴원 시기도 달라집니다.\n\n수술 후 바로 움직이는 것도 가능하며 당일 퇴원도 할 수 있습니다.\n\n가볍게 걷기는 물론 출근도 가능하며 무리하지 않는 선에서 일상생활을 하시면 됩니다.\n\n간단한 샤워는 수술 다음날부터 할 수 있고 목욕이나 반신욕 등은 멍이 사라진 후에 가능합니다.\n\n수술 당일에는 압박 스타킹을 신고 주무셔야 하고 다음날부터는 아침에 착용해 일상생활을 해주시면 됩니다."
    }
  ];
}

if ( path === "03" ) {
  qNaData = [
    {
      "id": 0,
      "q": "증상이 가끔있는데 방문해서 검사해야할까요?",
      "a": "하지정맥류 증상이 경미하고 초기단계때에는 증상을 완화하고 진행속도를 늦춰주는 보존적 치료만으로 충분할 수 있습니다.\n\n생활습관의 교정을 바탕으로 필요시 의료용 압박스타킹이나 비니페라 계통의 정맥작용 약물을 복용해주는게 도움이 됩니다.\n\n하지만 이런 치료 만으로 증상을 조절할 수 없거나 진행을 늦추지 못하는 경우,\n합병증이 동반된 경우에서는 반드시 적극적인 시술 및 수술을 통한 근본치료가 필요합니다."
    },
    {
      "id": 1,
      "q": "투석받는 병원을 바꿔도 되나요?",
      "a": "하지정맥류는 질병 명 때문에 단순 다리에 국한된 질환이라 오인될 수 있지만,\n혈액의 흐름에 따라 몸 전체와 연결되어 있는 전신순환의 혈관 질환입니다.\n\n여러 원인에 의해 다리에서 혈액이 역류해 정체가 되면, 다리의 부종, 무거움, 피로감, 저림, 야간 경련, 통증, 가려움 등의 증상이 생깁니다.\n\n단순 눈에 보이는 미용상의 문제로 잘못 인식하여 방치를 하게 되면 정맥 순환시스템이 무너지면서,\n피부습진 등이 발생하고 나아가 만성 정맥부전증이 생기고 이로 인한 피부 괴사, 궤양, 혈전발생으로 인한 혈관염, 심부정맥 혈전증 등의 심각한 합병증을 유발 할 수 있습니다. \n\n의심이 되면 조기에 진단하고 적절한 치료를 통한 예방하는 것만이 다른 합병증을 막을 수 있는 유일한 방법입니다."
    },
    {
      "id": 2,
      "q": "치료 후 재발할 수도 있나요?",
      "a": "‘하지정맥류는 재발을 잘한다…’라고 환자 및 보호자들이 오해를 많이 하고 있는 부분이 있습니다.\n\n이러한 가장 큰 이유는 많은 클리닉 들에서 근본혈관을 치료하지 않고, 도드라지고, 육안적으로 보이는 혈관만을 일부 치료하거나 근본혈관의 치료가 충분하지 않았기 때문이라 생각됩니다.\n\n그렇기 때문에 증상은 그대로 남아있고, 시간이 지나면서 혈관이 다시 도드라져 재발한 것처럼 보이는 것입니다."
    },
    {
      "id": 3,
      "q": "검사 비용은 어떻게 되나요?",
      "a": "눈에 보이지 않더라도 초음파 검사 시 혈액 역류가 있는 경우, 잠복성 하지정맥류라고 명칭하기도 합니다.\n\n눈에 보이고 도드라져 있는 혈관(흔히 손등이나 발등에서 많이 관찰됩니다.)이라도 초음파 검사상 역류가 없는 경우가 있고, 눈에 보이지 않더라도 초음파 검사상 혈액의 역류가 관찰되는 경우가 있습니다.\n\n‘눈에 보이는 것이 다가 아닙니다.’ 이를 꼭 명심해야 합니다.\n\n하지정맥류 진단은 육안적으로, 증상만으로 진단을 받으면 안 되고, 반드시 전문가의 진료 와 정확한 초음파 검사를 통한 진단을 받아야 합니다."
    }
  ];
}

/* 하지정맥류 - 청맥병원의 다른 점 data setting */
const DifferenceOfCheongmacData = [
  {
    "id": 0,
    "title": "전문의 책임 진료",
    "desc": "청맥은, 전문의가 상담에서 치료까지 직접 책임집니다."
  },
  {
    "id": 1,
    "title": "정확한 초음파 진단",
    "desc": "혈관 초음파 검사 후 하지정맥류 진단을 내립니다."
  },
  {
    "id": 2,
    "title": "마취과 전문의 상주",
    "desc": "모든 수술 과정에 마취과 전문의가 상주로 안전한 수술을 책임집니다."
  },
  {
    "id": 3,
    "title": "첨단 진단 장비",
    "desc": "첨단 특수 장비의 검사결과로 정밀한 진단부터 안전한 치료까지 보장합니다."
  },
  {
    "id": 4,
    "title": "교육하는 병원",
    "desc": "꾸준히 학회에 참여하고, 다양한 케이스를 공유하며 의사 양성을 위한 무료 연수를 진행하고 있습니다."
  },
]

const DifferenceOfCheongmacItemLength = $('.differenceOfCheongmac .m_layout .item').length;
if ( DifferenceOfCheongmacItemLength ) {
  DifferenceOfCheongmacData.forEach((_, index) => {
    $(`.differenceOfCheongmac .item._${index} h1`).text(DifferenceOfCheongmacData[index].title);
    $(`.differenceOfCheongmac .item._${index} p`).text(DifferenceOfCheongmacData[index].desc);
  })
}

/* 혈관질환 - 정밀검사장비 data setting */
const medicalTreatmentData = [
  {
    "id": 0,
    "title": "보존적 치료",
    "slideTitle": "보존적 치료",
    "desc": "수술을 할 수 없거나, 수술을 원치 않는 경우 등 적극적 치료가 어려운 경우에 시행하거나 다른 치료법에 보조적으로 시행합니다.",
    "imgName": "02_treatmentVenousCirculation",
    "modalName": "modalVenousCirculation"
  },
  {
    "id": 1,
    "title": "발 거 술",
    "slideTitle": "발거술(스트리핑)",
    "desc": "가장 근본적인 치료법으로 병든 혈관을 수술적 방법을 통해 몸 밖으로 제거하는 방법으로 혈관이 심하게 울퉁불퉁하거나 혈전이 있어 혈관 레이저 및 수술이 부적합한 경우에 시행됩니다.",
    "imgName": "02_treatmentExtraction",
    "modalName": "modalExtraction"
  },
  {
    "id": 2,
    "title": "레 이 져",
    "slideTitle": "레이져",
    "desc": "혈관 전용 레이저를 이용하며 500~1000℃의 강한 열에너지로 문제 혈관을 폐쇄합니다. 발거술에 비해 통증과 흉터, 멍 등이 적지만 열을 이용하기에 화상, 신경 손상 등이 발생할 수 있습니다.",
    "imgName": "02_treatmentLaserTreatment",
    "modalName": "modalLaserTreatment"
  },
  {
    "id": 3,
    "title": "고 주 파",
    "slideTitle": "고주파",
    "desc": "고주파 카테터를 문제 혈관에 삽입한 후 120℃ 열에너지로 혈관 손상 및 섬유화 반응을 유도해 폐쇄하는 방식입니다. 레이저에 비해 낮은 온도로 통증과 회복 측면에서 좋으나 섬유화로 인한 밴드 형성 등의 단점이 있습니다.",
    "imgName": "02_treatmentHighFrequency",
    "modalName": "modalHighFrequency"
  },
  {
    "id": 4,
    "title": "복합치료",
    "slideTitle": "복합치료",
    "desc": "복합치료설명",
    "imgName": "02_treatmentLifeStyle",
    "modalName": "modalLifeStyle"
  },
  {
    "id": 5,
    "title": "클라리베인",
    "slideTitle": "클라리베인",
    "desc": "혈관 내벽에 물리적인 자극을 주면서 소듐 테트라 데실 셀페이트 약물을 주입하는 방법으로 혈관에 회전식 카테터를 삽입하여 자극을 주고, 경화제를 이용해 혈관을 폐쇄하는 치료법 입니다.",
    "imgName": "02_treatmentClarivein",
    "modalName": "modalClarivein"
  },
  {
    "id": 6,
    "title": "베 나 실",
    "slideTitle": "베나실",
    "desc": "혈관 내 생체접착제(시아노아크릴레이트)를 도포한 후 늘어난 혈관을 접착해 폐쇄하는 치료법입니다. 열 손상과 물리적 손상이 없으며 기존 방법에 비해 통증이 적으나 생체접착제 성분에 대한 알레르기 반응이 있을 수 있습니다.",
    "imgName": "02_treatmentVenaSeal",
    "modalName": "modalVenaSeal"
  },

  {
    "id": 7,
    "title": "경화요법",
    "slideTitle": "경화요법",
    "desc": "경화요법설명",
    "imgName": "02_treatmentVenousCirculation",
    "modalName": "modalTemp"
  },
];

// slide data append
const medicalTreatmentSlideTab = document.querySelector('.medicalTreatment .slideTab');
const medicalTreatmentSlideWrapper = document.querySelector('.medicalTreatmentSlide .swiper-wrapper');

if ( medicalTreatmentSlideTab && medicalTreatmentSlideWrapper ) {
  medicalTreatmentData.forEach((data, index) => {
    // slideTab
    $(medicalTreatmentSlideTab).append(`<button class="_${index} ${index === 0 ? 'active' : ''}" onclick="tabSelect(${index})">${data.title}</button>`);

    // swiper slide
    $(medicalTreatmentSlideWrapper).append(
      `
      <div class="swiper-slide item" onclick="modalOpen('${data.modalName}')">
          <img src="https://cheongmac.blob.core.windows.net/medical/${data.imgName}.png" alt="${data.imgName}" />
          <h1>${data.slideTitle}</h1>
          <p>${data.desc}</p>
      </div>
      `
    );
  });

  // dummy
  $(medicalTreatmentSlideWrapper).append(`<div class="swiper-slide item"></div>`);
  $(medicalTreatmentSlideWrapper).append(`<div class="swiper-slide item"></div>`);
}


const vascularDiseaseData = [
  {
    "id": 0,
    "title": "혈관 3D CT",
    "desc": "미세혈관 질환을 5분 내에 찾아내어 검진 시간과 부담을 줄이고, 정확도가 높아 신체활동이 힘든 질병을 지닌 환자분도 가능한 검사",
    "imgName": "https://cheongmac.blob.core.windows.net/medical/03_vascularDiseaseCT.png",
    "modalName": "modalBlood3dCT"
  },
  {
    "id": 1,
    "title": "경동맥 초음파",
    "desc": "- --",
    "imgName": "https://cheongmac.blob.core.windows.net/medical/03_vascularDiseaseUltrasound.png",
    "modalName": "modalCarotidDoppler"
  },
  {
    "id": 2,
    "title": "안지오 시스템",
    "desc": "-- -",
    "imgName": "https://cheongmac.blob.core.windows.net/medical/03_vascularDiseaseEquipment.png",
    "modalName": "modalAngioplasty"
  },
];

const vascularDisease = document.querySelector('.vascularDisease .vascularDiseaseDetail');
const vascularDiseaseTab = document.querySelector('.vascularDisease .tab');
const vascularDiseaseDetailPC = document.querySelector('.vascularDisease .pc_layout .vascularDiseaseDetail');
const vascularDiseaseDetailMobileSlide = document.querySelector('.vascularDisease .m_layout .vascularDiseaseDetailMobile');
if ( vascularDisease ) {
  // tab append
  if ( vascularDiseaseTab ) {
    vascularDiseaseData.forEach((data, index) => {
      $(vascularDiseaseTab).append(`<button class="_${index} ${index === 0 ? 'active' : ''}" onclick="vascularDiseaseTabChange(${index})">${data.title}</button>`)
    })
  }
  // desktop data append
  if ( vascularDiseaseDetailPC ) {
    vascularDiseaseData.forEach((data, index) => {
      $(vascularDiseaseDetailPC).append(
        `
                    <div class="item _${index} ${index === 0 ? 'active' : ''}" onclick="modalOpen('${data.modalName}')">
                        <img src="${data.imgName}" alt="${data.imgName}" />
                        <div class="blend"></div>
                        <button>
                            자세히보기
                            <span>
                                <svg width="26" height="13" viewBox="0 0 26 13" fill="none">
                                    <path d="M19.3525 0.853027L24.9996 6.50009L19.3525 12.1471" stroke="white" stroke-linecap="round"/>
                                    <path d="M25 6.5H1" stroke="white" stroke-linecap="round"/>
                                </svg>
                            </span>
                        </button>
                    </div>
                    `
      )
    })
  }

  // mobile slide data append
  if ( vascularDiseaseDetailMobileSlide ) {
    vascularDiseaseData.forEach((data) => {
      $('.vascularDisease .m_layout .vascularDiseaseDetailMobile .swiper-wrapper').append(
        `
                    <div class="swiper-slide" onclick="modalOpen('${data.modalName}')">
                        <img class="causeImage" src="${data.imgName}" alt="${data.imgName}">
                        <div class="blend"></div>
                        <button>자세히보기</button>
                    </div>
                    `
      )
    })
  }
}


/* date 계산 */
const now = new Date();
const nowYear = now.getFullYear();
const nowMonth = now.getMonth() + 1;
const nowDate = now.getDate();
const week = new Array('일', '월', '화', '수', '목', '금', '토');

/* loading */
const INIT_LOADING_TIME = 1700;
let isLoading = true;
setTimeout(() => {
  isLoading = false;
}, INIT_LOADING_TIME);


/* **************************************** *
 * 02) global main title width (desktop only)
 * **************************************** */
const mainTitle = document.querySelectorAll('.medicalField .mainTitle h1');
if ( mainTitle && deviceWidth > 1140 ) {
  let width_array = $(mainTitle).map(function () {
    return $(this).width();
  }).get();

  let max_width = Math.max.apply(Math, width_array);
  $(mainTitle).width(max_width);
}


/* **************************************** *
 * 03) varicoseVein type change event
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
 * 04) varicoseVein cause width (desktop only)
 * **************************************** */
const cause = document.querySelectorAll('.mainCause .item');
if ( cause && deviceWidth > 1140 ) {
  let width_array = $(cause).map(function () {
    return $(this).width();
  }).get();

  let max_width = Math.max.apply(Math, width_array);
  $(cause).width(max_width);
}


/* **************************************** *
 * 05) varicoseVein treatment tab change
 * **************************************** */
const tabSelect = (selectedIndex) => {
  // tab change
  $('.medicalTreatment .slideTab button').removeClass('active');
  $(`.medicalTreatment ._${selectedIndex}`).addClass('active');

  // active slide change
  const medicalTreatmentSwiper = document.querySelector('.medicalTreatmentSlide').swiper;
  medicalTreatmentSwiper.slideTo(selectedIndex, 400);
}


/* **************************************** *
 * 06) varicoseVein selfDiagnosis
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
 * 07) vascularDisease tab change
 * **************************************** */
const vascularDiseaseTabChange = (selectedIndex) => {
  // tab change
  $('.vascularDisease .active').removeClass('active');
  $(`.vascularDisease ._${selectedIndex}`).addClass('active');
  $('.vascularDiseaseTitle h1').text(vascularDiseaseData[selectedIndex].title);
  $('.vascularDiseaseTitle p').text(vascularDiseaseData[selectedIndex].desc);

  // active slide change
  const vascularDiseaseDetailMobileSwiper = document.querySelector('.vascularDiseaseDetailMobile').swiper;
  vascularDiseaseDetailMobileSwiper.slideTo(selectedIndex, 400);
}


/* **************************************** *
 * 08) common Q&A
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


/* **************************************** *
 * 09) swiper slide
 * **************************************** */
const equipmentSlide = document.querySelector('.equipment');
const atherosclerosisSlide = document.querySelector('.atherosclerosis_slide');
const medicalTreatmentSlide = document.querySelector('.medicalTreatmentSlide');

/* 하지정맥류 - 하지정맥류 치료법 */
if ( medicalTreatmentSlide ) {
  const medicalTreatmentSwiper = new Swiper(medicalTreatmentSlide, {
    slidesPerView: 1.35,
    spaceBetween: 22,
    grabCursor: true,
    breakpoints: {
      1140: {
        slidesPerView: 2.8,
        spaceBetween: 10,
      }
    },
    on: {
      activeIndexChange: function () {
        const realIndex = this.realIndex;
        if ( medicalTreatmentData.length < realIndex + 1 ) {
          setTimeout(() => {
            this.slideTo(0, 400);
          }, 10)
        }
        tabSelect(realIndex);
      },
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

/* 혈관질환 - 정밀검사장비 */
if ( vascularDiseaseDetailMobileSlide ) {
  const vascularDiseaseDetailMobile = new Swiper(".vascularDiseaseDetailMobile", {
    slidesPerView: 1.1,
    spaceBetween: 8,
    grabCursor: true,
    on: {
      activeIndexChange: function () {
        const realIndex = this.realIndex;
        vascularDiseaseTabChange(realIndex);
      },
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
