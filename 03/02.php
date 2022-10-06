<?php
    include_once('../head.php');
?>

<style>
    @import url('http://fonts.googleapis.com/earlyaccess/notosanskr.css');

    /* reset */
    * { font-family: "Noto Sans KR", Sans-serif; }
    h1, h2, h3, h4, p, b { line-height: 1; }
    b { font-weight: 700; }
    img { width: 100%; }
    button { background: unset; outline: unset; }
    p { white-space: pre-line; line-height: 120%; text-align: center; }

    /* global */
    .medicalField { padding: 140px 0; display: flex; flex-direction: column; gap: 240px; align-items: center; color: #333333; /* background-color: rgba(0, 0, 0, 0.1); */ }
    .medicalField section { position: relative; width: 100%; display: flex; justify-content: center; }
    .medicalField .content { padding: 40px 0; max-width: 1320px; width: 100%; display: flex; flex-direction: column; align-items: center; /* background-color: rgba(0, 0, 0, 0.1); */ }
    .medicalField .mainTitle { margin-bottom: 52px; display: flex; flex-direction: column; align-items: center; }
    .medicalField .mainTitle h2 { font-size: 14px; font-weight: 600; color: #000000; }
    .medicalField .mainTitle h1 { margin-top: 16px; font-size: 48px; }
    .medicalField .mainTitle p { margin-top: 24px; font-size: 24px; }
    .medicalField .description { width: 100%; }
    .medicalField .subTitle { margin: 120px 0; display: flex; justify-content: space-between; align-items: center; }
    .medicalField .subTitle h1 { font-size: 32px; font-weight: 600; }
    .medicalField .subTitle p { max-width: 56%; text-align: left; font-size: 24px; font-weight: 400; }
    .medicalField .detail { display: flex; width: 100%; }
    .medicalField .detail .item { flex: 1; }
    .medicalField .detail h1, p { color: #000000; }
    .medicalField .detail h1 { margin-top: 16px; font-size: 20px; font-weight: 600; }
    .medicalField .detail p { margin-top: 24px; font-size: 16px; font-weight: 400; text-align: left; }

    /* varicoseVein: 하지정맥류란? */
    .varicoseVein { flex-direction: column; justify-content: center; align-items: center; }
    .varicoseVein .description { position: relative; background-color: #F1F2F6; text-align: center; }
    .varicoseVein .description::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 16%; background-color: #FFFFFF; }
    .varicoseVein .description::after { content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 16%; background-color: #FFFFFF; }
    .varicoseVein img { position: relative; max-width: 666px; width: 100%; z-index: 1; cursor: pointer; }

        /* mainCause: 하지정맥류의 원인 */
    .mainCause .description { margin-top: 24px; display: flex; }
    .mainCause .description .item { position: relative; flex: 1; margin-bottom: 12px; display: flex; flex-direction: column; align-items: center; }
    .mainCause .description .item::after { content: ''; position: absolute; top: 50%; right: 0; transform: translateY(-50%); width: 4px; height: 32%; border-radius: 4px; background-color: #E2E2E2; }
    .mainCause .description .item:last-child::after { content: unset; }
    .mainCause .description .item img { max-width: 160px; width: 100%; }
    .mainCause .description .item h1 { font-size: 24px; font-weight: 600; }
    .mainCause .description .item p { margin-top: 12px; font-size: 16px; font-weight: 400; }

    /* medicalTreatment: 하지정맥류 치료법 */
    .medicalTreatment .description { display: flex; flex-direction: column; gap: 160px; }
    .medicalTreatment .description .detail._1 { gap: 10%; }
    .medicalTreatment .description .detail._1 .item { display: flex; flex-direction: column; }
    .medicalTreatment .description .detail._1 .item:nth-child(2) { margin-top: 120px; }
    .medicalTreatment .description .detail._1 .item:nth-child(3) { margin-top: 240px; }
    .medicalTreatment .description .detail._2 { gap: 4%; }
    .medicalTreatment .description .detail._2 img { width: 100%; aspect-ratio: 2 / 1.25; object-fit: cover; }
    .medicalTreatment .description .detail._3 { flex-direction: column; }
    .medicalTreatment .description .detail._3 .column:first-child { display: flex; justify-content: space-between; }
    .medicalTreatment .description .detail._3 .item { flex: unset; }
    .medicalTreatment .description .detail._3 .item._1 { width: 34%; }
    .medicalTreatment .description .detail._3 .item._2 { width: 28%; margin-top: 32%; }
    .medicalTreatment .description .detail._3 .item._3 { width: 52%; margin-top: 6%; }

    /* slogan: 하지정맥류 치료법 */
    .slogan { width: 100%; overflow: hidden; background: url("/images/03/temp_11.png"); background-size: cover; background-repeat: no-repeat; background-attachment: fixed; background-position: 100% 100%; }
    .slogan h1 { position: relative; padding: 10% 0; font-size: 48px; font-weight: 600; color: #FFFFFF; z-index: 1; }
    .slogan .blend { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.35); }

    /* differentiatedTreatment: 청맥병원의 차별화된 치료법 */
    .differentiatedTreatment .description { display: flex; flex-direction: column; align-items: center; }
    .differentiatedTreatment .description img { width: 80%; }

    /* differenceOfCheongmac : 청맥병원의 다른 점 */
    .differenceOfCheongmac { padding-bottom: 80px; background-color: #F5F5F5; }
    .differenceOfCheongmac::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 24%; background-color: #FFFFFF; }
    .differenceOfCheongmac .detail { margin-top: 120px; width: 100%; display: flex; gap: 5%; }
    .differenceOfCheongmac .detail .column { flex: 1; display: flex; flex-direction: column; gap: 80px; }
    .differenceOfCheongmac .detail .column:nth-child(2) { margin-top: 120px; }
    .differenceOfCheongmac .detail .column:nth-child(3) { margin-top: 52px; }

    /* selfDiagnosis : 하지정맥류 자가 진단 */
    .selfDiagnosis .detail { margin-top: 32px; gap: 4%; }
    .selfDiagnosis .detail .column { flex: 1; }
    .selfDiagnosis .detail .column:first-child { display: flex; flex-direction: column; align-items: flex-start; gap: 28px;  }
    .selfDiagnosis .detail .column:first-child button { padding-left: 32px; position: relative; font-size: 20px; color: #000000;  }
    .selfDiagnosis .detail .column:first-child button::before { content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%); width: 28px; height: 28px; background: url("/images/03/icon_check.svg") no-repeat center center/cover; }

    @media screen and (max-width: 1920px) {
        .medicalField { padding: 120px 0; gap: 60px; }
        .medicalField section .content { transform: scale(0.85); }
    }

    @media screen and (max-width: 1600px) {
    }

    @media screen and (max-width: 1440px) {
        .medicalField section .content { transform: scale(0.8); }
    }

    @media screen and (max-width: 1280px) {
    }

    @media screen and (max-width: 1140px) {
    }
</style>


<div class="medicalField">
    <!-- varicoseVein: 하지정맥류란? -->
    <section class="varicoseVein">
        <div class="content">
            <div class="mainTitle">
                <h2>Varicose vein</h2>
                <h1>하지정맥류란?</h1>
                <p>하지정맥류는 판막 손상으로 인해 심장방향
                    으로 가야 할 혈액이 다리 쪽으로 역류해
                    발생하는 혈관질환 입니다.</p>
            </div>
        </div>
        <div class="description">
            <img src="../images/03/temp_01.png" alt="temp_01">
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
                    <img src="../images/03/icon_family.svg" alt="가족력 이미지">
                    <h1>가족력</h1>
                    <p>하지정맥류 환자의70~80%에서
                        유전적 요인이 발견됨</p>
                </div>
                <div class="item">
                    <img src="../images/03/icon_habbit.svg" alt="생활습관 이미지">
                    <h1>생활습관</h1>
                    <p>오래 서 있거나 앉아있는 직업군,
                        다리의 압력을 높이는 습관과 패션</p>
                </div>
                <div class="item">
                    <img src="../images/03/icon_elder.svg" alt="노화 이미지">
                    <h1>노화</h1>
                    <p>나이가 들면 혈관의 탄력성이
                        떨어지고 판막이 약해짐</p>
                </div>
                <div class="item">
                    <img src="../images/03/icon_preagnant.svg" alt="임신 이미지">
                    <h1>임신</h1>
                    <p>임신 중 호르몬의 변화 및 높아진
                        복압이 혈액순환을 방해</p>
                </div>
                <div class="item">
                    <img src="../images/03/icon_obesity.svg" alt="비만 이미지">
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
                <h2>medical treatment</h2>
                <h1>하지정맥류 치료법</h1>
                <p>하지정맥류 치료법은 크게 증상 완화를 위한 치료와 근본 문제 해결을 위한 수술로 나뉩니다.
                    청맥병원은 하지정맥류 진단의 기본이 되는 혈관 초음파 검사를 통해 '환자 맞춤형 치료'를 시행합니다.</p>
            </div>
            <div class="description">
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
                <div class="column">
                    <div class="subTitle">
                        <h1>비수술 치료</h1>
                        <p>하지정맥류 증상을 완화하고 진행 속도를 늦추기 위한 보조적 치료법</p>
                    </div>
                    <div class="detail _2">
                        <div class="item">
                            <img src="/images/03/temp_05.png" alt="발거술">
                            <h1>발거술</h1>
                            <p>문제가 되는 뿌리 혈관을 수술적 방법으로 제거하는 가장 기본적인 근본 치료법으로 절개가 필요해 흉터가 발생하며 수술 후 멍듦, 통증이 있을 수 있음</p>
                        </div>
                        <div class="item">
                            <img src="/images/03/temp_06.png" alt="레이저(EVLT)">
                            <h1>레이저(EVLT)</h1>
                            <p>혈관 전용 레이저를 이용해 문제 혈관을 폐쇄함으로써 정상적인 혈류를 찾게 하는 방법으로 발거술에 비해 흉터 자국과 통증이 적은 장점이 있으나 일시적인 통증, 멍, 근육 당김 등 부작용이 있음</p>
                        </div>
                        <div class="item">
                            <img src="/images/03/temp_07.png" alt="고주파(RFA)">
                            <h1>고주파(RFA)</h1>
                            <p>문제 혈관에 고주파 카테터를 삽입한 후 일정한 열을 360도 전달해 혈관의 열 손상 및 섬유화 반응을 유도해 폐쇄하는 방식이며, 일시적인 통증과 멍, 감각 이상 등이 생길 수 있음</p>
                        </div>
                    </div>
                </div>
                <div class="column">
                    <div class="subTitle">
                        <h1>수술 치료</h1>
                        <p>하지정맥류 증상을 완화하고 진행 속도를 늦추기 위한 보조적 치료법</p>
                    </div>
                    <div class="detail _3">
                        <div class="column">
                            <div class="item _1">
                                <img src="/images/03/temp_08.png" alt="정맥순환개선제">
                                <h1>정맥순환개선제</h1>
                                <p>정맥 기능 개선을 촉진해 정맥 순환을 회복 시키는데 도움을 주는 약물로 증상 완화를 기대할 수 있음</p>
                            </div>
                            <div class="item _2">
                                <img src="/images/03/temp_09.png" alt="정맥순환개선제">
                                <h1>정맥순환개선제</h1>
                                <p>정맥 기능 개선을 촉진해 정맥 순환을 회복 시키는데 도움을 주는 약물로 증상 완화를 기대할 수 있음</p>
                            </div>
                        </div>
                        <div class="column">
                            <div class="item _3">
                                <img src="/images/03/temp_10.png" alt="정맥순환개선제">
                                <h1>정맥순환개선제</h1>
                                <p>정맥 기능 개선을 촉진해 정맥 순환을 회복 시키는데 도움을 주는 약물로 증상 완화를 기대할 수 있음</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- slogan: 슬로건 -->
    <section class="slogan">
        <h1>청맥은 환자의 삶을 다시 짓습니다.</h1>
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
                <h2>difference of cheongmac</h2>
                <h1>청맥병원의 다른 점</h1>
            </div>
            <div class="detail">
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
        </div>
    </section>

    <!-- selfDiagnosis : 하지정맥류 자가 진단 -->
    <section class="selfDiagnosis">
        <div class="content">
            <div class="mainTitle">
                <h2>self-diagnosis</h2>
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
                    <img src="/images/03/temp_18.png" alt="자가진단 상태">
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    const buttonObj = document.querySelectorAll('.selfDiagnosis button');
    buttonObj.forEach((ele) => {
        ele.addEventListener('click', (e) => {
            e.preventDefault();
            alert('클릭 이벤트 준비 중.');
        });
    });

    const animationObj = document.querySelector('.varicoseVein img');
    animationObj.addEventListener('click', () => confirm('https://my.spline.design/untitled-cde5ff20922e2e8e1cd076cee9830494/'));
</script>

<?php
    include_once('../footer.php');
?>
