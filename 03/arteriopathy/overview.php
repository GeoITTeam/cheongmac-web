<!-- 홀수 섹션만 배경이 적용되기에 슬로건에는 적용시키지 않도록 더미 섹션 추가 -->
<section class="dummy" style="display: none;"></section>

<section class="arteriopathyOverview">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h2>Arteriopathy Overview</h2>
                <h1>동맥혈관질환</h1>
            </div>
            <p>동맥경화에 의한 동맥폐색증과 대동맥이 확장으로 발생하는 질환 등이 있습니다.</p>
        </div>

        <div class="description">
            <div class="inner">
                <div class="images">
                    <div class="image">
                        <img src="<?=$IMG_BASE_URL?>/arteriopathy_01_01.png" alt="arteriopathy_01_01" />
                    </div>
                    <div class="image">
                        <img class="desktopObject" src="<?=$IMG_BASE_URL?>/arteriopathy_01_02.png" alt="arteriopathy_01_02" />
                        <img class="mobileObject" src="<?=$IMG_BASE_URL?>/arteriopathy_01_02_m.png" alt="arteriopathy_01_02_m" />
                    </div>
                </div>

                <div class="symptoms">
                    <div class="symptom">
                        <a href="#arteriopathyPAOD">
                            <div class="title">
                                <span>말초 동맥<br/> 폐쇄성 질환</span>
                            </div>
                            <div class="desc">
                                <span>노폐물이 쌓이거나 혈전으로  좁아지거나 막혀서 발생</span>
                            </div>
                        </a>
                    </div>
                    <div class="symptom">
                        <a href="#arteriopathyAortic">
                            <div class="title">
                                <span>복부<br/> 대동맥류</span>
                            </div>
                            <div class="desc">
                                <span>대동맥 벽이 여러 원인에 의해 약해져 늘어나서 발생</span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="notice">
                    <img src="<?=$IMG_BASE_URL?>/arteriopathy_01_ico_check.png" alt="arteriopathy_01_ico_check" />
                    <p>청맥은 동맥혈관에 특화된 분야별 전문의 시스템과 최상의 의료 기술로 안전한 치료를 제공합니다.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
const arteriopathyOverviewNoticeInnerHeight = window.innerHeight;
const arteriopathyOverviewNotice = document.querySelector('.arteriopathyOverview .notice');
if ( arteriopathyOverviewNotice ) {
    window.addEventListener('scroll', () => {
        const windowYValue = window.scrollY;
        const damagedStepYValue = window.pageYOffset + arteriopathyOverviewNotice.getBoundingClientRect().top - arteriopathyOverviewNoticeInnerHeight;
        if ( windowYValue > damagedStepYValue ) {
            $(arteriopathyOverviewNotice).addClass('active');
        }
    });
}
</script>
<script></script>
