/*
 * File       : medical.js
 * Author     : SMART GEO
 * Guideline  : -
 * Update : 2022-11-01
 *
 * SUMMARY:
 * 01) init
 * 02) "하지정맥류 - 하지정맥류란?" 하지정맥류의 진행 부분 최초 로딩 시 모션
 * 03) "하지정맥류 - 하지정맥류의 원인" 랜덤 이미지
 * 04) "하지정맥류 - 하지정맥류의 원인" 모바일에서 첫 번째 아이템 left 값 부여
 * 05) "하지정맥류 - 하지정맥류 진단" addition 부분 최초 로딩 시 모션
 * 06) "하지정맥류 - 하지정맥류 치료법" 탭 이벤트
 * 07) "하지정맥류 - 하지정맥류 자가 진단" 이벤트
 * 08) "혈관질환 - 청맥 원데이 치료" setInterval + item hover 이벤트
 * 09) "공통" Q&A 체크 이벤트
 * 10) swiper slide
 */


/* **************************************** *
 * 01) init
 * **************************************** */

/* body background change */
document.body.style.backgroundColor = "#F1F2F6";

/* device width */
const deviceWidth = window.innerWidth;

/* path 체크 및 Q&A data set */
let path = window.location.pathname;
path = path.split('.')[0].slice(-2);

let qNaData = '';
if ( path === "02" ) { // 하지정맥류
  qNaData = [
    {
      "id": 0,
      "q": "1. 하지정맥류 수술을 꼭 해야 하나요?",
      "a": "하지정맥류는 한 번 발생하면 자연적으로 낫지 않는 진행성 질환입니다.\n\n따라서 보존적 치료만으로도 충분한 초기 단계가 아니라면 증상을 조절하거나 질환의 진행을 늦추기 어렵습니다.\n\n정맥 내 혈액 역류가 0.5초 이상 지속되거나 합병증이 동반된 경우에는 적극적인 시술 및 수술을 통한 근본 치료가 필요합니다."
    },
    {
      "id": 1,
      "q": "2. 재발이 잘 되나요?",
      "a": "많은 분들이 ‘하지정맥류는 재발이 잘 되는 질병‘이라고 오해합니다.\n\n하지만 문제가 되는 근본 혈관을 충분히 치료했다면 하지정맥류는 거의 재발하지 않습니다.\n\n전 세계적으로 하지정맥류 수술 후 재발률은 약 5% 정도로 보고되기 때문에 대부분 재발되지 않는다고 생각하셔도 됩니다.\n\n그럼에도 ‘치료 후 하지정맥류가 재발했다’라고 말하는 것은 당시 치료 기관에서 정확한 진단이 이뤄지지 않아 문제 혈관이 아닌 육안으로 보이는 혈관만을 일부 치료하는 등 치료 과정에서의 문제가 있었기 때문이라 생각합니다.\n\n그래서 증상은 그대로 남아있고 시간이 지나면서 다시 재발한 것처럼 보이는 것입니다."
    },
    {
      "id": 2,
      "q": "3. 초기증상은 어떤 것이 있나요?",
      "a": "하지정맥류가 있는 경우 나타나는 증상은 매우 다양합니다.\n\n사람에 따라 느끼는 증상도 다르고 전형적인 증상부터 그렇지 않은 것까지 있기 때문입니다.\n\n많은 분들이 호소하는 대표적인 하지정맥류 초기 증상은 다리 부종/통증/무거움/저림/쥐(경련) 등이 있습니다.\n\n이런 증상이 반복적으로 나타난다면 혈관 초음파 검사를 통해 진단을 받아보고 적절한 치료를 하는 것이 좋습니다."
    },
    {
      "id": 3,
      "q": "4. 합병증에는 어떤 것이 있나요?",
      "a": "하지정맥류는 한 번 생기면 자연적으로 낫지 않는 진행성 질환이자 만성질환입니다.\n\n하지만 환자들이 느끼는 증상은 없거나 경미한 수준이어서 초기 신호를 놓치거나 하지정맥류가 아닌 다른 질환으로 착각해 치료 시기가 늦어지는 경우가 있습니다.\n\n이렇게 질환 발생 후 방치하게 되면 피부색 변화, 피부 궤양, 피부 괴사, 혈전증 등 다양한 합병증을 유발하게 됩니다."
    },
    {
      "id": 4,
      "q": "5. 수술 후 회복은 얼마나 걸리나요?",
      "a": "회복 속도에는 개인차가 있으며, 수술 후 담당 의료진이 환자의 상태와 회복 경과를 확인한 뒤 입원 필요성과 퇴원 시점을 결정합니다.\n\n다음날 부터 일상 생활이 가능하며 무거운 물건을 들거나 복압을 주는 행동은 피합니다.\n\n수영이나 걷기와 같은 가벼운 운동은 일주일 뒤 부터 가능합니다.\n\n간단한 샤워는 수술 다음날부터 할 수 있고 찜질방, 사우나, 목욕탕, 반신욕은 한달간 삼가합니다.\n\n수술 당일에는 압박 스타킹을 신고 주무셔야 하고 다음날부터는 아침에 착용해 8시간을 권장 합니다."
    }
  ];
}

