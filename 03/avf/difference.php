<script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.7.5/lottie.min.js"></script>
<script></script>

<section class="avfDifference">
    <div class="content anime_maintitle">
        <div class="mainTitle">
            <div class="titleBox">
                <div class="title">
                    <h1>청맥만의 차별점</h1>
                </div>
                <p>혈관외과 전문의 진단에 의해 환자의 증상과 경중에 따라 적절하고 올바른 치료 방법을 결정합니다.</p>
            </div>
        </div>

        <div class="description">
            <div class="inner">

                <div class="lottie">
                    <div id="lottie-desktop" class="desktopObject"></div>
                    <div id="lottie-mobile" class="mobileObject"></div>
                </div>

                <span class="message">시술(비수술)과 수술을 결합한 방식.<br />부위별로 복합적인 치료가 필요한 경우<br />동시에 시행하는 치료방법입니다.</span>

                <div class="notice">
                    <img src="<?=$IMG_BASE_URL?>/arteriopathy_01_ico_check.png" alt="arteriopathy_01_ico_check" />
                    <p>청맥은 투석혈관에 특화된 분야별 전문의 시스템과 최상의 의료 기술로 안전한 치료를 제공합니다.</p>
                </div>

            </div>
        </div>
    </div>
</section>

<script>
    const avfDifferenceNoticeInnerHeight = window.innerHeight;
    const avfDifferenceNotice = document.querySelector('.avfDifference .notice');
    if ( avfDifferenceNotice ) {
        window.addEventListener('scroll', () => {
            const windowYValue = window.scrollY;
            const damagedStepYValue = window.pageYOffset + avfDifferenceNotice.getBoundingClientRect().top - avfDifferenceNoticeInnerHeight;
            if ( windowYValue > damagedStepYValue ) {
                $(avfDifferenceNotice).addClass('active');
            }
        });
    }
</script>

<script>
    lottie.loadAnimation({
        container: document.getElementById('lottie-desktop'),
        renderer: 'svg',
        loop: true,
        autoplay: true,
        path: './avf/lottie/hybrid_pc.json'
    });

    lottie.loadAnimation({
        container: document.getElementById('lottie-mobile'),
        renderer: 'svg',
        loop: true,
        autoplay: true,
        path: './avf/lottie/hybrid_mobile.json'
    });
</script>
