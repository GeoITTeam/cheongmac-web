<section class="dialysis">
    <div class="content">
        <div class="mainTitle">
            <div class="titleBox">
                <h2>Dialysis</h2>
                <h1>투석이란?</h1>
            </div>
            <p>콩팥 기능이 저하되거나 없는 상태가 되어 발생한 체내 노폐물과 과잉수분을 제거해야 하는 질환입니다.</p>
        </div>
        <div class="description">
            <div class="inner">
                <div class="collapsedContentContainer">
                    <img class="left" src="<?=$IMG_BASE_URL?>/03_dialysisLeft.png" alt="03_dialysisLeft">
                    <img class="right" src="<?=$IMG_BASE_URL?>/03_dialysisRight.png" alt="03_dialysisRight">
                </div>
                <div class="subTitle">
                    <h1>수술방법</h1>
                    <p>투석질환의 증상을 완화하고 진행 속도를 늦추기 위한 보조적 치료법</p>
                </div>
                <div class="surgeryMethodWrapper">
                    <div class="surgeryMethodContainer">
                        <div class="imageContainer _1" onclick={medicalModalOpen('modalOpening')}>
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
                        <div class="imageContainer _2" onclick={medicalModalOpen('modalAngioplasty')}>
                            <div class="viewDetail">자세히 보기</div>
                        </div>
                    </div>
                    <div class="surgeryMethodContainer">
                        <div class="imageContainer _3" onclick={medicalModalOpen('modalCorrective')}>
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
        </div>
    </div>
</section>