if ( path === "04" ) { // 동맥 혈관
  qNaData = [
    {
      "id": 0,
      "q": "1. 흡연과 음주 중에 어떤 것이 더 위험한가요?",
      "a": "흡연은 혈관과 직접적인 관계가 있습니다.\n질병이 있을 경우 무조건적인 금연을 권유합니다."
    },
    {
      "id": 1,
      "q": "2. 척추디스크 증상과 어떻게 구분할 수 있나요?",
      "a": "걸을 때 지팡이나 카트에 기대어 걸었을 때 증상 호전이 있을 경우 척추 관련 증상일 수 있습니다.\n혈관성 파행은 자세와 관계없이 걸었을 때 통증이 심해집니다."
    },
    {
      "id": 2,
      "q": "3. 시술 후 일상생활은 언제부터 가능한가요?",
      "a": "시술 후 다음날 바로 일상생활이 가능합니다."
    },
    {
      "id": 3,
      "q": "4. 시술 후 약을 언제까지 복용해야 하나요?",
      "a": "풍선 성형술 또는 스텐트 삽입술 후에 혈관의 개통을 유지하기 위해 항혈전제를 장기간 복용해야 합니다."
    },
  ];
}

if ( path === "05" ) { // 투석혈관
  qNaData = [
    {
      "id": 0,
      "q": "1. 투석혈관은 왜 좁아지고 막히는 건가요?",
      "a": "원인은 다양하지만 우선 반복된 천자에 의한 혈관 손상과 혈류 역학적 손상에 의하여 발생할 수 있습니다."
    },
    {
      "id": 1,
      "q": "2. 시술, 수술은 아픈가요?",
      "a": "마취할 때 통증이 있고 풍선 성형 할 때 통증이 발생 합니다.\n혈관의 변성 정도에 따라 적절한 통증을 조절 하면서 치료 하기 때문에 약간 아픈 정도 입니다."
    },
    {
      "id": 2,
      "q": "3. 온찜질, 냉찜질이 도움이 되나요?",
      "a": "과학적으로 입증된 것은 없습니다.\n하지만 지혈을 위해서는 냉찜질이 좋고요.\n혈관 확장을 위해서는 온찜질이 좋습니다.\n상황에 따라 찜질을 하시기 바랍니다."
    },
    {
      "id": 3,
      "q": "4. 운동은 어떻게 하면 좋은가요?",
      "a": "손, 위팔, 아래팔을 전체 사용하는 운동을 권장합니다. 아래 유튜브를 참고하시면 좋을 것 같습니다.\n\nhttps://youtu.be/Lm37EFcg9Iw?feature=shared"
    },
  ];
}

if ( path === "06" ) { // 대사질환
  qNaData = [
    {
      "id": 0,
      "q": "1. 순환과 비만, 무슨 관련이 있나요?",
      "a": "순환이 잘되지 않으면 대사가 원활하지 못해 에너지 사용이 어려워집니다. 즉, 잉여 에너지가 발생해 몸 구석구석에 지방의 형태로 쌓이게 되는 것이죠. 또 순환 장애로 체내 수분 배출도 어렵게 만들어 부종을 유발합니다. 이로 인해 체온 저하, 신장 배설 기능 약화 등에도 영향을 미칩니다. 결론적으로 기초대사량을 낮아지게 하여 대사비만까지 초래할 수 있습니다. 대사비만은 식단과 운동으로 큰 변화를 만들어내기 어렵습니다. 오히려 신체의 부담만 키우게 됩니다. 따라서 대사비만은 순환 체계를 바로잡는 것부터 시작해야 합니다. 올바른 혈액 순환으로 체중 감량은 물론 건강도 지킬 수 있습니다."
    },
    {
      "id": 1,
      "q": "2. 왜 혈관병원에서 치료해야 하나요?",
      "a": "하지정맥류의 원인 중 하나인 비만. 청맥병원은 오랜 시간 여러 혈관 질환 환자분들을 만나고 치료하는 과정에서 혈액순환 능력이 부족한 환자에게서 비만 환자가 많음을 알고 상관관계를 파악하고 이를 연구했습니다. 그리고 환자분들께 도움을 드리기 위해 다방면으로 노력을 기울였습니다. 혈액순환 능력이 부족한 환자에게 필요한 것이 무엇이고 어떤 요소가 비만으로 이어지는지 잘 알고 있습니다. 대사비만은 물론, 전신 건강에 영향을 미치는 혈액순환! 청맥은 순환을 고려하여 오래 유지할 수 있는 체중 감량 방법을 개인 맞춤형으로 제공합니다."
    },
    {
      "id": 2,
      "q": "3. 순환장애 의심 증상은 무엇인가요?",
      "a": "대표적인 의심 증상이 손발이 차가운 것입니다. 신체의 말단까지 혈액이 도달하지 못해 나타나는 증상이죠. 부종과 찌릿찌릿한 통증, 피부 가려움, 머리카락이나 다리털 빠짐, 손톱 부러짐 등도 순환장애로 인해 발생할 수 있습니다. 이 밖에 산소 부족에 의한 만성 피로, 우울감, 식욕 부진, 소화 장애 등도 나타날 수 있습니다."
    },
    {
      "id": 3,
      "q": "4. 약물이나 주사 치료가 위험하진 않나요?",
      "a": "청맥병원은 향정신성 의약품을 처방하지 않습니다. 또한 약물 내성과 부작용이 커질 수 있는 단일 약물 치료가 아니라 환자의 상태를 고려하여 약물과 수액 등을 처방합니다. 이를 통해 체지방 감소와 신체 균형을 찾을 수 있게 도와드립니다. 치료 이후에도 스스로의 힘으로 지속·유지할 수 있는 체중 감량 프로그램을 진행하고 있습니다."
    },
  ];
}


