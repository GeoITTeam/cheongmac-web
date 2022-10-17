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