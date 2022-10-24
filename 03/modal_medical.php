<style>
    @import url('http://fonts.googleapis.com/earlyaccess/notosanskr.css');

    @keyframes backInUp { 0% { transform: translateY(1200px) scale(.7); } 80% { transform: translateY(0) scale(.7); } to { transform: scale(1); } }
    .modalMedical { position: fixed; z-index: -10; left: 0; top: 0; width: 100%; height: 100vh; display: flex; justify-content: center; align-items: center; opacity: 0; transition: background-color 1s; }
    .modalMedical * { font-family: "Noto Sans KR", Sans-serif !important; }
    .modalMedical h1, .modalMedical h2, .modalMedical h3, .modalMedical p, .modalMedical span { line-height: 130%; word-break: break-word; white-space: pre-line; }
    .modalMedical .outer { position: relative; max-width: 966px; width: 100%; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center; transform: translateY(-100%); transition: all .3s; }
    .modalMedical .inner { position: relative; display: flex; flex-direction: column; width: 100%; max-height: 72%; background-color: #FEFEFE; border-radius: 20px; overflow: hidden; }
    .modalMedical .content { position: relative; overflow-y: scroll; }
    .modalMedical .modalClose { position: relative; padding-bottom: 36px; display: flex; justify-content: center; }
    .modalMedical .modalClose::before { content: ''; position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%); width: calc(100% - ( 48px * 2 )); height: 104px; background: linear-gradient(180deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 1) 80%); }
    .modalMedical .modalCloseBtn { padding: 10px 72px; font-size: 22px; border-radius: 108px; background-color: #F8642A; color: #FFFFFF; }
    .modalMedical .item { display: none; padding: 40px 48px 92px; letter-spacing: -0.02em; gap: 40px; }
    .modalMedical .item.view { display: flex; flex-direction: column; }
    .modalMedical .item .title h1 { margin-top: 8px; font-size: 40px; font-weight: 700; }
    .modalMedical .item .title h2 { font-size: 22px; }
    .modalMedical .item .detail h1 { margin: 40px 0 8px; font-size: 24px; font-weight: 600; }
    .modalMedical .item .detail p { font-size: 22px; }
    .modalMedical .item .detail p.additional { margin-top: 16px; font-size: 22px; }
    .modalMedical .item .detail p .orangeColor { color: #F8642A; }
    .modalMedical .item .image { display: flex; }
    .modalMedical .item .image img { flex: 1; }
    .modalMedical .item .description h1 { font-size: 24px; font-weight: 600; }
    .modalMedical .item .description p { margin-top: 8px; font-size: 22px; }
    .modalMedical .item ul { margin-top: 16px; display: flex; flex-direction: row; flex-wrap: nowrap; }
    .modalMedical .item ul li { flex: 1; font-size: 22px; }
    .modalMedical.open { z-index: 10000; opacity: 1; background-color: rgba(0, 0, 0, 0.35); }
    .modalMedical.open .outer { animation: backInUp .6s cubic-bezier(.52, .08, .18, 1) forwards; }

    @media screen and (max-width: 1920px) {
        .modalMedical .inner { transform: scale(0.95); }
    }

    @media screen and (max-width: 1440px) {
        .modalMedical .inner { transform: scale(0.85); }
    }

    @media screen and (max-width: 1280px) {
        .modalMedical .inner { transform: scale(0.76); }
    }

    @media screen and (max-width: 1140px) {
        .modalMedical .outer { padding: 0 36px; }
        .modalMedical .inner { max-height: 76%; height: unset; box-shadow: 0 1px 4px rgba(0, 0, 0, .05); border-radius: unset; transform: unset; }
        .modalMedical .inner::after { content: unset; }
        .modalMedical .modalClose { padding-bottom: 22px; }
        .modalMedical .modalClose::before {  width: calc(100% - ( 24px * 2 )); height: 52px; }
        .modalMedical .modalCloseBtn { padding: 8px 40px; font-size: 14px; }
        .modalMedical .item { padding: 24px 24px 44px 24px; gap: 16px; }
        .modalMedical .item .title h1 { margin-top: 4px; font-size: 28px; }
        .modalMedical .item .title h2 { font-size: 12px; }
        .modalMedical .item .detail h1 { margin: 16px 0 8px; font-size: 14px; }
        .modalMedical .item .detail p { font-size: 12px; }
        .modalMedical .item .detail p.additional { margin-top: 16px; font-size: 11px; }
        .modalMedical .item .description h1 { font-size: 14px; }
        .modalMedical .item .description p { font-size: 12px; }
        .modalMedical .item ul { margin-top: 8px; flex-wrap: wrap; }
        .modalMedical .item ul li { flex: unset; width: 50%; font-size: 12px; }
    }
</style>

<div class="modalMedical">
    <div class="outer">
        <div class="inner">
            <div class="content">
                <!-- S -- 하지정맥류 -->
                <!-- 정맥순환 개선제 -->
                <div class="item modalVenousCirculation">
                    <div class="title">
                        <h2>경미한 증상을 위한 보조수단</h2>
                        <h1>정맥순환 개선제</h1>
                    </div>
                    <div class="detail">
                        <p>다리 저림, 붓기 등 하지정맥류 증상은 있으나 초음파상 이상이 없는 경우
                            <span class="orangeColor">* 증상이 경미할 때</span> 이를 완화시키고 <span class="orangeColor">진행 속도를 늦추기 위한 보조 수단</span>입니다.
                            하지정맥류 치료 후 관리 차원에서 보존적 치료가 이어질 수 있습니다.</p>
                    </div>
                    <img src="/images/03/temp_20.png" alt="temp" />
                </div>

                <!-- 의료용 압박스타킹 -->
                <div class="item modalCompression">
                    <div class="title">
                        <h2>경미한 증상을 위한 보조수단</h2>
                        <h1>의료용 압박스타킹</h1>
                    </div>
                    <div class="detail">
                        <p>하지정맥류 진단을 받고 당장 수술받기 어려운 경우(기저질환 / 임신중 / 임신계획)
                            <span class="orangeColor">* 증상이 경미할 때</span> 이를 완화시키고 <span class="orangeColor">진행 속도를 늦추기 위한 보조 수단</span>입니다.
                            하지정맥류 치료 후 관리 차원에서 보존적 치료가 이어질 수 있습니다.</p>
                    </div>
                    <img src="/images/03/temp_21.png" alt="temp" />
                </div>

                <!-- 생활습관 관리 -->
                <div class="item modalLifeStyle">
                    <div class="title">
                        <h2>경미한 증상을 위한 개선</h2>
                        <h1>생활습관 관리</h1>
                    </div>
                    <div class="detail">
                        <p>스트레칭, 걷기, 수영 등 가벼운 운동과 체중 감량, 식습관 개선 등으로 증상 악화를 예방하고 진행 속도를 늦출 수 있습니다.</p>
                    </div>
                    <img src="/images/03/temp_22.png" alt="temp" />
                </div>

                <!-- 발거술 -->
                <div class="item modalExtraction">
                    <div class="title">
                        <h2>가장 기본적인 근본 치료법</h2>
                        <h1>발거술</h1>
                    </div>
                    <div class="detail">
                        <p>문제가 되는 뿌리 혈관을 수술적 방법으로 제거하는 <span class="orangeColor">가장 기본적인 근본 치료법입니다.</span>
                            <span class="orangeColor">* 청맥병원은 기존보다 적은 0.5cm 절개 기술로 흉터를 최소화 합니다.</span></p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_23.png" alt="temp" />
                    </div>
                </div>

                <!-- 발거술 -->
                <div class="item modalExtraction">
                    <div class="title">
                        <h2>가장 기본적인 근본 치료법</h2>
                        <h1>발거술</h1>
                    </div>
                    <div class="detail">
                        <p>문제가 되는 뿌리 혈관을 수술적 방법으로 제거하는 <span class="orangeColor">가장 기본적인 근본 치료법입니다.</span>
                            <span class="orangeColor">* 청맥병원은 기존보다 적은 0.5cm 절개 기술로 흉터를 최소화 합니다.</span></p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_23.png" alt="temp" />
                    </div>
                </div>

                <!-- 레이저 치료 -->
                <div class="item modalLaserTreatment">
                    <div class="title">
                        <h2>레이저를 이용해 문제 혈관을 폐쇄</h2>
                        <h1>레이저 치료</h1>
                    </div>
                    <div class="detail">
                        <p>혈관 내벽에 <span class="orangeColor">물리적인 자극을 주면서</span> 소듐 테트라 데실 셀페이트 <span class="orangeColor">약물을 주입하는 방법</span>으로
                            혈관에 회전식 카테터를 삽입하여 자극을 주고, 경화제를 이용해 혈관을 폐쇄하는 치료법 입니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_24.png" alt="temp" />
                    </div>
                </div>

                <!-- 고주파 치료 -->
                <div class="item modalHighFrequency">
                    <div class="title">
                        <h2>열을 전달하여 역류가 생긴 문제 혈관 폐쇄</h2>
                        <h1>고주파 치료</h1>
                    </div>
                    <div class="detail">
                        <p>레이저와 유사한 원리로 <span class="orangeColor">고주파 카테터를 삽입해 혈관을 태워서 치료하는 방법</span>으로 90~100ºC 열을 이용해 혈관 내벽을 태워 문제 혈관을 폐쇄시켜서 역류를 차단하는 치료법 입니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_25.png" alt="temp" />
                    </div>
                </div>

                <!-- 베나실 -->
                <div class="item modalVenaSeal">
                    <div class="title">
                        <h2>의료용 생체접착제를 이용한 문제혈관 폐쇄</h2>
                        <h1>베나실</h1>
                    </div>
                    <div class="detail">
                        <p>시아노아크릴레이트(cyanoacrylate)라는 <span class="orangeColor">생체 접착제를 이용해 혈관을 접착하는 방법</span>으로 혈관에 도관을 삽입하여 접착 물질을 도포하여 늘어난 혈관을 접착하여 폐쇄하는 치료법 입니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_27.png" alt="temp" />
                    </div>
                </div>

                <!-- 클라리베인 -->
                <div class="item modalClarivine">
                    <div class="title">
                        <h2>STS용액을 문제 혈관내에 주입하여 혈관 폐쇄</h2>
                        <h1>클라리베인</h1>
                    </div>
                    <div class="detail">
                        <p>혈관 내벽에 <span class="orangeColor">물리적인 자극을 주면서</span> 소듐 테트라 데실 셀페이트 <span class="orangeColor">약물을 주입하는 방법</span>으로 혈관에 회전식 카테터를 삽입하여 자극을 주고, 경화제를 이용해 혈관을 폐쇄하는 치료법 입니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_26.png" alt="temp" />
                    </div>
                </div>













                <div class="item modalVenousCirculation">
                    <div class="title">
                        <h2>부제목</h2>
                        <h1>제목</h1>
                    </div>
                    <div class="detail">
                        <p class="additional">*이미 오래 진행되어 직경이 커진 정맥류엔 효과가 떨어질 수 있습니다.</p>
                        <p>경동맥의 상태로 뇌혈관, 심장혈관 등의 혈관 상태를 유추하는 검사입니다.
                            말초혈관질환, 뇌줄중, 심근경색 등 말초폐쇄성동맥질환, 혈관질환의 조기 진단 지표로 활용하여 뇌졸중 발병 위험을 80%까지 예측할 수 있습니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_20.png" alt="temp" />
                    </div>
                    <div class="description">
                        <h1>장점</h1>
                        <p>1. 컴퓨터 단층촬영(CT), 자기공명영상(MRI)보다 높은 해상도로혈관 내 미세한 경화 반도를 찾아내기 용이합니다.
                            2. 비침습적인 방법인 고해상도 초음파를 이용해 동맥의 두께,침전도, 탄력성, 경직도 등을 진단할 수 있습니다.
                            3. 금식할 필요가 없습니다.
                            (단, 검사 전 과로, 음주 및 흡연은 자제해주세요.)</p>
                    </div>
                </div>





                <!-- 혈관경화요법 -->
                <!--
                <div class="item modalVascularSclerosis">
                    <div class="title">
                        <h2>마취가 필요없어 일상으로의 회복이 빠른</h2>
                        <h1>혈관경화요법</h1>
                    </div>
                    <div class="detail">
                        <p>정맥류의 원인이 되는 혈관에 직접 경화제 주사를 놓아 단단하게 굳혀 섬유화시키는 시술입니다.
                            주로 모세혈관 확장증, 직경 4mm이하의 작은 관통정맥류 치료 시 쓰입니다.</p>
                        <p class="additional">*이미 오래 진행되어 직경이 커진 정맥류엔 효과가 떨어질 수 있습니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_20.png" alt="temp" />
                    </div>
                    <div class="description">
                        <h1>시술방법</h1>
                        <p>1. 초음파 영상으로 병변을 확인하며 문제 혈관에 경화제를 주사합니다.
                            2. 경화제 주사 후 혈관이 수축하고 쪼그라들면서 단단하게 굳어 혈류가 차단됩니다.</p>
                    </div>
                </div>
                -->
                <!-- 보존적 치료 -->
                <!--
                <div class="item modalConservative">
                    <div class="title">
                        <h2>경미한 증상을 위한 보조수단</h2>
                        <h1>보존적 치료</h1>
                    </div>
                    <div class="detail">
                        <p><span class="orangeColor">정맥개선제 복용, 압박스타킹(30mmHg전후)착용, 체중감량, 가볍게 걷기, 스트레칭 등</span> 경미한 하지정맥류 증상이 있을 때 이를 완화시키고 진행속도를 늦추기 위한 보조 수단</p>
                        <p class="additional">*하지정맥류 치료 후 관리 차원에서 보존적 치료가 이어질 수 있습니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_21.png" alt="temp" />
                    </div>
                    <div class="description">
                        <h1>압박스타킹과 레깅스는 어떻게 다른가요?</h1>
                        <p>압박스타킹은 병원에서 처방받는 의료용품입니다.
                            다리 부위별로 다른 압력을 가해 혈액순환을 촉진시켜줍니다.
                            개개인의 다리 상태에 맞춰 특수제작되므로 패션용품과 반드시 구분해서 착용해야 합니다.</p>
                    </div>
                </div>
                -->
                <!-- 도플러 초음파 검사 -->
                <!--
                <div class="item modalDopplerUltrasound">
                    <div class="title">
                        <h2>혈관의 병적인 협착, 폐색 등을 평가하는</h2>
                        <h1>도플러 초음파 검사</h1>
                    </div>
                    <div class="detail">
                        <p>하지정맥류의 기본 진단 검사인 초음파 검사입니다.
                            색깔로 구현되는 도플러 초음파를 통해 혈류 속도와 흐름, 면전 및 역류 상태를 파악할 수 있습니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_22.png" alt="temp" />
                    </div>
                    <div class="description">
                        <h1>도플러 효과란 무엇인가요?</h1>
                        <p>음원과 반사체 사이에 움직임이 있을 때 되돌아오는 음파의 주파수가 변합니다.
                            이 때 발생하는 음파의 주파수 단위가 ‘도플러’입니다.
                            이를 혈관 초음파에 적용하면 인체 내에 전달된 초음파가 혈관 속에 흐르는 적혈구에 부딪혀 돌아올 때 수신되는 초음파 주파수가 달라지는데 이 차이를 영상에 이용한 것입니다.</p>
                    </div>
                </div>
                -->
                <!-- 혈관조영검사 -->
                <!--
                <div class="item modalAngiographic">
                    <div class="title">
                        <h2>청맥의 차별화된 비수술 치료</h2>
                        <h1>혈관조영검사</h1>
                    </div>
                    <div class="detail">
                        <p>전체적인 혈관의 모습을 이미지화하여 전반적인 혈액의 흐름을 볼 수 있는 장비입니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_23.png" alt="temp" />
                    </div>
                    <div class="description">
                        <h1>혈관 속 조영제를 주입하여 평가하는 검사</h1>
                        <p>혈관검사법 중 가장 정확한 방법으로 혈관질환을 진단하고 치료하는 데 있어 필수적입니다.
                            혈관조영술을 통해 혈관의 전체적인 모양과 막힌 정도를 파악할 수 있습니다.</p>
                    </div>
                </div>
                -->
                <!-- 정맥 내 레이저 치료 (ELVA) -->
                <!--
                <div class="item modalELVA">
                    <div class="title">
                        <h2>재발률 및 합병증 빈도가 낮아 안심할 수 있는</h2>
                        <h1>정맥 내 레이저 치료 (ELVA)</h1>
                    </div>
                    <div class="detail">
                        <p>파장 1940mm의 레이저를 이용해 망가진 정맥을 태워서 굳히는 시술으로, 낮은 파장을 이용한 기존 시술에 비해 합병증 빈도와 재발률이 낮습니다.</p>
                        <p class="additional">*치료 후 2주간 압박스타킹 착용, 필요한 경우 약물요법 병행</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_24.png" alt="temp" />
                    </div>
                    <div class="description">
                        <h1>시술방법</h1>
                        <p>1. 실시간 초음파 영상 영상을 확인하며 레이저 도관을 혈관 속으로 삽입 후 고장난 정맥에 레이저 도관을 정확히 위치시킵니다.
                            2. 레이저 광선을 발사하며 도관을 천천히 뒤로 움직입니다.혈관 내막 조직의 단백질이 변형되면서 혈관 수축과 폐쇄가 시작됩니다.
                            3. 폐쇄된 혈관은 단단하게 섬유화 됩니다.혈액은 주변 혈관으로 고르게 분산돼 제 혈류를 찾습니다.</p>
                    </div>
                </div>
                -->
                <!-- 고주파 정맥류 열폐쇄술 (RFA) -->
                <!--
                <div class="item modalRFA">
                    <div class="title">
                        <h2>부작용이 적어 더욱 안전한 (RFA)</h2>
                        <h1>고주파 정맥류 열폐쇄술</h1>
                    </div>
                    <div class="detail">
                        <p>고주파 열로 정맥류가 일어나는 혈관을 태워 폐쇄시키는 시술입니다.
                            1999년 FDA공인을 받으면서 상용화된 치료법으로,
                            치료효과는 레이저 시술과 비슷하지만 멍, 통증, 감각 이상 등의 부작용이 적어 더 안전한 치료로 평가됩니다.</p>
                        <p class="additional">*레이저 치료와 마찬가지로 치료 후 2주간 압박스타킹 착용 필수</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_25.png" alt="temp" />
                    </div>
                    <div class="description">
                        <h1>시술방법</h1>
                        <p>1. 시술 후 통증을 줄이고, 화상방지를 위해 정맥 둘레에 국소마취제를 주사합니다.
                            2. 실시간 초음파 영상을 확인하며 고주파 카테터를 종아리 정맥에 삽입합니다.
                            3. 병변 부위까지 혈관을 따라 들어간 후 고주파를 쏩니다. 고주파 열로 인해 혈관이 수축하고 단단히 굳으면서 문제부위의 혈류가 차단되고 증상이 개선됩니다.</p>
                    </div>
                </div>
                -->
                <!-- E -- 하지정맥류 -->

                <!-- S -- 혈관질환 -->
                <!-- 경동맥 도플러 초음파 -->
                <div class="item modalCarotidDoppler">
                    <div class="title">
                        <h2>*경동맥 : 뇌로 가는 혈액의 80%를 보내는 중요 혈관</h2>
                        <h1>경동맥 도플러 초음파</h1>
                    </div>
                    <div class="detail">
                        <p>경동맥의 상태로 뇌혈관, 심장혈관 등의 혈관 상태를 유추하는 검사입니다.
                            말초혈관질환, 뇌줄중, 심근경색 등 말초폐쇄성동맥질환, 혈관질환의 조기 진단 지표로 활용하여 뇌졸중 발병 위험을 80%까지 예측할 수 있습니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_20.png" alt="temp" />
                    </div>
                    <div class="description">
                        <h1>장점</h1>
                        <p>1. 컴퓨터 단층촬영(CT), 자기공명영상(MRI)보다 높은 해상도로혈관 내 미세한 경화 반도를 찾아내기 용이합니다.
                            2. 비침습적인 방법인 고해상도 초음파를 이용해 동맥의 두께,침전도, 탄력성, 경직도 등을 진단할 수 있습니다.
                            3. 금식할 필요가 없습니다.
                            (단, 검사 전 과로, 음주 및 흡연은 자제해주세요.)</p>
                    </div>
                </div>
                <!-- 상완동맥지수검사 (ABI) -->
                <div class="item modalABI">
                    <div class="title">
                        <h2>간편하고 신속하게 동맥경화 상태를 파악할 수 있는</h2>
                        <h1>상완동맥지수검사 (ABI)</h1>
                    </div>
                    <div class="detail">
                        <p>다리관절, 발목 위 팔과 다리의 혈압비율로 하지동맥협착, 폐색 정도를 나타내는 지표가 됩니다.
                            하지정맥류, 뇌졸중, 심근경색 등 말초폐쇄성 동맥질환, 관상동맥 질환 등 각종 동맥질환을 진단할 수 있습니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_21.png" alt="temp" />
                    </div>
                    <div class="description">
                        <h1>장점</h1>
                        <p>1. 하지의 혈류를 평가하는 도구이자 심혈관질환의 예후를 보여주는 신회성 있는 검사입니다.
                            2. 비침습적 방법으로 통증이 없으며 빠른 시간 내에 결과를 알 수 있습니다.
                            3. 혈관CT 검사 전, 혈관 이상을 간단하게 확인 가능합니다.
                            4. 금식할 필요가 없습니다.
                            (복용약은 담당의 지시가 없을 경우 그대로 복용)</p>
                    </div>
                </div>
                <!-- 혈관 CT -->
                <div class="item modalBloodCT">
                    <div class="title">
                        <h2>빠른 검사속도를 갖춘 다중 채널 고속도 CT</h2>
                        <h1>혈관 CT</h1>
                    </div>
                    <div class="detail">
                        <p>혈관 도플러 초음파 검사, 상완동맥지수 검사(ABI) 실시 후 이상 소견이 관찰된 경우, 협착 및 폐쇄 정도를 정확하게 검진하기 위해 실시하는 검사입니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_22.png" alt="temp" />
                    </div>
                    <div class="description">
                        <h1>장점</h1>
                        <p>1. 청맥의 128채널 3D 정밀 CT 장비로 보다 빠르고 높은 정확도를 보입니다.
                            2. 혈관의 동맥류, 정맥류의 진단이 가능하며 혈관의 개통성 유무 및 협착 정도를 입체적으로 판단할 수 있습니다.</p>
                    </div>
                </div>
                <!-- 투석혈관 개통시술 -->
                <div class="item modalPTA">
                    <div class="title">
                        <h2>혈류장애를 일으키는 다양한 문제를 치료하는</h2>
                        <h1>투석혈관 개통시술</h1>
                    </div>
                    <div class="detail">
                        <p>투석혈관의 혈류 장애를 일으키는 협착, 폐쇄, 혈전증, 석회화 등의 문제를 치료하는 시술입니다.
                            혈관 속에 머리카락 굵기의 미세한 의료용 튜브(카테터)를 넣어 좁아진 부위나 막힌 부분을 개통하는 원리로, '혈관성형술(P-TA)', '경피적 재개통술'로도 부릅니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_23.png" alt="temp" />
                    </div>
                    <div class="description">
                        <h1>장점</h1>
                        <p>1. 혈관 협착의 치료범위를 더 넓고 빠르게 확인 가능합니다.
                            2. 혈관의 협착 상태에 따라 카테터에 첨단 의료 기구를 부착,'스텐트 삽입술', '풍선혈관확장술(BPA)', '혈전제거술 HYBRID CARE' 등 세부적인 치료를 진행할 수 있습니다.
                            3. 투석혈관에서 심장으로 피가 들어가는 부분까지 전 경로에 걸쳐 신속하게 치료하고 시술 후 바로 투석이 가능합니다.
                            4. 혈관 안쪽에서 막힌 곳을 개통하여 좁아진 곳을 확장하고,즉각적인 치료효과를 보입니다.
                            5. 합병증이 적고 회복이 빠릅니다.</p>
                    </div>
                </div>
                <!-- 투석혈관 조성술 -->
                <div class="item modalAngioplasty">
                    <div class="title">
                        <h2>협착으로 인해 정맥이 막혀있는 상태일 때 용이한</h2>
                        <h1>투석혈관 조성술</h1>
                    </div>
                    <div class="detail">
                        <p>협착으로 투석혈관이 제대로 발달되지 않아 동맥만 보이고 정맥은 막혀있을 때 용이한 방법입니다.
                            동맥과 정맥을 직접 연결하거나 인조혈관을 덧대어 연결하는 방법으로, 투석혈관통로(접근로)를 새로 조성하는 수술이기 때문입니다.
                            조성 후 약 1~3개월의 숙성 기간을 거쳐 튼튼하게 자라난 투석혈관은 3가지를 충족해야만 오랫동안 문제없이 사용할 수 있습니다.</p>
                        <h1>충족해야 할 3가지</h1>
                        <p>1. 적절한 혈류랑(분당 500ml)
                            2. 알맞은 혈관 크기(직경 5~6mm 이상)
                            3. 투석바늘로  꽂을 수 있는 적당한 깊이(피부 아래로 5~6mm)</p>
                        <h1>장점</h1>
                        <p>1. 혈류 바깥쪽에서 혈관끼리 연결하거나 인조혈관을 삽입하므로 늘어난 혈관을 축소화, 투석혈관을 직선화합니다.
                            2. 치료결과가 좋은 상태로 장기간 유지되니 필요없는 추가치료를 줄일 수 있습니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_24.png" alt="temp" />
                    </div>
                </div>
                <!-- 교정수술 -->
                <div class="item modalCorrectiveSurgery">
                    <div class="title">
                        <h2>투석을 보다 원활하게 하기 위한</h2>
                        <h1>교정수술</h1>
                    </div>
                    <div class="detail">
                        <p>혈액투석 시 사용되는 투석혈관이 막히거나 동맥류가 발생하는 등 문제가 생길 경우, 이를 교정하는 치료가 필요합니다.
                            투석 교정수술은 다양한 방법으로, 환자의 상태와 상황에 맞는 진단을 통해 적합한 방법을 시행해야 합니다.</p>
                    </div>
                    <div class="image">
                        <img src="/images/03/temp_24.png" alt="temp" />
                    </div>
                    <div class="description">
                        <h1>그 외 치료방법</h1>
                        <ul>
                            <li>· 투석혈관 축소술</li>
                            <li>· 정맥표재화 수술</li>
                            <li>· 가성동맥류 절제술</li>
                            <li>· 투석혈관 직선화수술</li>
                        </ul>
                    </div>
                </div>
                <!-- E -- 혈관질환 -->
            </div>

            <div class="modalClose">
                <button class="modalCloseBtn" onclick="modalClose()">닫기</button>
            </div>
        </div>
    </div>
</div>

<script>
    const body = document.querySelector('body');
    const modalMedical = document.querySelector('.modalMedical');
    const modalOuter = document.querySelector('.modalMedical .outer');
    const modals = document.querySelectorAll('.modalMedical .item');

    const modalOpen = (target) => {
        const modalTarget = document.querySelector(`.${target}`);
        if ( modalTarget ) {
            modalTarget.classList.add('view');
            modalMedical.classList.add('open');
            body.classList.add('anti_scroll');
        }
        return false;
    }

    const modalClose = () => {
        modals.forEach((modal) => {
            modal.classList.remove('view');
        });
        body.classList.remove('anti_scroll');
        modalMedical.classList.remove('open');
    }

    window.onclick = ( { target } ) => {
        if ( target === modalMedical || target === modalOuter ) {
            modalClose();
        }
    }
</script>
