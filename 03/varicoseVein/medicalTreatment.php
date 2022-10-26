<section class="medicalTreatment">
    <div class="content">
        <div class="mainTitle">
            <div class="titleBox">
                <h2>Medical Treatment</h2>
                <h1>하지정맥류 치료법</h1>
            </div>
            <p>하지정맥류 치료법은 크게 증상 완화를 위한 치료와 근본 문제 해결을 위한 수술로 나뉩니다.
                청맥병원은 하지정맥류 진단의 기본이 되는 혈관 초음파 검사를 통해 '환자 맞춤형 치료'를 시행합니다.</p>
        </div>
        <div class="description">
            <div class="inner">
                <div class="slideTab">
                    <button class="active _0" onclick="tabSelect(0)">보존적 치료</button>
                    <button class="_1" onclick="tabSelect(1)">수술 치료</button>
                    <button class="_2" onclick="tabSelect(2)">열 치료</button>
                    <button class="_3" onclick="tabSelect(3)">비열 치료</button>
                </div>
                <!-- 보존적 치료 -->
                <div class="row _0 active">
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
                </div>
                <!-- 수술 치료 -->
                <div class="row _1 active">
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
                </div>
                <!-- 열 치료 -->
                <div class="row _2 active">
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
                </div>
                <!-- 비열 치료 -->
                <div class="row _3 active">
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
                </div>
            </div>
        </div>
    </div>
</section>
