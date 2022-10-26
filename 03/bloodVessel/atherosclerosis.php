<section class="atherosclerosis">
    <div class="content">
        <div class="mainTitle">
            <div class="titleBox">
                <h2>Atherosclerosis</h2>
                <h1>동맥경화란?</h1>
            </div>
            <p>혈관 내벽에 생성되어 점차 혈관을 좁아지게 하는 것으로 혈관이 있는 모든 곳에 발병 가능성이 있는 질환입니다.</p>
        </div>
        <div class="description">
            <div class="inner">
                <div class="collapsedContentContainer">
                    <img class="left" src="<?=$IMG_BASE_URL?>/03_atherosclerosisLeft.png" alt="03_atherosclerosisLeft">
                    <img class="right" src="<?=$IMG_BASE_URL?>/03_atherosclerosisRight.png" alt="03_atherosclerosisRight">
                </div>
                <div class="subTitle">
                    <h1>동맥경화 원인</h1>
                    <p>동맥경화의 주요 원인은 다음과 같습니다.</p>
                </div>
                <div class="swiper atherosclerosis_slide">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img class="causeImage" src="<?=$IMG_BASE_URL?>/03_atherosclerosisHyperlipidemia.png" alt="03_atherosclerosisHyperlipidemia">
                            <p class="causeTitle">고지혈증</p>
                            <p class="causeDesc">혈액 속에 지방량이 많아져 혈관벽에 쌓이는 상태</p>
                        </div>
                        <div class="swiper-slide">
                            <img class="causeImage" src="<?=$IMG_BASE_URL?>/03_atherosclerosisHighBloodPressure.png" alt="03_atherosclerosisHighBloodPressure">
                            <p class="causeTitle">고혈압</p>
                            <p class="causeDesc">심혈관 발생위험 평균 2배 이상</p>
                        </div>
                        <div class="swiper-slide">
                            <img class="causeImage" src="<?=$IMG_BASE_URL?>/03_atherosclerosisFamilyHistory.png" alt="03_atherosclerosisFamilyHistory">
                            <p class="causeTitle">가족력</p>
                            <p class="causeDesc">가족성이 강해 가족 중 해당 질환이 있다면 주의가 필요</p>
                        </div>
                        <div class="swiper-slide">
                            <img class="causeImage" src="<?=$IMG_BASE_URL?>/03_atherosclerosisDiabetes.png" alt="03_atherosclerosisDiabetes">
                            <p class="causeTitle">당뇨</p>
                            <p class="causeDesc">고중성지방혈증, 저-고밀도지단백혈증, 비만, 인슐린저항 등이 있어 유병률이 높음</p>
                        </div>
                        <div class="swiper-slide">
                            <img class="causeImage" src="<?=$IMG_BASE_URL?>/03_atherosclerosisCigarette.png" alt="03_atherosclerosisCigarette">
                            <p class="causeTitle">흡연</p>
                            <p class="causeDesc">혈압 상승 및 혈관을 좁아지게 만듦</p>
                        </div>
                        <div class="swiper-slide">
                            <img class="causeImage" src="<?=$IMG_BASE_URL?>/03_atherosclerosisObesity.png" alt="03_atherosclerosisObesity">
                            <p class="causeTitle">비만</p>
                            <p class="causeDesc">초과한 체중만큼 심장의 업무 부담이 커짐</p>
                        </div>
                    </div>
                </div>
                <div class="subTitle">
                    <h1>동맥경화 진행</h1>
                    <p>심근경색, 뇌졸중, 대동맥박리로 발전할 경우 급사의 원인이 되기에
                        위험한 질환으로 발전하는 추세</p>
                </div>
                <div class="processWrapper">
                    <div class="processContainer">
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
                </div>
                <div class="subTitle">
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
        </div>
    </div>
</section>
