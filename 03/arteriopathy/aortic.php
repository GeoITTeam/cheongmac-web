<section id="arteriopathyAortic" class="arteriopathyAortic anime_maintitle">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h2>Abdominal aortic Aneurysm</h2>
                <h1>복부대동맥류란?</h1>
            </div>
        </div>

        <div class="description">
            <div class="inner">
                <div class="images">
                    <div class="image">
                        <img src="<?= $IMG_BASE_URL ?>/arteriopathy_paod_08.png" alt="arteriopathy_paod_08"/>
                    </div>
                    <div class="image">
                        <img class="desktopObject" src="<?= $IMG_BASE_URL ?>/arteriopathy_paod_09.png"
                             alt="arteriopathy_paod_09"/>
                        <img class="mobileObject" src="<?= $IMG_BASE_URL ?>/arteriopathy_paod_09_m.png"
                             alt="arteriopathy_paod_09_m"/>
                    </div>
                </div>

                <div class="steps">
                    <div class="step">
                        <span>01</span>
                        <p>증상 없음</p>
                    </div>
                    <div class="step">
                        <span>02</span>
                        <p>복부의 박동감</p>
                    </div>
                    <div class="step">
                        <span>03</span>
                        <p>복부의 종괴</p>
                    </div>
                    <div class="step">
                        <span>04</span>
                        <p>갑작스런 심한 복통</p>
                    </div>
                </div>

                <div class="notice">
                    <img src="<?=$IMG_BASE_URL?>/arteriopathy_08_ico_check.png" alt="arteriopathy_08_ico_check" />
                    <p>가장 큰 위험 요인은 ‘흡연’ 입니다.
                        고혈압, 고지혈증, 남성, 음주, 비만 등이 직접적인 원인입니다.
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>

<script>
    const arteriopathyAreaInnerHeight = window.innerHeight;
    const arteriopathyAorticNotice = document.querySelector('.arteriopathyAortic .notice');
    if ( arteriopathyAorticNotice ) {
        window.addEventListener('scroll', () => {
            const windowYValue = window.scrollY;
            const damagedStepYValue = window.pageYOffset + arteriopathyAorticNotice.getBoundingClientRect().top - arteriopathyAreaInnerHeight;
            if ( windowYValue > damagedStepYValue ) {
                $(arteriopathyAorticNotice).addClass('active');
            }
        });
    }

    const arteriopathyAorticSteps = document.querySelector('.arteriopathyAortic .steps');
    if ( arteriopathyAorticSteps ) {
        window.addEventListener('scroll', () => {
            const windowYValue = window.scrollY;
            const damagedStepYValue = window.pageYOffset + arteriopathyAorticSteps.getBoundingClientRect().top - arteriopathyAreaInnerHeight;
            if ( window.innerWidth < 1140 && windowYValue > damagedStepYValue ) {
                $(arteriopathyAorticSteps).addClass('active');
            }
        });
    }
</script>

<script></script>
