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
                    <p>콩팥 기능이 저하되거나 없는 상태가 되면, 팔에 있는 동맥과 정맥을 연결
                        하는동정맥루 수술을 통해 혈액투석용 혈관 통로를 만들어 진행합니다.</p>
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
                            <p>투석혈관의 혈류장애를 일으키는
                                협착, 폐쇄, 혈전증, 석회화 등의 문제를 치료하는 시술</p>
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
                        모든 곳에 발병 가능성이 있는 질환</p>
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
                    </div>
                </div>
                <div class="subTitle mb-72">
                    <h1>동맥경화 진행</h1>
                    <p>심근경색, 뇌졸중, 대동맥박리로 발전할 경우 급사의 원인이 되기에
                        위험한 질환으로 발전하는 추세</p>
                </div>
                <div class="processContainer mb-72">
                    <div class="processCircle">
                        <p>혈관 내
                            지방침착,
                            축적
                        </p>
                    </div>
                    <div class="processCircle">
                        <p>섬유성
                            플라크
                        </p>
                    </div>
                    <div class="processCircle">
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
                slidesPerView: 3,
            },
        },
    });
</script>

<?php
include_once('../footer.php');
?>