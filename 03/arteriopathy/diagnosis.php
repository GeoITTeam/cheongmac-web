<section class="arteriopathyDiagnosis anime_maintitle">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h1>말초동맥폐쇄증 진단</h1>
            </div>
            <p>초음파 검사 및 혈관 CT를 통해서 발병 부위를 면밀히 파악하고 진단할 수 있습니다.</p>
        </div>

        <div class="description">
            <div class="inner">
                <div class="items"></div>
            </div>
        </div>

        <div class="notice">
            <img src="<?=$IMG_BASE_URL?>/arteriopathy_08_ico_check.png" alt="arteriopathy_08_ico_check" />
            <p>혈관 조영술에서 일반적인 정확한 방법으로는 조영제를 사용하지만,
                콩팥 질환이 있는 환자분에게는 영향이 적은 이산화탄소를 사용할 수 있습니다.</p>
        </div>
    </div>
</section>

<script>
    const diagnosisData = [
        { id: 1, imgFileName: "arteriopathy_05_01.png" },
        { id: 2, imgFileName: "arteriopathy_05_02.png" },
        { id: 3, imgFileName: "arteriopathy_05_03.png" },
        { id: 4, imgFileName: "arteriopathy_05_04.png" },
    ];
</script>

<script>
    const arteriopathyDiagnosisItems = document.querySelector('.arteriopathyDiagnosis .items');
    const diagnosisIsMobile = window.innerWidth < 1140;

    if (arteriopathyDiagnosisItems) {
        diagnosisData.forEach(item => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'item';

            const imgFileName = diagnosisIsMobile ? item.imgFileName.replace('.png', '_m.png') : item.imgFileName;

            const img = document.createElement('img');
            img.src = `https://cheongmac.blob.core.windows.net/medical/${imgFileName}`;
            img.alt = `arteriopathy_05_0${item.id}`;

            itemDiv.appendChild(img);

            arteriopathyDiagnosisItems.appendChild(itemDiv);
        });

        if (diagnosisIsMobile) {
            arteriopathyDiagnosisItems.classList.add('arteriopathyDiagnosisSwiper');
            const swiperWrapper = document.createElement('div');
            swiperWrapper.className = 'swiper-wrapper';

            while (arteriopathyDiagnosisItems.firstChild) {
                const slide = document.createElement('div');
                slide.className = 'swiper-slide';
                slide.appendChild(arteriopathyDiagnosisItems.firstChild);
                swiperWrapper.appendChild(slide);
            }

            arteriopathyDiagnosisItems.appendChild(swiperWrapper);

            const arteriopathyDiagnosisSwiper = new Swiper(".arteriopathyDiagnosisSwiper", {
                slidesPerView: 1.25,
                spaceBetween: 16,
                grabCursor: true,
                loop: true,
            });
        }
    }

    const arteriopathyDiagnosisNoticeInnerHeight = window.innerHeight;
    const arteriopathyDiagnosisNotice = document.querySelector('.arteriopathyDiagnosis .notice');
    if ( arteriopathyDiagnosisNotice ) {
        window.addEventListener('scroll', () => {
            const windowYValue = window.scrollY;
            const damagedStepYValue = window.pageYOffset + arteriopathyDiagnosisNotice.getBoundingClientRect().top - arteriopathyDiagnosisNoticeInnerHeight;
            if ( windowYValue > damagedStepYValue ) {
                $(arteriopathyDiagnosisNotice).addClass('active');
            }
        });
    }
</script>