/* 하지정맥류 - 청맥병원의 다른 점 data setting */
const DifferenceOfCheongmacData = [
  {
    "id": 0,
    "title": "전문의 책임 진료",
    "desc": "청맥은 4인의 외과 전문의가 환자 상담부터 치료까지 책임집니다."
  },
  {
    "id": 1,
    "title": "정확한 초음파 진단",
    "desc": "기본인 혈관 초음파 검사 후 환자에게 필요한 치료만 진행합니다."
  },
  {
    "id": 2,
    "title": "첨단 진단 장비",
    "desc": "대학병원급 첨단 특수 진단 장비를 통해 정밀한 진단과 분석이 가능합니다."
  },
  {
    "id": 3,
    "title": "마취과, 영상의학과 전문의 상주",
    "desc": "각 분야별 전문의 체제로 환자에게 안전한 치료를 책임집니다."
  },
  {
    "id": 4,
    "title": "교육하는 병원",
    "desc": "매년 학회에 참여하여 연구 결과를 발표하고, 전문의사 양성을 위한 무료 연수를 진행하고 있습니다."
  },
]

const DifferenceOfCheongmacItemLength = $('.differenceOfCheongmac .m_layout .item').length;
if ( DifferenceOfCheongmacItemLength ) {
  DifferenceOfCheongmacData.forEach((_, index) => {
    $(`.differenceOfCheongmac .item._${index} h1`).text(DifferenceOfCheongmacData[index].title);
    $(`.differenceOfCheongmac .item._${index} p`).text(DifferenceOfCheongmacData[index].desc);
  })
}

/* 하지정맥류 - 하지정맥류 치료법 data setting */
const medicalTreatmentData = [
  {
    "id": 0,
    "tabName": "보존적 치료",
    "imgName": "02_treatmentModalConservativeCare",
    "modalName": "modalConservativeCare"
  },
  {
    "id": 1,
    "tabName": "발 거 술",
    "imgName": "02_treatmentModalExtraction",
    "modalName": "modalExtraction"
  },
  {
    "id": 2,
    "tabName": "레 이 저",
    "imgName": "02_treatmentModalEVLA",
    "modalName": "modalEVLA"
  },
  {
    "id": 3,
    "tabName": "고 주 파",
    "imgName": "02_treatmentModalHighFrequency",
    "modalName": "modalHighFrequency"
  },
  {
    "id": 4,
    "tabName": "클라리베인",
    "imgName": "02_treatmentModalClarivein",
    "modalName": "modalClarivein"
  },
  {
    "id": 5,
    "tabName": "베 나 실",
    "imgName": "02_treatmentModalVenaSeal",
    "modalName": "modalVenaSeal"
  },
  {
    "id": 6,
    "tabName": "경화요법",
    "imgName": "02_treatmentModalSclerotherapy",
    "modalName": "modalSclerotherapy"
  },
  {
    "id": 7,
    "tabName": "복합치료",
    "imgName": "02_treatmentModalCombinationTherapy",
    "modalName": "modalCombinationTherapy"
  },
];

// slide data append
const medicalTreatmentSlideTab = document.querySelector('.medicalTreatment .slideTab');
const medicalTreatmentSlideWrapper = document.querySelector('.medicalTreatmentSlide .swiper-wrapper');

if ( medicalTreatmentSlideTab && medicalTreatmentSlideWrapper ) {
  medicalTreatmentData.forEach((data, index) => {
    // slideTab
    $(medicalTreatmentSlideTab).append(`<button class="_${index} ${index === 0 ? 'active' : ''}" onclick="tabSelect('medicalTreatmentSlide', ${index})">${data.tabName}</button>`);

    // swiper slide
    $(medicalTreatmentSlideWrapper).append(
      `
      <div class="swiper-slide item" onclick="medicalModalOpen('${data.modalName}', 'medicalTreatmentSlide', ${index})">
          <img src="https://cheongmac.blob.core.windows.net/medical/${data.imgName}.png" alt="${data.imgName}" />
      </div>
      `
    );
  });

  // dummy
  $(medicalTreatmentSlideWrapper).append(`<div class="swiper-slide item"></div>`);
  $(medicalTreatmentSlideWrapper).append(`<div class="swiper-slide item"></div>`);
}


