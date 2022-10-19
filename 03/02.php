<?php
    include_once('../head.php');
    include_once('./modal_medical.php');
?>

<link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/medical.css"/>

<div class="medicalField">
    <!-- varicoseVein: 하지정맥류란? -->
    <section class="varicoseVein">
        <div class="content">
            <div class="mainTitle">
                <h2>Varicose Vein</h2>
                <h1>하지정맥류란?</h1>
                <p>하지정맥류는 판막 손상으로 인해 심장방향
                    으로 가야 할 혈액이 다리 쪽으로 역류해
                    발생하는 혈관질환 입니다.</p>
            </div>
        </div>
        <div class="m_layout">
            <div class="mobileTypeSelector">
                <div class="type">
                    <button type="button" data-type="good" class="typeSelector good active">건강한 판막</button>
                    <button type="button" data-type="damaged" class="typeSelector damaged">손상된 판막</button>
                </div>
                <div class="desc">
                    <p class="typeSelector good active">판막이 혈액 역류를 방지</p>
                    <p class="typeSelector damaged">판막이 손상되어 혈액이 역류</p>
                </div>
            </div>

        </div>
        <div class="description">
            <button type="button" data-type="good" class="pc_layout typeSelector good active">
                <h1>건강한 판막</h1>
                <p>판막이 혈액 역류를 방지</p>
            </button>
            <img src="../images/03/temp_01.png" alt="temp_01">
            <button type="button" data-type="damaged" class="pc_layout typeSelector damaged">
                <h1>손상된 판막</h1>
                <p>판막이 손상되어 혈액이 역류</p>
            </button>
        </div>
    </section>

    <!-- mainCause: 하지정맥류의 원인 -->
    <section class="mainCause">
        <div class="content">
            <div class="mainTitle">
                <h2>Main Cause</h2>
                <h1>하지정맥류의 원인</h1>
                <p>하지정맥류는 선천적인 영향도 있지만 호르몬,생활습관 등 후천적으로도 나타날 수 있습니다.
                    하지정맥류의 주요 원인은 다음과 같습니다.</p>
            </div>
            <div class="description">
                <div class="item">
<!--                    <img src="../images/03/icon_family.svg" alt="가족력 이미지">-->
                    <img src="https://source.unsplash.com/300x300/?family" />
                    <h1>가족력</h1>
                    <p>하지정맥류 환자의 70~80%에서
                        유전적 요인이 발견됨</p>
                </div>
                <div class="item">
<!--                    <img src="../images/03/icon_habbit.svg" alt="생활습관 이미지">-->
                    <img src="https://source.unsplash.com/300x300/?habit" />
                    <h1>생활습관</h1>
                    <p>오래 서 있거나 앉아있는 직업군,
                        다리의 압력을 높이는 습관과 패션</p>
                </div>
                <div class="item">
<!--                    <img src="../images/03/icon_elder.svg" alt="노화 이미지">-->
                    <img src="https://source.unsplash.com/300x300/?senior" />
                    <h1>노화</h1>
                    <p>나이가 들면 혈관의 탄력성이
                        떨어지고 판막이 약해짐</p>
                </div>
                <div class="item">
<!--                    <img src="../images/03/icon_preagnant.svg" alt="임신 이미지">-->
                    <img src="https://source.unsplash.com/300x300/?pregnancy" />
                    <h1>임신</h1>
                    <p>임신 중 호르몬의 변화 및 높아진
                        복압이 혈액순환을 방해</p>
                </div>
                <div class="item">
