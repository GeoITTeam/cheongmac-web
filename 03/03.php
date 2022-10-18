<?php
include_once('../head.php');
include_once('./modal_medical.php');
?>
    <link rel="stylesheet" type="text/css" href="<?=CSS_URL?>/medical.css"/>


    <div class="medicalField">
        <!-- varicoseVein: 혈관질환이란? -->
        <section>
            <div class="content">
                <div class="mainTitle">
                    <h2>Blood vessel</h2>
                    <h1>혈관질환이란?</h1>
                    <p>혈관의 협착, 기형, 이상 확장증, 혈관 절단증, 폐혈관색전증 등
                        모든 혈관질환을 진단합니다.</p>
                </div>
                <div class="collapsedContentContainer">
                    <img class="left" src="/images/03/temp_03_01.png" alt="temp_01">
                    <img class="right" src="/images/03/temp_03_02.png" alt="temp_02">
                </div>
            </div>
        </section>

        <!-- varicoseVein: 투석이란? -->
        <section class="bgGray">
            <div class="content">
                <div class="mainTitle">
                    <h2>Dialysis</h2>
                    <h1>투석이란?</h1>
                    <p>콩팥 기능이 저하되거나 없는 상태가 되어 발생한
                        체내 노폐물과 과잉수분을 제거해야 하는 질환입니다.</p>
                </div>
                <div class="collapsedContentContainer">
                    <img class="left" src="/images/03/temp_03_03.png" alt="temp_01">
                    <img class="right" src="/images/03/temp_03_04.png" alt="temp_02">
                </div>
                <div class="subTitle mb-72">
                    <h1>수술방법</h1>
                    <p>투석질환의 증상을 완화하고 진행 속도를 늦추기 위한 보조적 치료법</p>
                </div>
                <div class="surgeryMethodWrapper">
                    <div class="surgeryMethodContainer">
                        <div class="imageContainer _1" onclick={modalOpen('modalPTA')}>
                            <div class="viewDetail" >자세히 보기</div>
                        </div>
                        <div class="method">
                            <h2>Surgery Method</h2>
                            <h1>투석혈관 개통시술</h1>
                            <p>투석혈관의 혈류장애를 일으키는 협착, 폐쇄, 혈전증, 석회화 등의 문제를 치료하는 시술</p>
                        </div>
                    </div>
                    <div class="surgeryMethodContainer">
                        <div class="method">
                            <h2>Surgery Method</h2>
                            <h1>투석혈관 조성술</h1>
                            <p>협착으로 투석혈관이 제대로 발달되지 않아 동맥만 보이고 정맥은 막혀있는 상태일 때 용이한 치료법</p>
                        </div>
                        <div class="imageContainer _2" onclick={modalOpen('modalAngioplasty')}>
                            <div class="viewDetail">자세히 보기</div>
                        </div>
                    </div>
                    <div class="surgeryMethodContainer">
                        <div class="imageContainer _3" onclick={modalOpen('modalCorrectiveSurgery')}>
                            <div class="viewDetail">자세히 보기</div>
                        </div>
                        <div class="method">
                            <h2>Surgery Method</h2>
                            <h1>교정수술</h1>
                            <p>환자 상태와 상황에 맞는 적합한 교정을 통해
                                투석진행을 더 원활하게 하는 수술</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- varicoseVein: 동맥경화란? -->
        <section class="atherosclerosis">
            <div class="content">
                <div class="mainTitle">
                    <h2>Atherosclerosis</h2>
                    <h1>동맥경화란?</h1>
                    <p>혈관 내벽에 생성되어 점차 혈관을 좁아지게 하는 것으로 혈관이 있는
                        모든 곳에 발병 가능성이 있는 질환입니다.</p>
                </div>
                <div class="collapsedContentContainer">
                    <img class="left" src="/images/03/temp_03_08.png" alt="temp_01">
                    <img class="right" src="/images/03/temp_03_09.png" alt="temp_02">
                </div>
                <div class="subTitle mb-72">
                    <h1>동맥경화 원인</h1>
                    <p>동맥경화의 주요 원인은 다음과 같습니다.</p>
                </div>
                <div class="swiper atherosclerosis_slide">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img class="causeImage" src="/images/03/temp_03_10.png" alt="cause_01">
                            <p class="causeTitle">고지혈증</p>
                            <p class="causeDesc">혈액 속에 지방량이 많아져 혈관벽에 쌓이는 상태</p>
                        </div>
                        <div class="swiper-slide">
                            <img class="causeImage" src="/images/03/temp_03_11.png" alt="cause_02">
                            <p class="causeTitle">고혈압</p>
                            <p class="causeDesc">심혈관 발생위험 평균 2배 이상</p>
                        </div>
                        <div class="swiper-slide">
                            <img class="causeImage" src="/images/03/temp_03_12.png" alt="cause_03">
                            <p class="causeTitle">가족력</p>
                            <p class="causeDesc">가족성이 강해 가족 중 해당 질환이 있다면 주의가 필요</p>
                        </div>
                        <div class="swiper-slide">
                            <img class="causeImage" src="/images/03/temp_03_16.png" alt="cause_04">
                            <p class="causeTitle">당뇨</p>
                            <p class="causeDesc">고중성지방혈증, 저-고밀도지단백혈증, 비만, 인슐린저항 등이 있어 유병률이 높음</p>
                        </div>
                        <div class="swiper-slide">
                            <img class="causeImage" src="/images/03/temp_03_17.png" alt="cause_05">
                            <p class="causeTitle">흡연</p>
                            <p class="causeDesc">혈압 상승 및 혈관을 좁아지게 만듦</p>
                        </div>
                        <div class="swiper-slide">
                            <img class="causeImage" src="/images/03/temp_03_18.png" alt="cause_06">
                            <p class="causeTitle">비만</p>
                            <p class="causeDesc">초과한 체중만큼 심장의 업무 부담이 커짐</p>
                        </div>
                    </div>
                </div>
                <div class="subTitle mb-72">
                    <h1>동맥경화 진행</h1>
                    <p>심근경색, 뇌졸중, 대동맥박리로 발전할 경우 급사의 원인이 되기에
                        위험한 질환으로 발전하는 추세</p>
                </div>
                <div class="processContainer mb-72">
                    <div class="processCircle _1">
                        <p>혈관 내
                            지방침착,
                            축적
                        </p>
                    </div>
                    <div class="processCircle _2">
                        <p>섬유성
                            플라크
                        </p>
                    </div>
                    <div class="processCircle _3">
                        <p>플라크 진행</p>
                    </div>
                </div>
                <div class="subTitle mb-72">
                    <h1>검사방법</h1>
                    <p>동맥경화 증상을 완화하고 진행 속도를 늦추기 위한 보조적 치료법</p>
                </div>
                <div class="surgeryMethodWrapper">
                    <div class="surgeryMethodContainer">
                        <div class="imageContainer _4" onclick={modalOpen('modalCarotidDoppler')}>
                            <div class="viewDetail">자세히 보기</div>
                        </div>
                        <div class="method">
                            <h2>Surgery Method</h2>
                            <h1>경동맥 도플러 초음파</h1>
                            <p>경동맥의 상태로 뇌혈관, 신장혈관 등의 혈관 상태를
                                유추하는 검사</p>
                            </div>
                        </div>
                    <div class="surgeryMethodContainer">
                        <div class="method">
                            <h2>Surgery Method</h2>
                            <h1>상완동맥지수 검사(ABI)</h1>
                            <p>다리관절, 발목 위 팔과 다리의 혈압비율로 하지동맥협착이나
                                폐색을 나타내는 지표가 되는 검사</p>
                        </div>
                        <div class="imageContainer _5" onclick={modalOpen('modalABI')}>
                            <div class="viewDetail">자세히 보기</div>
                        </div>
                    </div>
                    <div class="surgeryMethodContainer">
                        <div class="imageContainer _6" onclick={modalOpen('modalBloodCT')}>
                            <div class="viewDetail" onclick="modalOpen('.item._1')">자세히 보기</div>
                        </div>
                        <div class="method">
                            <h2>Surgery Method</h2>
                            <h1>혈관 CT</h1>
                            <p>도플러 초음파 검사, 상완동맥지수 검사 후 이상 소견이 관찰되면 협착 및 폐쇄 정도를 정확하게 확인하는 검사</p>
                        </div>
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
                    <p>혈관질환과 관련해 궁금하고 걱정되는 고민들</p>
                </div>

                <div class="detail">
                    <details>
                        <summary>
                            <h3>Q. 투석질환 수술 전 유의사항은 어떤 게 되나요?</h3>
                        </summary>
                        <p>A.
                            수술할 부위에 채혈이나 주사를 맞으면 안 되며, 압력을 가하거나 혈압을 재는 것을 피하는 것이 좋습니다. 또한, 수술할 부위의 혈관발달을 위하여 부드러운 고무공 등을 이용하여 운동해 주는 것이 좋습니다.</p>
                    </details>
                    <details>
                        <summary>
                            <h3>Q. 투석질환 수술 후 어떻게 관리해야 하나요?</h3>
                        </summary>
                        <p>A.
                            수술 부위에 과도한 압력을 가하는 것에 주의하셔야 합니다. 운동은 천천히 시작하는 것이 좋으며 일주일에 3번 정도 격일로 하는 것이 좋습니다. 또한, 운동 전과 후에는 반드시 준비운동을 하여 무리가 가지 않도록 하고 식사 직후에는 피하는 것이 좋습니다.</p>
                    </details>
                    <details>
                        <summary>
                            <h3>Q. 동맥질환 예방방법은 어떤 게 있나요?</h3>
                        </summary>
                        <p>A.
                            동맥질환을 예방할 수 있는 방법은 매우 다양합니다. 금연, 음주량 하루 맥주 1병 이내로 제한, 적정체중 유지 등이 그 예에 해당됩니다. 특히, 흡연은 고혈압의 각종 합병증 중에 동맥경화증 관련 합병증을 빠르게 유발시키고 술은 급격한 혈압 상승이나 부정맥을 유발할 수 있기 때문에 특히 위험합니다.</p>
                    </details>
                    <details>
                        <summary>
                            <h3>Q. 동맥질환 합병증에는 어떤 것이 있나요?</h3>
                        </summary>
                        <p>A.
                            동맥질환은 한 번 생기면 자연적으로 낫지 않는 진행성 질환이자 만성질환입니다. 질환 발생 후 방치하게 되면 경동맥이나 뇌혈관이 좁아지거나 막혀 뇌조직에 영향을 끼치는 뇌경색이나 동맥경화성 심질환, 하지 동맥 폐쇄증 등 다양한 합병증을 유발하게 됩니다.</p>
                    </details>
                    <details>
                        <summary>
                            <h3>Q. 동맥질환 수술 후 어떻게 관리해야 하나요?</h3>
                        </summary>
                        <p>A.
                        고혈압과 당뇨병은 동맥경화 발생과 진행에 매우 중요하게 작용합니다. 따라서, 생활요법과 필요 시 약물을 처방받아 혈압을 140/90mmHg 이하로 관리하고 당뇨병이 있다면
                        혈당을 조절하는 것이 동맥경화를 통한 합병증 예방에 도움이 됩니다.</p>
                    </details>
                </div>
            </div>
        </section>
    </div>

<script>
    /* Swiper */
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
                slidesPerView: 3.5,
            },
        },
    });
</script>

<?php
include_once('../footer.php');
?>