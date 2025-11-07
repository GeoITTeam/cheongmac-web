<!-- 홀수 섹션만 배경이 적용되기에 슬로건에는 적용시키지 않도록 더미 섹션 추가 -->
<section class="dummy" style="display: none;"></section>

<section class="arteriopathyOverview">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h1>동맥혈관질환</h1>
            </div>
            <p>동맥경화에 의한 협착 또는 폐색증과 동맥의 확장으로 발생하는 대동맥류 등이 있습니다.</p>
        </div>

        <div class="description">
            <div class="inner">
                <div id="new-overview">
                    <div class="image">
                        <div>
                            <img class="left" src="https://cheongmac.blob.core.windows.net/medical/arteriopathy_01_01.png" alt="arteriopathy_01_01" />
                        </div>
                    </div>
                    <div class="content">
                        <h2>전문성, 기술력이 생명을 좌우합니다.</h2>
                        <div class="division"></div>
                        <p>동맥경화에 의해 혈관이 좁아지거나 막혀서 나타나는 질환과 혈관벽이 부풀어서 생기는 질환이 있습니다.
                            동맥폐색증은 주로 팔, 다리 신체 말단 부위의 말초의 혈관에 발병률이 높고, 치료 시기를 놓치게 되면 사지를 절단하거나 사망할 수 있습니다.
                            대동맥류는 특별한 자각 증상이 없어서 터지면 사망하는 ‘뱃속의 시한폭탄’ 이라고 불립니다.</p>
                    </div>
                </div>

                <div class="symptoms">
                    <div class="symptom">
                        <a href="#arteriopathyPAOD">
                            <div class="title">
                                <span>말초 동맥<br/> 폐쇄성 질환</span>
                            </div>
                            <div class="desc">
                                <span>노폐물이 쌓이거나 혈전으로 좁아지거나 막혀서 발생</span>
                            </div>
                        </a>
                    </div>
                    <div class="symptom">
                        <a href="#arteriopathyAortic">
                            <div class="title">
                                <span>복부<br/> 대동맥류</span>
                            </div>
                            <div class="desc">
                                <span>대동맥 혈관 벽이 여러 원인에 의해 약해져 늘어나서 발생</span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="notice">
                    <img src="<?=$IMG_BASE_URL?>/arteriopathy_01_ico_check.png" alt="arteriopathy_01_ico_check" />
                    <p>청맥은 동맥혈관에 특화된 분야별 전문의 구성과 최상의 의료 기술로 안전한 치료를 제공합니다.</p>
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
