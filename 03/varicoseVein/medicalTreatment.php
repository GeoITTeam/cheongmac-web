<section class="medicalTreatment">
    <a class="content">
        <div class="mainTitle">
            <div class="titleBox">
                <h2>Varicose Vein treatment</h2>
                <h1>하지정맥류 치료법</h1>
            </div>
            <p>치료법에는 여러 가지가 있으나 <b>혈관외과 전문의 진단</b>에 의해 <b>환자의 증상과 경중에 따라</b> 적절한 치료 방법을 결정합니다.</p>
        </div>
        <div class="description">
            <div class="inner">
                <div class="slideTab"></div>
                <div class="swiper medicalTreatmentSlide">
                    <div class="swiper-wrapper"></div>
                </div>
            </div>
        </div>
    </a>
</section>

<script>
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
                    <img src="<?=$IMG_BASE_URL?>/${data.imgName}.png" alt="${data.imgName}" />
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

    const medicalTreatmentSlide = document.querySelector('.medicalTreatmentSlide');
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
</script>







<!--
                <asdasdsd class="row _0 active">
                    <div class="subTitle alignCenter">
                        <h1>보존적 치료</h1>
                        <p>수술 치료를 받기 어려운 상황(임신/기저질환)에 진행됩니다.</p>
                    </div>
                    <div class="swiper conservativeCare">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide item" onclick="modalOpen('modalVenousCirculation')">
                                <img src="<?=$IMG_BASE_URL?>/02_treatmentVenousCirculation.png" alt="02_treatmentVenousCirculation" />
                                <h1>정맥순환개선제</h1>
                                <p>느슨해진 정맥의 혈관벽과 판막의 탄력을 강화해 혈액순환을 도와줌으로써 증상 완화를 기대할 수 있습니다.</p>
                            </div>
                            <div class="swiper-slide item" onclick="modalOpen('modalCompression')">
                                <img src="<?=$IMG_BASE_URL?>/02_treatmentCompression.png" alt="02_treatmentCompression" />
                                <h1>의료용 압박스타킹</h1>
                                <p>발목, 종아리, 허벅지 등 부위별로 다른 압력을 가해 혈액순환을 돕는 의료기기로 증상 완화에 도움을 줍니다.</p>
                            </div>
                            <div class="swiper-slide item" onclick="modalOpen('modalLifeStyle')">
                                <img src="<?=$IMG_BASE_URL?>/02_treatmentLifeStyle.png" alt="02_treatmentLifeStyle" />
                                <h1>생활습관 관리</h1>
                                <p>스트레칭, 걷기, 수영 등 가벼운 운동과 체중 감량, 식습관 개선 등으로 증상 악화를 예방하고 진행 속도를 늦출 수 있습니다.</p>
                            </div>
                        </div>
                    </div>
                </asdasdsd>
                <qweqeqe class="row _1 active">
                    <div class="subTitle alignCenter">
                        <h1>수술 치료</h1>
                        <p>문제 혈관을 제거하는 가장 근본적인 치료법</p>
                    </div>
                    <div class="swiper operativeTreatment">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide item" onclick="modalOpen('modalExtraction')">
                                <img src="<?=$IMG_BASE_URL?>/02_treatmentExtraction.png" alt="02_treatmentExtraction" />
                                <h1>발거술</h1>
                                <p>가장 정통적인 수술 방법으로 문제가 되는 뿌리 혈관을 수술적으로 제거하는 방법입니다. 절개가 필요하기 때문에 수술 후 통증, 상처와 멍, 주변 조직의 손상 등이 생길 수 있습니다.</p>
                            </div>
                        </div>
                    </div>
                </qweqeqe>
                <zxcvxzvxvv class="row _2 active">
                    <div class="subTitle alignCenter">
                        <h1>열 치료</h1>
                        <p>혈관 직접 제거 대신 혈관 안에서 열에너지로 역류를 막는 방식</p>
                    </div>
                    <div class="swiper artificialFever">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide item" onclick="modalOpen('modalLaserTreatment')">
                                <img src="<?=$IMG_BASE_URL?>/02_treatmentLaserTreatment.png" alt="02_treatmentLaserTreatment" />
                                <h1>레이저</h1>
                                <p>혈관 전용 레이저를 이용하며 500~1000℃의 강한 열에너지로 문제 혈관을 폐쇄합니다. 발거술에 비해 통증과 흉터, 멍 등이 적지만 열을 이용하기에 화상, 신경 손상 등이 발생할 수 있습니다.</p>
                            </div>
                            <div class="swiper-slide item" onclick="modalOpen('modalHighFrequency')">
                                <img src="<?=$IMG_BASE_URL?>/02_treatmentHighFrequency.png" alt="02_treatmentHighFrequency" />
                                <h1>고주파</h1>
                                <p>고주파 카테터를 문제 혈관에 삽입한 후 120℃ 열에너지로 혈관 손상 및 섬유화 반응을 유도해 폐쇄하는 방식입니다. 레이저에 비해 낮은 온도로 통증과 회복 측면에서 좋으나 섬유화로 인한 밴드 형성 등의 단점이 있습니다.</p>
                            </div>
                        </div>
                    </div>
                </zxcvxzvxvv>
                <tyyrttryrtyrty class="row _3 active">
                    <div class="subTitle alignCenter">
                        <h1>비열 치료</h1>
                        <p>인체 사용 가능한 의료용 접착제로 문제 혈관을 폐쇄하는 방식</p>
                    </div>
                    <div class="swiper nonThermalTreatment">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide item" onclick="modalOpen('modalVenaSeal')">
                                <img src="<?=$IMG_BASE_URL?>/02_treatmentVenaSeal.png" alt="02_treatmentVenaSeal" />
                                <h1>베나실</h1>
                                <p>혈관 내 생체접착제(시아노아크릴레이트)를 도포한 후 늘어난 혈관을 접착해 폐쇄하는 치료법입니다. 열 손상과 물리적 손상이 없으며 기존 방법에 비해 통증이 적으나 생체접착제 성분에 대한 알레르기 반응이 있을 수 있습니다.</p>
                            </div>
                            <div class="swiper-slide item" onclick="modalOpen('modalClarivein')">
                                <img src="<?=$IMG_BASE_URL?>/02_treatmentClarivein.png" alt="02_treatmentClarivein" />
                                <h1>클라리베인</h1>
                                <p>혈관 내벽에 물리적인 자극을 주면서 소듐 테트라 데실 셀페이트 약물을 주입하는 방법으로 혈관에 회전식 카테터를 삽입하여 자극을 주고, 경화제를 이용해 혈관을 폐쇄하는 치료법 입니다.</p>
                            </div>
                        </div>
                    </div>
                </tyyrttryrtyrty>
                -->