/* 혈관질환 - 청맥의 원탑 검사 data setting */
const vascularOneTopExaminationData = [
  {
    "id": 0,
    "tabName": "전신 혈관 CT",
    "imgName": "03_vascularOneTopExaminationCT",
    "modalName": "modalCT"
  },
  {
    "id": 1,
    "tabName": "혈관 조영술",
    "imgName": "03_vascularOneTopExaminationAngiogram",
    "modalName": "modalAngiogram"
  },
  {
    "id": 2,
    "tabName": "경동맥 초음파",
    "imgName": "03_vascularOneTopExaminationDopplerUltrasound",
    "modalName": "modalDopplerUltrasound"
  },
  {
    "id": 3,
    "tabName": "상완동맥지수(ABI)",
    "imgName": "03_vascularOneTopExaminationABI",
    "modalName": "modalABI"
  },
];

// slide data append
const vascularOneTopExaminationSlideTab = document.querySelector('.vascularOneTopExamination .slideTab');
const vascularOneTopExaminationSlideWrapper = document.querySelector('.vascularOneTopExamination .swiper-wrapper');

if ( vascularOneTopExaminationSlideTab && vascularOneTopExaminationSlideWrapper ) {
  vascularOneTopExaminationData.forEach((data, index) => {
    // slideTab
    $(vascularOneTopExaminationSlideTab).append(`<button class="_${index} ${index === 0 ? 'active' : ''}" onclick="tabSelect('vascularOneTopExaminationSlide', ${index})">${data.tabName}</button>`);

    // swiper slide
    $(vascularOneTopExaminationSlideWrapper).append(
      `
      <div class="swiper-slide item anime_img" onclick="medicalModalOpen('${data.modalName}', 'vascularOneTopExaminationSlide', ${index})">
          <img src="https://cheongmac.blob.core.windows.net/medical/${data.imgName}.png" alt="${data.imgName}" />
      </div>
      `
    );
  });

  // dummy
  $(vascularOneTopExaminationSlideWrapper).append(`<div class="swiper-slide item"></div>`);
  $(vascularOneTopExaminationSlideWrapper).append(`<div class="swiper-slide item"></div>`);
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
 * 02) "하지정맥류 - 하지정맥류란?" 하지정맥류의 진행 부분 최초 로딩 시 모션
 * **************************************** */
const varicoseVein = document.querySelector('.varicoseVein');
if ( varicoseVein ) {
window.addEventListener('scroll', () => {
    const windowYValue = window.scrollY;
    const damagedStepYValue = window.pageYOffset + varicoseVein.getBoundingClientRect().top;
    if ( windowYValue > damagedStepYValue ) {
      $('.damagedStep').addClass('active');
    }
  });
}


/* **************************************** *
 * 03) "하지정맥류 - 하지정맥류의 원인" 랜덤 이미지
 * **************************************** */
/*
0: 가족력
1: 연령
2: 임신
3: 생활습관
4: 비만
*/
const causeImages = $('#mainCause .item');
const maxImagesLength = 5;
const IMAGE_BASE_URL = "https://cheongmac.blob.core.windows.net/medical"

if ( causeImages ) {
  const causeImagesLength = causeImages.length;
  for (let i=0; i<causeImagesLength; i++) {
    const randomNumber = Math.floor(Math.random() * maxImagesLength);
    $(`#mainCause .item._${i} img`).attr("src", `${IMAGE_BASE_URL}/02_cause_${i}_${randomNumber}.png`)
  }
}


/* **************************************** *
 * 04) "하지정맥류 - 하지정맥류의 원인" 모바일에서 첫 번째 아이템 left 값 부여
 * **************************************** */
const mainCauseFirstChild = document.querySelector('.mainCause ._0');
if ( mainCauseFirstChild && deviceWidth < 1140 ) {
  const mainCauseImageXValue = $('.mainCause ._1 img').offset().left - 20;
  $(mainCauseFirstChild).css('padding-left', `${mainCauseImageXValue}px`)
}


/* **************************************** *
 * 05) "하지정맥류 - 하지정맥류 진단" addition 부분 최초 로딩 시 모션
 * **************************************** */
const diagnosis = document.querySelector('.diagnosis');
if ( diagnosis ) {
  window.addEventListener('scroll', () => {
    const windowYValue = window.scrollY;
    const damagedStepYValue = window.pageYOffset + diagnosis.getBoundingClientRect().top - 480;
    if ( windowYValue > damagedStepYValue ) {
      $('.diagnosis .addition').addClass('active');
    }
  });
}


