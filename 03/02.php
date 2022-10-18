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

            <div class="detail">
                <details>
                    <summary>
                        <h3>Q. 하지정맥류 수술을 꼭 해야 하나요?</h3>
                    </summary>
                    <p>A.
                        하지정맥류는 한 번 발생하면 자연적으로 낫지 않는 진행성 질환입니다. 따라서 보존적 치료만으로도 충분한 초기 단계가 아니라면 증상을 조절하거나 질환의 진행을 늦추기 어렵습니다.정맥 내 혈액 역류가 0.5초 이상 지속되거나 합병증이 동반된 경우에는 적극적인 시술 및 수술을 통한 근본 치료가 필요합니다.</p>
                </details>
                <details>
                    <summary>
                        <h3>Q. 하지정맥류는 재발이 잘 되는 질환인가요?</h3>
                    </summary>
                    <p>A.
                        많은 분들이 ‘하지정맥류는 재발이 잘 되는 질병‘이라고 오해합니다. 하지만 문제가 되는 근본 혈관을 충분히 치료했다면 하지정맥류는 거의 재발하지 않습니다.
                        전 세계적으로 하지정맥류 수술 후 재발률은 약 5% 정도로 보고되기 때문에 대부분 재발되지 않는다고 생각하셔도 됩니다. 그럼에도 ‘치료 후 하지정맥류가 재발했다’라고 말하는 것은 당시 치료 기관에서 정확한 진단이 이뤄지지 않아 문제 혈관이 아닌 육안으로 보이는 혈관만을 일부 치료하는 등 치료 과정에서의 문제가 있었기 때문이라 생각합니다. 그래서 증상은 그대로 남아있고 시간이 지나면서 다시 재발한 것처럼 보이는 것입니다.</p>
                </details>
                <details>
                    <summary>
                        <h3>Q. 하지정맥류 초기증상은 어떤 게 있나요?</h3>
                    </summary>
                    <p>A.
                        하지정맥류가 있는 경우 나타나는 증상은 매우 다양합니다. 사람에 따라 느끼는 증상도 다르고 전형적인 증상부터 그렇지 않은 것까지 있기 때문입니다.많은 분들이 호소하는 대표적인 하지정맥류 초기 증상은 다리 부종 / 통증 / 무거움 / 저림 / 쥐(경련) 등이 있습니다. 이런 증상이 반복적으로 나타난다면 혈관 초음파 검사를 통해 진단을 받아보고 적절한 치료를 하는 것이 좋습니다.</p>
                </details>
                <details>
                    <summary>
                        <h3>Q. 하지정맥류 합병증에는 어떤 것이 있나요?</h3>
                    </summary>
                    <p>A.
                        하지정맥류는 한 번 생기면 자연적으로 낫지 않는 진행성 질환이자 만성질환입니다. 하지만 환자들이 느끼는 증상은 없거나 경미한 수준이어서 초기 신호를 놓치거나 하지정맥류가 아닌 다른 질환으로 착각해 치료 시기가 늦어지는 경우가 있습니다.이렇게 질환 발생 후 방치하게 되면 피부색 변화, 피부 궤양, 피부 괴사, 혈전증 등 다양한 합병증을 유발하게 됩니다.</p>
                </details>
                <details>
                    <summary>
                        <h3>Q. 하지정맥류 수술 후 회복은 어느정도 걸리나요?</h3>
                    </summary>
                    <p>A.
                        수술 후 회복은 개인마다 차이가 있으며 치료 방법에 따라 퇴원 시기도 달라집니다.
                        수술 후 바로 움직이는 것도 가능하며 당일 퇴원도 할 수 있습니다.가볍게 걷기는 물론 출근도 가능하며 무리하지 않는 선에서 일상생활을 하시면 됩니다.간단한 샤워는 수술 다음날부터 할 수 있고 목욕이나 반신욕 등은 멍이 사라진 후에 가능합니다.수술 당일에는 압박 스타킹을 신고 주무셔야 하고 다음날부터는 아침에 착용해 일상생활을 해주시면 됩니다.</p>
                </details>
            </div>
        </div>
    </section>
</div>

