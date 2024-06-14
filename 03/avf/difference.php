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

                <div>
                    <img class="desktopObject" src="<?=$IMG_BASE_URL?>/avf_difference_01.png" alt="avf_difference_01" />
                    <img class="mobileObject" src="<?=$IMG_BASE_URL?>/avf_difference_01_m.png" alt="avf_difference_01_m" />
                </div>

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
<script></script>