/* **************************************** *
 * 06) "하지정맥류 - 하지정맥류 치료법" 탭 이벤트
 * **************************************** */
const tabSelect = (selectedSlide, selectedIndex) => {
  // tab change
  $('.medicalTreatment .slideTab button').removeClass('active');
  $(`.medicalTreatment ._${selectedIndex}`).addClass('active');

  const selectedSwiper = document.querySelector(`.${selectedSlide}`).swiper;
  selectedSwiper.slideTo(selectedIndex, 400);

  // selected modal open
  // $('.swiper-slide-active').click();
}


/* **************************************** *
 * 07) "하지정맥류 - 하지정맥류 자가 진단" 이벤트
 * **************************************** */
const weatherSun = document.querySelector('#varicoseVeinSelfDiagnosis .weatherSun');
const weatherCloud = document.querySelector('#varicoseVeinSelfDiagnosis .weatherCloud');
const weatherRain = document.querySelector('#varicoseVeinSelfDiagnosis .weatherRain');
const weatherThunder = document.querySelector('#varicoseVeinSelfDiagnosis .weatherThunder');
const question = document.querySelectorAll('#varicoseVeinSelfDiagnosis button');

const weatherXVariable = 7;
const weatherYVariable = 6.2;
const weatherScaleVariable = 0.132;