<script>
    /* varicoseVein type change event */
    const typeSelectorObj = document.querySelectorAll('.varicoseVein button');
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

    /* selfDiagnosis click event */
    const weatherSun = document.querySelector('.weatherSun');
    const weatherCloud = document.querySelector('.weatherCloud');
    const weatherRain = document.querySelector('.weatherRain');
    const weatherThunder = document.querySelector('.weatherThunder');

    const weatherXVariable = 7;
    const weatherYVariable = 6.2;
    const weatherScaleVariable = 0.132;

    const weatherSunStyle = {
        0: { "id": 0, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 },
        1: { "id": 1, "x": `${weatherXVariable * 2}%`, "y": `${weatherYVariable * 2}%`, "scale": `${1 - weatherScaleVariable * 1}`, opacity: 1 },
        2: { "id": 2, "x": `${weatherXVariable * 3}%`, "y": `${weatherYVariable * 3}%`, "scale": `${1 - weatherScaleVariable * 2}`, opacity: 1 },
        3: { "id": 3, "x": `${weatherXVariable * 4}%`, "y": `${weatherYVariable * 4}%`, "scale": `${1 - weatherScaleVariable * 3}`, opacity: 1 },
        4: { "id": 4, "x": `${weatherXVariable * 3}%`, "y": `${weatherYVariable * 3}%`, "scale": `${1 - weatherScaleVariable * 4}`, opacity: 1 },
        5: { "id": 5, "x": `${weatherXVariable}%`, "y": `${weatherYVariable * 2}%`, "scale": `${1 - weatherScaleVariable * 6}`, opacity: 1 },
        6: { "id": 6, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 }, /* disappear */
        7: { "id": 7, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        8: { "id": 8, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        9: { "id": 9, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
    }

    const weatherCloudStyle = {
        0: { "id": 0, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        1: { "id": 1, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        2: { "id": 2, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        3: { "id": 3, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 }, /* appear */
        4: { "id": 4, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 },
        5: { "id": 5, "x": `0%`, "y": `0%`, "scale": 1, opacity: 1 }, /* moveUp */
        6: { "id": 6, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 },
        7: { "id": 7, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 },
        8: { "id": 8, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 },
        9: { "id": 9, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 },
    }

    const weatherRainStyle = {
        0: { "id": 0, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        1: { "id": 1, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        2: { "id": 2, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        3: { "id": 3, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        4: { "id": 4, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        5: { "id": 5, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        6: { "id": 6, "x": `0%`, "y": `${weatherYVariable * 5}%`, "scale": 1, opacity: 1 },
        7: { "id": 7, "x": `0%`, "y": `-60%`, "scale": 1, opacity: 1 }, /* appear */
        8: { "id": 8, "x": `0%`, "y": `-60%`, "scale": 1, opacity: 0 }, /* moveDown */
        9: { "id": 9, "x": `0%`, "y": `-60%`, "scale": 0, opacity: 0 },
    }

    const weatherThunderStyle = {
        0: { "id": 0, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        1: { "id": 1, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        2: { "id": 2, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        3: { "id": 3, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        4: { "id": 4, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        5: { "id": 5, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        6: { "id": 6, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        7: { "id": 7, "x": `0%`, "y": `0%`, "scale": 0, opacity: 0 },
        8: { "id": 8, "x": `0%`, "y": `${weatherYVariable * 4}%`, "scale": 1, opacity: 1 }, /* appear */
        9: { "id": 9, "x": `0%`, "y": `-60%`, "scale": 1, opacity: 1 }, /* moveDown */
    }


    const question = document.querySelectorAll('.selfDiagnosis button');
    question.forEach((ele) => {
        ele.addEventListener('click', (e) => {
            ele.classList.toggle('selfCheck');

            const selfCheckLength = document.querySelectorAll('.selfCheck').length;
            console.log(weatherSunStyle[selfCheckLength]);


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
            weatherRain.style.transform = `translate(calc(-50% - ${weatherRainStyle[selfCheckLength].x}), calc(-50% - ${weatherRainStyle[selfCheckLength].y})) scale(${weatherRainStyle[selfCheckLength].scale})`;
            weatherRain.style.opacity = `${weatherRainStyle[selfCheckLength].opacity}`;

            /* thunder */
            weatherThunder.style.transform = `translate(calc(-50% - ${weatherThunderStyle[selfCheckLength].x}), calc(-50% - ${weatherThunderStyle[selfCheckLength].y})) scale(${weatherThunderStyle[selfCheckLength].scale})`;
            weatherThunder.style.opacity = `${weatherThunderStyle[selfCheckLength].opacity}`;
        });
    });

    /* Swiper */
    const nonSurgery = new Swiper(".nonSurgery", {
        slidesPerView: 1.35,
        spaceBetween: 22,
        centeredSlides: true,
        freeMode: true,
        grabCursor: true,
        breakpoints: {
            1140: {
                slidesPerView: 2.5,
                spaceBetween: 20,
                freeMode: true,
                centeredSlides: false,
            }
        }
    });
    const equipment = new Swiper(".equipment", {
        slidesPerView: 1.35,
        spaceBetween: 22,
        centeredSlides: true,
        grabCursor: true,
        breakpoints: {
            1140: {
                slidesPerView: 2.5,
                spaceBetween: 20,
                freeMode: true,
                centeredSlides: false,
            }
        }
    });
</script>

<?php
    include_once('../footer.php');
?>
