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
    const qNaData = [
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
</script>
<script type="text/javascript" src="<?=JS_URL?>/medical.js"></script>

<?php
include_once('../footer.php');
?>