const weatherSunStyle = [
  { "id": 0, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 },
  { "id": 1, "x": `${weatherXVariable * 3}%`, "y": `${weatherYVariable * 3}%`, "scale": `${1 - weatherScaleVariable * 2}`, opacity: 1 },
  { "id": 2, "x": `${weatherXVariable * 4}%`, "y": `${weatherYVariable * 4}%`, "scale": `${1 - weatherScaleVariable * 3}`, opacity: 1 },
  { "id": 3, "x": `${weatherXVariable * 3}%`, "y": `${weatherYVariable * 3}%`, "scale": `${1 - weatherScaleVariable * 4}`, opacity: 1 },
  { "id": 4, "x": `${weatherXVariable}%`, "y": `${weatherYVariable * 2}%`, "scale": `${1 - weatherScaleVariable * 6}`, opacity: 1 },
  { "id": 5, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 }, /* disappear */
  { "id": 6, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
  { "id": 7, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
  { "id": 8, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
]

const weatherCloudStyle = [
  { "id": 0, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
  { "id": 1, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
  { "id": 2, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 }, /* appear */
  { "id": 3, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 },
  { "id": 4, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 }, /* moveUp */
  { "id": 5, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 },
  { "id": 6, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 },
  { "id": 7, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 },
  { "id": 8, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 },
]

const weatherRainStyle = [
  { "id": 0, "x": `0%`, "y": `31%`, opacity: 0 },
  { "id": 1, "x": `0%`, "y": `31%`, opacity: 0 },
  { "id": 2, "x": `0%`, "y": `31%`, opacity: 0 },
  { "id": 3, "x": `0%`, "y": `31%`, opacity: 0 },
  { "id": 4, "x": `0%`, "y": `31%`, opacity: 0 },
  { "id": 5, "x": `0%`, "y": `${weatherYVariable * 5}%`, opacity: 1 },
  { "id": 6, "x": `0%`, "y": `-60%`, opacity: 1 }, /* appear */
  { "id": 7, "x": `0%`, "y": `-60%`, opacity: 0 }, /* moveDown */
  { "id": 8, "x": `0%`, "y": `-60%`, opacity: 0 },
]

const weatherThunderStyle = [
  { "id": 0, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 1, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 2, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 3, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 4, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 5, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 6, "x": `0%`, "y": `24.8%`, opacity: 0 },
  { "id": 7, "x": `0%`, "y": `${weatherYVariable * 4}%`, opacity: 1 }, /* appear */
  { "id": 8, "x": `0%`, "y": `-60%`, opacity: 1 }, /* moveDown */
]

if ( question ) {
  question.forEach((ele) => {
    ele.addEventListener('click', (e) => {
      ele.classList.toggle('selfCheck');

      const selfCheckLength = document.querySelectorAll('.selfCheck').length;

      if ( selfCheckLength === 6 ) {
        weatherRain.classList.add('active');
      } else if ( selfCheckLength === 8 ) {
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
 * 09) "공통" Q&A 체크 이벤트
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
      const newLip = document.createElement('p');
      newLi.setAttribute("onclick", `qMessageAdd(${e.id})`);
      newLip.innerText =  e.q;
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
  if (messageArea) {
    // prevent duplicate mouse clicks
    if (isLoading) {
      return;
    }
    isLoading = true;

    // first question check
    if (isFirstAddition) {
      $(messageArea).append(`
        <div class="date">
            <div class="info">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M13.125 1.30973L9.62194 1.30974V0.437603C9.62194 0.195827 9.42616 0 9.18444 0C8.94272 0 8.74694 0.195827 8.74694 0.437603V1.30953H5.24694V0.437603C5.24694 0.195827 5.05116 0 4.80944 0C4.56772 0 4.37194 0.195827 4.37194 0.437603V1.30953H0.875C0.391781 1.30953 0 1.7014 0 2.18473V13.1248C0 13.6081 0.391781 14 0.875 14H13.125C13.6082 14 14 13.6081 14 13.1248V2.18473C14 1.7016 13.6082 1.30973 13.125 1.30973V1.30973ZM13.125 13.1248H0.875V2.18473H4.37194V2.62562C4.37194 2.86738 4.56772 3.06322 4.80944 3.06322C5.05116 3.06322 5.24694 2.86738 5.24694 2.62562V2.18495H8.74694V2.62583C8.74694 2.86761 8.94272 3.06344 9.18444 3.06344C9.42616 3.06344 9.62194 2.86761 9.62194 2.62583V2.18495H13.125V13.1248ZM10.0625 6.99856H10.9375C11.179 6.99856 11.375 6.80252 11.375 6.56096V5.68576C11.375 5.4442 11.179 5.24815 10.9375 5.24815H10.0625C9.821 5.24815 9.625 5.4442 9.625 5.68576V6.56096C9.625 6.80252 9.821 6.99856 10.0625 6.99856ZM10.0625 10.4992H10.9375C11.179 10.4992 11.375 10.3033 11.375 10.0616V9.18636C11.375 8.9448 11.179 8.74876 10.9375 8.74876H10.0625C9.821 8.74876 9.625 8.9448 9.625 9.18636V10.0616C9.625 10.3036 9.821 10.4992 10.0625 10.4992ZM7.4375 8.74876H6.5625C6.321 8.74876 6.125 8.9448 6.125 9.18636V10.0616C6.125 10.3033 6.321 10.4992 6.5625 10.4992H7.4375C7.679 10.4992 7.875 10.3033 7.875 10.0616V9.18636C7.875 8.94502 7.679 8.74876 7.4375 8.74876ZM7.4375 5.24815H6.5625C6.321 5.24815 6.125 5.4442 6.125 5.68576V6.56096C6.125 6.80252 6.321 6.99856 6.5625 6.99856H7.4375C7.679 6.99856 7.875 6.80252 7.875 6.56096V5.68576C7.875 5.44398 7.679 5.24815 7.4375 5.24815ZM3.9375 5.24815H3.0625C2.821 5.24815 2.625 5.4442 2.625 5.68576V6.56096C2.625 6.80252 2.821 6.99856 3.0625 6.99856H3.9375C4.179 6.99856 4.375 6.80252 4.375 6.56096V5.68576C4.375 5.44398 4.179 5.24815 3.9375 5.24815ZM3.9375 8.74876H3.0625C2.821 8.74876 2.625 8.9448 2.625 9.18636V10.0616C2.625 10.3033 2.821 10.4992 3.0625 10.4992H3.9375C4.179 10.4992 4.375 10.3033 4.375 10.0616V9.18636C4.375 8.94502 4.179 8.74876 3.9375 8.74876Z" fill="white"/></svg>
                <span>${nowYear}년 ${nowMonth}월 ${nowDate}일 ${week[now.getDay()]}요일</span>
            </div>
        </div>
      `);
    }

    try {
      // add question
      $(messageArea).append(`
        <div class="message q">
            <div class="thumbnail"></div>
            <div class="item">
                <div class="txt">
                    <div class="answer"><span>${qNaData[index].q}</span></div>
                </div>
            </div>
        </div>
      `);

      // move to added question height
      messageBoxScrollDown();

      // add answer spinner
      setTimeout(() => {
        $(messageArea).append(`
          <div class="message a">
              <div class="thumbnail"></div>
              <div class="item">
                  <span class="name">청맥병원</span>
                  <div class="txt lastItem">
                      <div class="spinner"><span></span><span></span><span></span></div>
                  </div>
              </div>
          </div>
        `);

        // move to added question height
        messageBoxScrollDown();
      }, 600);

      // replace spinners with answers
      setTimeout(() => {
        $('.message .spinner').remove();

        const answerText = qNaData[index].a;
        let answerHtml = `<div class="answer"><span>${answerText}</span></div>`;

        // check if the answer contains a link
        const urlRegex = /(https?:\/\/[^\s]+)/g;
        const match = answerText.match(urlRegex);
        if (match) {
          const url = match[0];
          answerHtml = answerText.replace(url, `<a href="${url}" target="_blank">${url}</a>`);
          answerHtml = `<div class="answer"><span>${answerHtml}</span></div>`;
        }

        $('.message .lastItem').append(answerHtml);
      }, 2000);

      // .lastITem class remove & preparing for additional question events
      setTimeout(() => {
        const lastItem = document.querySelector('.lastItem');
        lastItem.classList.remove('lastItem');

        messageBoxScrollDown();

        isFirstAddition = false;
        isLoading = false;
      }, 2010);

      // question disabled
      const selectedButtonRealIndex = index + 1;
      $(`.qNa .qNaList li:nth-child(${selectedButtonRealIndex})`).attr('onclick', '').attr("disabled", true);
    } catch (e) {
      console.error(e);
    }
  }
}


/* Q&A scroll event */
const qNaInnerHeight = window.innerHeight;
const qNa = document.querySelector('.qNa');
if ( qNa ) {
  window.addEventListener('scroll', () => {
    const windowYValue = window.scrollY;
    const qNaYValue = window.pageYOffset + qNa.getBoundingClientRect().top - qNaInnerHeight;

    if ( windowYValue > qNaYValue ) {
      setTimeout(() => {
        $('.initAnswer').addClass('view');
        $('.spinner.init').remove();
      }, INIT_LOADING_TIME);
    }
  });
}


/* **************************************** *
 * 08) "혈관질환 - 청맥 원데이 치료" setInterval + item hover 이벤트
 * **************************************** */
const CYCLE_TIME = 5000;
const isStop = false;
const vascularOneDayTreatmentItemLength = document.querySelectorAll('.vascularOneDayTreatment1 .method .item').length;
let currentIndex = 1;
let vascularOneDayTreatmentInterval = '';

function vascularOneDayTreatmentIntervalStart (status, currentSlideIndex) {
  if ( status === 'restart' ) {
    currentIndex = 1;
  }
  if ( status === 'mobile') {
    currentIndex = currentSlideIndex;
  }
  vascularOneDayTreatmentInterval = setInterval(() => {
    if ( currentIndex > vascularOneDayTreatmentItemLength - 1 ) {
      currentIndex = 1;
    } else {
      currentIndex++;
    }

    $(`.vascularOneDayTreatment .item`).removeClass('active');
    $(`.vascularOneDayTreatment .item._${currentIndex}`).addClass('active');

    const vascularOneDayTreatmentSwiperSlide = document.querySelector('.vascularOneDayTreatmentSlide').swiper;
    vascularOneDayTreatmentSwiperSlide.slideTo(currentIndex - 1);
  }, CYCLE_TIME);
}

const vascularOneDayTreatment = document.querySelector('.vascularOneDayTreatment');
if ( vascularOneDayTreatment ) {
  vascularOneDayTreatmentIntervalStart();
}

// mouse hover 했을 때 interval stop
$('.vascularOneDayTreatment .steps .item, .vascularOneDayTreatment .vascularOneDayTreatmentSlide .item').mouseenter(function () {
  clearInterval(vascularOneDayTreatmentInterval);

  const currentIndex = this.dataset.index;
  $(`.vascularOneDayTreatment .item`).removeClass('active');
  $(`.vascularOneDayTreatment .item._${currentIndex}`).addClass('active');

  const vascularOneDayTreatmentSwiperSlide = document.querySelector('.vascularOneDayTreatmentSlide').swiper;
  vascularOneDayTreatmentSwiperSlide.slideTo(currentIndex - 1);

  if ( deviceWidth < 1140 ) {
    vascularOneDayTreatmentIntervalStart('mobile', currentIndex);
  }
});

// mouse leave 했을 때 interval restart
$('.vascularOneDayTreatment .steps .item, .vascularOneDayTreatment .vascularOneDayTreatmentSlide .item').mouseleave(function () {
  $(`.vascularOneDayTreatment .item`).removeClass('active');
  $(`.vascularOneDayTreatment .item._1`).addClass('active');

  clearInterval(vascularOneDayTreatmentInterval);
  vascularOneDayTreatmentIntervalStart('restart');
});



/* **************************************** *
 * 08-2) "혈관질환 - 청맥 원데이 치료 2" setInterval + item hover 이벤트
 * **************************************** */
const CYCLE_TIME_2 = 5000;
const isStop2 = false;
const vascularOneDayTreatmentItemLength2 = document.querySelectorAll('.vascularOneDayTreatment2 .method .item').length;
let currentIndex2 = 1;
let vascularOneDayTreatmentInterval2 = '';

function vascularOneDayTreatmentIntervalStart2(status, currentSlideIndex) {
  if (status === 'restart') {
    currentIndex2 = 1;
  }
  if (status === 'mobile') {
    currentIndex2 = currentSlideIndex;
  }

  vascularOneDayTreatmentInterval2 = setInterval(() => {
    if (currentIndex2 > vascularOneDayTreatmentItemLength2 - 1) {
      currentIndex2 = 1;
    } else {
      currentIndex2++;
    }

    $(`.vascularOneDayTreatment2 .item`).removeClass('active');
    $(`.vascularOneDayTreatment2 .item._${currentIndex2}`).addClass('active');

    const swiperInstance2 = document.querySelector('.vascularOneDayTreatmentSlide2')?.swiper;
    swiperInstance2?.slideTo(currentIndex2 - 1);
  }, CYCLE_TIME_2);
}

const vascularOneDayTreatment2 = document.querySelector('.vascularOneDayTreatment2');
if (vascularOneDayTreatment2) {
  vascularOneDayTreatmentIntervalStart2();
}

$('.vascularOneDayTreatment2 .steps .item, .vascularOneDayTreatment2 .vascularOneDayTreatmentSlide2 .item').mouseenter(function () {
  clearInterval(vascularOneDayTreatmentInterval2);

  const currentIndex = this.dataset.index;
  $(`.vascularOneDayTreatment2 .item`).removeClass('active');
  $(`.vascularOneDayTreatment2 .item._${currentIndex}`).addClass('active');

  const swiperInstance2 = document.querySelector('.vascularOneDayTreatmentSlide2')?.swiper;
  swiperInstance2?.slideTo(currentIndex - 1);

  if (deviceWidth < 1140) {
    vascularOneDayTreatmentIntervalStart2('mobile', currentIndex);
  }
});

$('.vascularOneDayTreatment2 .steps .item, .vascularOneDayTreatment2 .vascularOneDayTreatmentSlide2 .item').mouseleave(function () {
  $(`.vascularOneDayTreatment2 .item`).removeClass('active');
  $(`.vascularOneDayTreatment2 .item._1`).addClass('active');

  clearInterval(vascularOneDayTreatmentInterval2);
  vascularOneDayTreatmentIntervalStart2('restart');
});


/* **************************************** *
 * 10) "골반정맥류 - 03" step 부분 순차 로딩
 * **************************************** */
const treatment = document.querySelector('.treatment');
if ( treatment ) {
  window.addEventListener('scroll', () => {
    const windowYValue = window.scrollY;
    const damagedStepYValue = window.pageYOffset + treatment.getBoundingClientRect().top;
    if ( windowYValue > damagedStepYValue ) {
      $('.damagedStep').addClass('active');
    }
  });
}


/* **************************************** *
 * 11) swiper slide
 * **************************************** */
const diagnosisSlide = document.querySelector('.diagnosis');
const medicalTreatmentSlide = document.querySelector('.medicalTreatmentSlide');
const equipmentSlide = document.querySelector('.equipment');
const vascularOneTopExaminationSlide = document.querySelector('.vascularOneTopExaminationSlide');
const vascularOneDayTreatmentSlide = document.querySelector('.vascularOneDayTreatmentSlide');
const vascularOneDayTreatmentSlide2 = document.querySelector('.vascularOneDayTreatmentSlide2');


/* 하지정맥류 - 하지정맥류 진단 */
if ( diagnosisSlide ) {
  const diagnosisSlideSwiper = new Swiper(".diagnosisSwiperSlide", {
    slidesPerView: 1.35,
    spaceBetween: 10,
    grabCursor: true,
    breakpoints: {
      1140: {
        slidesPerView: 3,
        spaceBetween: 14,
      }
    },
  });
}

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
        tabSelect('medicalTreatmentSlide', realIndex);
      },
    }
  });
}

/* 하지정맥류 - 청맥병원의 다른 점 */
if ( equipmentSlide ) {
  const equipment = new Swiper(".equipment", {
    slidesPerView: 1.35,
    spaceBetween: 22,
    grabCursor: true,
    breakpoints: {
      1140: {
        slidesPerView: 2.5,
        spaceBetween: 20,
      }
    }
  });
}

/* 혈관질환 - 청맥의 원탑 검사 */
if ( vascularOneTopExaminationSlide ) {
  const medicalTreatmentSwiper = new Swiper(vascularOneTopExaminationSlide, {
    slidesPerView: 1.35,
    spaceBetween: 22,
    grabCursor: true,
    breakpoints: {
      1140: {
        slidesPerView: 2.8,
        spaceBetween: 20,
      }
    },
    on: {
      activeIndexChange: function () {
        const realIndex = this.realIndex;
        if ( vascularOneTopExaminationData.length < realIndex + 1 ) {
          setTimeout(() => {
            this.slideTo(0, 400);
          }, 10)
        }
        tabSelect('vascularOneTopExaminationSlide', realIndex);
      },
    }
  });
}

/* 혈관질환 - 원데이 치료 */
if ( vascularOneDayTreatmentSlide ) {
  const vascularOneDayTreatmentSwiper = new Swiper(vascularOneDayTreatmentSlide, {
    slidesPerView: 1.35,
    spaceBetween: 22,
    grabCursor: true,
    allowTouchMove: false,
    touchRatio: 0,
    breakpoints: {
      1140: {
        slidesPerView: 4,
        spaceBetween: 10,
      }
    },
  });
}

/* 혈관질환 - 원데이 치료2 */
if (vascularOneDayTreatmentSlide2) {
  const vascularOneDayTreatmentSwiper2 = new Swiper(vascularOneDayTreatmentSlide2, {
    slidesPerView: 1.35,
    spaceBetween: 22,
    grabCursor: true,
    allowTouchMove: false,
    touchRatio: 0,
    breakpoints: {
      1140: {
        slidesPerView: 4,
        spaceBetween: 10,
      }
    },
  });
}