<!--                    <img src="../images/03/icon_obesity.svg" alt="비만 이미지">-->
                    <img src="https://source.unsplash.com/300x300/?obesity" />
                    <h1>비만</h1>
                    <p>다리 혈관이 받게되는 하중이
                        커져 판막이 망가지기 쉬움</p>
                </div>
            </div>
        </div>
    </section>

    <!-- medicalTreatment: 하지정맥류 치료법 -->
    <section class="medicalTreatment">
        <div class="content">
            <div class="mainTitle">
                <h2>Medical Treatment</h2>
                <h1>하지정맥류 치료법</h1>
                <p>하지정맥류 치료법은 크게 증상 완화를 위한 치료와 근본 문제 해결을 위한 수술로 나뉩니다.
                    청맥병원은 하지정맥류 진단의 기본이 되는 혈관 초음파 검사를 통해 '환자 맞춤형 치료'를 시행합니다.</p>
            </div>
        </div>
        <div class="description bgColor _1">
            <div class="content">
                <div class="column">
                    <div class="subTitle">
                        <h1>보존적 치료</h1>
                        <p>하지정맥류 증상을 완화하고 진행 속도를 늦추기 위한 보조적 치료법</p>
                    </div>
                    <div class="detail _1">
                        <div class="item">
                            <img src="/images/03/temp_02.png" alt="정맥순환개선제">
                            <h1>정맥순환개선제</h1>
                            <p>정맥 기능 개선을 촉진해 정맥 순환을 회복 시키는데 도움을 주는 약물로 증상 완화를 기대할 수 있음</p>
                        </div>
                        <div class="item">
                            <img src="/images/03/temp_03.png" alt="의료용 압박스타킹">
                            <h1>의료용 압박스타킹</h1>
                            <p>착용 시 발부터 허벅지까지 부위별로 다른 압력을 가해 혈액순환을 촉진해 하지정맥류 진행을 더디게 함</p>
                        </div>
                        <div class="item">
                            <img src="/images/03/temp_04.png" alt="생활습관 개선">
                            <h1>생활습관 개선</h1>
                            <p>체중 감량, 스트레칭, 가벼운 운동(걷기, 수영 등) 등 혈액순환을 돕는 습관을 기르는 방법</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="content">
            <div class="description">
                <div class="column">
                    <div class="subTitle">
                        <h1>비수술 치료</h1>
                        <p>수술 치료를 받기 어려운 상황(임신/기저질환)에 진행됩니다.</p>
                    </div>
                    <div class="detail _2">

                        <div class="swiper nonSurgery">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="item">
                                        <img src="/images/03/temp_05.png" alt="베나실">
                                        <h1>베나실</h1>
                                        <p>혈관 내 생체 접착제(시아노아크릴레이트)를 도포한 후 늘어난 혈관을 접착해 폐쇄하는 치료법으로 열 손상과 물리적 손상이 없으며 기존의 방법에 비해 통증이 적습니다.</p>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="item">
                                        <img src="/images/03/temp_06.png" alt="클라리베인">
                                        <h1>클라리베인</h1>
                                        <p>혈관 내벽에 회전식 카테터를 삽입한 후 물리적인 자극을 주면서 STS(소듐 테트라데실 설페이트) 용액을 주입해 혈관을 폐쇄하는 방법으로 주입하는 용액 용량의 한계가 있으며 혈관염, 피부 착색 등의 부작용이 있습니다.</p>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="item">
                                        <img src="/images/03/temp_07.png" alt="혈관경화요법">
                                        <h1>혈관경화요법</h1>
                                        <p>직경 4mm 이하의 작은 정맥류, 관통정맥류, 모세혈관 확장증 치료 시 사용하는 방법으로 혈관에 직접 경화제(STS용액) 주사를 놓아 단단하게 굳혀 섬유화시키는 시술입니다.
                                            직경이 크거나 복재정맥에는 사용하기 어려운 방법으로 반드시 혈관 초음파 검사 후 적절한 혈관에 시도해야 합니다.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="description bgColor _2">
            <div class="content">
                <div class="column">
                    <div class="subTitle">
                        <h1>수술 치료</h1>
                        <p>혈관을 수술적 방법으로 제거하는 가장 근본적인 치료법</p>
                    </div>
                    <div class="detail _3">
                        <div class="column">
                            <div class="item _1">
                                <img src="/images/03/temp_08.png" alt="발거술">
                                <h1>발거술</h1>
                                <p>문제가 되는 뿌리 혈관을 수술적 방법으로 제거하는 가장 기본적인 근본 치료법으로 절개가 필요해 흉터가 발생하며 수술 후 멍듦, 통증이 있을 수 있습니다.</p>
                            </div>
                            <div class="item _2">
                                <img src="/images/03/temp_09.png" alt="레이저(EVLT)">
                                <h1>레이저(EVLT)</h1>
                                <p>혈관 전용 레이저를 이용해 문제 혈관을 폐쇄함으로써 정상적인 혈류를 찾게 하는 방법으로 발거술에 비해 흉터 자국과 통증이 적은 장점이 있으나 일시적인 통증, 멍, 근육 당김 등 부작용이 있음.</p>
                            </div>
                        </div>
                        <div class="column">
                            <div class="item _3">
                                <img src="/images/03/temp_10.png" alt="고주파 정맥류 열폐쇄술(RFA)">
                                <h1>고주파 정맥류 열폐쇄술(RFA)</h1>
                                <p>문제 혈관에 고주파 카테터를 삽입한 후 일정한 열을 360도 전달해 혈관의 열 손상 및 섬유화 반응을 유도해 폐쇄하는 방식으로
                                    일시적인 통증과 멍, 감각 이상 등이 생길 수 있습니다.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- slogan: 슬로건 -->
    <section class="slogan">
        <div class="messageBox">
            <h1>청맥은 환자의 삶을 다시 짓습니다.</h1>
            <p>청맥은 환자분의 아픔을 치료함은 물론,
                환자의 건강과 행복까지 지켜드리고자 합니다.</p>
        </div>
        <div class="blend"></div>
    </section>

    <!-- differentiatedTreatment: 청맥병원의 차별화된 치료법 -->
    <section class="differentiatedTreatment">
        <div class="content">
            <div class="mainTitle">
                <h2>Differentiated Treatment</h2>
                <h1>청맥병원의 차별화된 치료법</h1>
            </div>
            <div class="description">
                <div class="subTitle">
                    <h1>하이브리드형 드림 치료</h1>
                    <p>환자마다 다른 원인, 증상, 혈관 크기 및 진행 정도에 따른 맞춤형 치료법.두가지 치료를 복합적으로 적용하였을때, 각 치료 효과는 높이고 부작용은 낮춘 치료</p>
                </div>
                <img src="../images/03/temp_12.png" alt="temp_12">
            </div>
        </div>
    </section>

    <!-- differenceOfCheongmac : 청맥병원의 다른 점 -->
    <section class="differenceOfCheongmac">
        <div class="content">
            <div class="mainTitle">
                <h2>Difference Of Cheongmac</h2>
                <h1>청맥병원의 다른 점</h1>
            </div>
            <div class="pc_layout detail">
                <div class="column">
                    <div class="item">
                        <img src="/images/03/temp_13.png" alt="전문의 책임 진료">
                        <h1>전문의 책임 진료</h1>
                        <p>청맥은, 전문의가 상담에서 치료까지 직접 책임집니다.</p>
                    </div>
                    <div class="item">
                        <img src="/images/03/temp_14.png" alt="정확한 초음파 진단">
                        <h1>정확한 초음파 진단</h1>
                        <p>혈관 초음파 검사 후 하지정맥류 진단을 내립니다.</p>
                    </div>
                </div>
                <div class="column">
                    <div class="item">
                        <img src="/images/03/temp_15.png" alt="마취과 전문의 상주">
                        <h1>마취과 전문의 상주</h1>
                        <p>모든 수술 과정에 마취과 전문의가 상주로 안전한 수술을 책임집니다.</p>
                    </div>
                </div>
                <div class="column">
                    <div class="item">
                        <img src="/images/03/temp_16.png" alt="첨단 진단 장비">
                        <h1>첨단 진단 장비</h1>
                        <p>첨단 특수 장비의 검사결과로 정밀한 진단부터 안전한 치료까지 보장합니다.</p>
                    </div>
                    <div class="item">
                        <img src="/images/03/temp_17.png" alt="교육하는 병원">
                        <h1>교육하는 병원</h1>
                        <p>꾸준히 학회에 참여하고, 다양한 케이스를 공유하며 의사 양성을 위한 무료 연수를 진행하고 있습니다.</p>
                    </div>
                </div>
            </div>
            <div class="m_layout detail">
                <div class="swiper equipment">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="item">
                                <img src="/images/03/temp_13.png" alt="전문의 책임 진료">
                                <h1>전문의 책임 진료</h1>
                                <p>청맥은, 전문의가 상담에서 치료까지 직접 책임집니다.</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="item">
                                <img src="/images/03/temp_14.png" alt="정확한 초음파 진단">
                                <h1>정확한 초음파 진단</h1>
                                <p>혈관 초음파 검사 후 하지정맥류 진단을 내립니다.</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="item">
                                <img src="/images/03/temp_15.png" alt="마취과 전문의 상주">
                                <h1>마취과 전문의 상주</h1>
                                <p>모든 수술 과정에 마취과 전문의가 상주로 안전한 수술을 책임집니다.</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="item">
                                <img src="/images/03/temp_16.png" alt="첨단 진단 장비">
                                <h1>첨단 진단 장비</h1>
                                <p>첨단 특수 장비의 검사결과로 정밀한 진단부터 안전한 치료까지 보장합니다.</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="item">
                                <img src="/images/03/temp_17.png" alt="교육하는 병원">
                                <h1>교육하는 병원</h1>
                                <p>꾸준히 학회에 참여하고, 다양한 케이스를 공유하며 의사 양성을 위한 무료 연수를 진행하고 있습니다.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- selfDiagnosis : 하지정맥류 자가 진단 -->
    <section class="selfDiagnosis">
        <div class="content">
            <div class="mainTitle">
                <h2>Self-Diagnosis</h2>
                <h1>하지정맥류 자가 진단</h1>
            </div>
            <div class="detail">
                <div class="column">
                    <button>가족 중에 하지정맥류 치료 경험자가 있다.</button>
                    <button>다리에 구불구불한 혈관이 도드라져 보인다.</button>
                    <button>다리에 푸르거나 붉은 핏줄이 보인다.</button>
                    <button>다리에 피부병이 생기고 잘 낫지 않는다.</button>
                    <button>오래 서 있거나 걸으면 다리가 무겁고 피곤하다.</button>
                    <button>다리에 쥐가 잘 난다.</button>
                    <button>다리가 잘 붓는다.</button>
                    <button>발 바닥이 저리고 통증이 있다.</button>
                    <button>종아리가 당기면서 통증이 있다.</button>
                </div>
                <div class="column">
                    <img src="/images/03/temp_sun.png" class="weatherSun" alt="자가진단 날씨 - 해">
                    <img src="/images/03/temp_cloud.png" class="weatherCloud" alt="자가진단 날씨 - 구름">
                    <img src="/images/03/temp_rain.png" class="weatherRain" alt="자가진단 날씨 - 비">
                    <img src="/images/03/temp_thunder.png" class="weatherThunder" alt="자가진단 날씨 - 번개">
                </div>
            </div>
        </div>
    </section>

    <!-- qNa : 자주하는 질문 -->
    <section class="qNa">
        <div class="content">
            <div class="mainTitle">
                <h2>Q&A</h2>
                <h1>자주하는 질문</h1>
                <p>하지정맥류와 관련해 궁금하고 걱정되는 고민들</p>
            </div>
        </div>
        <div class="detail">
            <div class="description">
                <div class="content">
                    <div class="column">
                        <div class="mobileDevice">
                            <div class="statusBar">
                                <span class="time"></span>
                                <div class="icons">
                                    <svg width="18" height="14" viewBox="0 0 18 14">
                                        <rect y="9" width="3" height="5" rx="0.8"/>
                                        <rect x="4.7998" y="6" width="3" height="8" rx="0.8"/>
                                        <rect x="9.6001" y="3" width="3" height="11" rx="0.8"/>
                                        <rect x="14.3999" width="3" height="14" rx="0.8"/>
                                    </svg>
                                    <svg width="18" height="14" viewBox="0 0 18 14">
                                        <path d="M11.1428 11.6998C11.1428 11.9644 11.0907 12.2263 10.9893 12.4707C10.8879 12.715 10.7393 12.9371 10.552 13.1241C10.3647 13.3112 10.1423 13.4595 9.89755 13.5608C9.65281 13.662 9.39051 13.7141 9.12561 13.7141C8.59163 13.7126 8.08006 13.4997 7.70302 13.1221C7.32599 12.7445 7.11426 12.233 7.11426 11.6998C7.11426 11.1666 7.32599 10.6551 7.70302 10.2776C8.08006 9.89998 8.59163 9.6871 9.12561 9.68555C9.66061 9.68555 10.1737 9.89777 10.552 10.2755C10.9303 10.6533 11.1428 11.1656 11.1428 11.6998V11.6998Z"/>
                                        <path d="M12.5974 9.01441C12.2712 9.01225 11.9588 8.88294 11.7269 8.65409C11.3417 8.26832 10.884 7.96221 10.3799 7.75334C9.87587 7.54447 9.33541 7.43693 8.78959 7.43693C8.24376 7.43693 7.70331 7.54447 7.19924 7.75334C6.69518 7.96221 6.23742 8.26832 5.85227 8.65409C5.73841 8.76787 5.60318 8.85812 5.45431 8.9197C5.30544 8.98128 5.14588 9.01297 4.98472 9.01297C4.82355 9.01297 4.66395 8.98128 4.51508 8.9197C4.36622 8.85812 4.23099 8.76787 4.11713 8.65409C3.88641 8.42372 3.75684 8.11138 3.75684 7.78575C3.75684 7.46012 3.88641 7.14782 4.11713 6.91744C4.72989 6.30421 5.45814 5.81784 6.26002 5.48634C7.06189 5.15485 7.92157 4.98476 8.78959 4.98585C9.65855 4.98431 10.5193 5.15416 11.3222 5.48566C12.1251 5.81715 12.8543 6.30376 13.468 6.91744C13.6987 7.14782 13.8283 7.46012 13.8283 7.78575C13.8283 8.11138 13.6987 8.42372 13.468 8.65409C13.2361 8.88294 12.9236 9.01225 12.5974 9.01441Z"/>
                                        <path d="M15.9366 5.657C15.7716 5.6572 15.6082 5.62528 15.4558 5.56306C15.3034 5.50085 15.165 5.40955 15.0486 5.29447C13.3884 3.66474 11.1387 2.74949 8.79331 2.74949C6.44789 2.74949 4.19827 3.66474 2.53802 5.29447C2.30242 5.526 1.98301 5.65606 1.64999 5.65606C1.31698 5.65606 0.997589 5.526 0.761989 5.29447C0.52993 5.0622 0.399902 4.74958 0.399902 4.4239C0.399902 4.09822 0.52993 3.78556 0.761989 3.55329C2.89241 1.46087 5.77983 0.285645 8.79029 0.285645C11.8007 0.285645 14.6882 1.46087 16.8186 3.55329C16.9349 3.66755 17.0273 3.80325 17.0902 3.95263C17.1532 4.10202 17.1856 4.26218 17.1856 4.4239C17.1856 4.58562 17.1532 4.74575 17.0902 4.89513C17.0273 5.04452 16.9349 5.18022 16.8186 5.29447C16.7044 5.41073 16.5673 5.50287 16.4156 5.5652C16.264 5.62753 16.101 5.65877 15.9366 5.657V5.657Z"/>
                                    </svg>
                                    <svg width="25" height="10" viewBox="0 0 25 10">
                                        <path d="M21.2019 9.36431H1.32634C1.17653 9.36431 1.02821 9.33474 0.889804 9.27725C0.751396 9.21977 0.625624 9.1355 0.519691 9.02928C0.413758 8.92307 0.329709 8.79696 0.272378 8.65819C0.215048 8.51941 0.185547 8.3707 0.185547 8.22049V1.77957C0.185547 1.62936 0.215048 1.48061 0.272378 1.34183C0.329709 1.20306 0.413758 1.07699 0.519691 0.970773C0.625624 0.864559 0.751396 0.780287 0.889804 0.722804C1.02821 0.665321 1.17653 0.635742 1.32634 0.635742H21.2019C21.5045 0.635742 21.7946 0.756264 22.0085 0.970773C22.2225 1.18528 22.3427 1.4762 22.3427 1.77957V8.22049C22.3427 8.52385 22.2225 8.81477 22.0085 9.02928C21.7946 9.24379 21.5045 9.36431 21.2019 9.36431Z"/>
                                        <path d="M23.116 2.6499H23.0142V7.3499H23.116C23.4451 7.3499 23.7608 7.17836 23.9935 6.87302C24.2263 6.56769 24.357 6.15357 24.357 5.72176V4.27168C24.3557 3.84097 24.2244 3.42849 23.9918 3.12453C23.7592 2.82057 23.4443 2.6499 23.116 2.6499V2.6499Z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="menuBar">
                                <div class="chevronLeft">
                                    <svg width="8" height="14" viewBox="0 0 8 14">
                                        <path d="M6.96852 0.165954L0.1858 6.57785C0.0666717 6.69047 0 6.84152 0 6.99879C0 7.15607 0.0666717 7.30712 0.1858 7.41974L6.96852 13.834C7.02401 13.8866 7.09036 13.9283 7.16364 13.9568C7.23693 13.9853 7.31567 14 7.39522 14C7.47477 14 7.55351 13.9853 7.62679 13.9568C7.70008 13.9283 7.76643 13.8866 7.82192 13.834C7.93609 13.7263 8 13.5818 8 13.4312C8 13.2806 7.93609 13.136 7.82192 13.0283L1.44365 6.99879L7.82192 0.970456C7.93569 0.862805 7.99936 0.718474 7.99936 0.568205C7.99936 0.417937 7.93569 0.273606 7.82192 0.165954C7.76643 0.113434 7.70008 0.0716909 7.62679 0.0431879C7.55351 0.0146849 7.47477 0 7.39522 0C7.31567 0 7.23693 0.0146849 7.16364 0.0431879C7.09036 0.0716909 7.02401 0.113434 6.96852 0.165954Z" />
                                    </svg>
                                </div>
                                <div class="interlocutor">
                                    <a href='tel:051-804-1119'>
                                        <h1>부산 청맥병원</h1>
                                        <p>
                                            <span>051-804-1119</span>
                                            <svg width="6" height="6" viewBox="0 0 6 6">
                                                <path d="M2.75297 5.12055C2.7805 5.16053 2.81733 5.19322 2.86029 5.2158C2.90325 5.23838 2.95106 5.25017 2.99959 5.25017C3.04813 5.25017 3.09594 5.23838 3.1389 5.2158C3.18186 5.19322 3.21869 5.16053 3.24621 5.12055L5.94642 1.22025C5.97768 1.17526 5.99601 1.12257 5.99942 1.0679C6.00283 1.01323 5.99119 0.958665 5.96577 0.910142C5.94035 0.86162 5.90212 0.820992 5.85523 0.792673C5.80834 0.764353 5.75458 0.749426 5.6998 0.749512H0.299382C0.244731 0.749738 0.191175 0.764857 0.144474 0.793244C0.0977731 0.821631 0.059694 0.862212 0.0343318 0.910623C0.00896956 0.959033 -0.00271616 1.01344 0.000531281 1.068C0.00377872 1.12255 0.0218365 1.17519 0.0527626 1.22025L2.75297 5.12055Z" fill="#555B62"/>
                                            </svg>
                                        </p>
                                    </a>
                                </div>
                                <div class="menus">
                                    <svg width="14" height="14" viewBox="0 0 14 14">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M10.1812 5.72678C10.1812 6.31174 10.0659 6.89097 9.84209 7.4314C9.61824 7.97183 9.29013 8.46288 8.8765 8.8765C8.46288 9.29013 7.97183 9.61824 7.4314 9.84209C6.89097 10.0659 6.31174 10.1812 5.72678 10.1812C5.14183 10.1812 4.5626 10.0659 4.02217 9.84209C3.48174 9.61824 2.99069 9.29013 2.57706 8.8765C2.16344 8.46288 1.83533 7.97183 1.61147 7.4314C1.38762 6.89097 1.27241 6.31174 1.27241 5.72678C1.27241 4.54541 1.74171 3.41242 2.57706 2.57706C3.41242 1.74171 4.54541 1.27241 5.72678 1.27241C6.90816 1.27241 8.04115 1.74171 8.8765 2.57706C9.71186 3.41242 10.1812 4.54541 10.1812 5.72678ZM9.30174 10.2015C8.15813 11.1152 6.7081 11.5562 5.24944 11.4342C3.79079 11.3121 2.43424 10.6361 1.45839 9.54513C0.48255 8.45412 -0.0385124 7.03088 0.00222008 5.56769C0.0429526 4.1045 0.642388 2.71245 1.67742 1.67742C2.71245 0.642388 4.1045 0.0429526 5.56769 0.00222008C7.03088 -0.0385124 8.45412 0.48255 9.54513 1.45839C10.6361 2.43424 11.3121 3.79079 11.4342 5.24944C11.5562 6.7081 11.1152 8.15813 10.2015 9.30174L13.8134 12.9123C13.8726 12.9715 13.9195 13.0417 13.9515 13.119C13.9835 13.1963 14 13.2792 14 13.3629C14 13.4465 13.9835 13.5294 13.9515 13.6067C13.9195 13.684 13.8726 13.7542 13.8134 13.8134C13.7542 13.8726 13.684 13.9195 13.6067 13.9515C13.5294 13.9835 13.4465 14 13.3629 14C13.2792 14 13.1963 13.9835 13.119 13.9515C13.0417 13.9195 12.9715 13.8726 12.9123 13.8134L9.30301 10.2015H9.30174Z" />
                                    </svg>
                                    <svg width="14" height="13" viewBox="0 0 14 13">
                                        <path d="M0 0H14V1.27556H0V0ZM0 5.74H14V7.01556H0V5.74ZM0 11.48H14V12.7556H0V11.48Z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="messageArea">
                                <div class="message a">
                                    <div class="thumbnail"></div>
                                    <div class="item">
                                        <span class="name">청맥병원</span>
                                        <div class="txt">
                                            <div class="spinner init"><span></span><span></span><span></span></div>
                                            <div class="initAnswer">
                                                <img src="../images/03/temp_qNa.png" alt="qNa" />
                                                <p>안녕하세요 청맥병원입니다.
                                                    그동안 하지정맥류에 대해 궁금하셨던 부분들을 시원하게 풀어드릴께요!

                                                    아래에 자주 묻는 질문들을 클릭하셔서 하지정맥류에 대한 오해와 진실을 알아보세요.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <ul class="qNaList m"></ul>
                        </div>
                    </div>
                    <div class="column">
                        <ul class="qNaList pc"></ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    const qNaData = [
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
</script>
<script type="text/javascript" src="<?=JS_URL?>/medical.js"></script>

<?php
    include_once('../footer.php');
?>
