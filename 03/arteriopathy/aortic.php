<section id="arteriopathyAortic" class="arteriopathyAortic anime_maintitle">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h1>복부대동맥류란?</h1>
            </div>
        </div>

        <div class="description">
            <div class="inner">
                <div id="new-overview">
                    <div class="image">
                        <div>
                            <img class="left" src="https://cheongmac.blob.core.windows.net/medical/arteriopathy_paod_08.png" alt="arteriopathy_paod_08" />
                        </div>
                    </div>
                    <div class="content">
                        <p>복부 내에 가장 큰 혈관인 대동맥 벽이 여러 원인에 의해 약해져 직경이 5cm 이상 늘어나는 질병입니다.
                            대동맥류는 천천히 여러 해에 걸쳐 진행되기 때문에 자각증상을 느끼지 못하는 경우가 대부분입니다.
                            통상적으로 여성보다 중장년층의 남성에게 발병율이 높습니다.
                            혈관이 풍선처럼 부풀면서 찢어져서 갑자기 증상이 나타나고, 터질 경우 대출혈과 쇼크에 의한 급사로 이어질 수 있습니다.</p>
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
                    <p>위험인자는 흡연, 고혈압, 고지혈증, 남성, 음주, 비만, 가족력 등이 있습니다.</p>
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
            if ( windowYValue > damagedStepYValue ) {
                $(arteriopathyAorticSteps).addClass('active');
            }
        });
    }
</script>

<script></script>
