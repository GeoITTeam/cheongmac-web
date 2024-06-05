<section class="arteriopathyDiagnosis2 anime_maintitle">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h1>복부대동맥류 진단</h1>
            </div>
            <p>초음파 검사 및 혈관 CT를 통해 현재의 상태를 면밀히 파악할 수 있습니다.</p>
        </div>

        <div class="description">
            <div class="inner">
                <div class="items"></div>
            </div>
        </div>
    </div>
</section>

<script>
    const diagnosis2Data = [
        { id: 1, imgFileName: "arteriopathy_09_01.png" },
        { id: 2, imgFileName: "arteriopathy_09_02.png" },
        { id: 3, imgFileName: "arteriopathy_09_03.png" },
    ];
</script>

<script>
    const arteriopathyDiagnosis2Items = document.querySelector('.arteriopathyDiagnosis2 .items');
    const diagnosisIs2Mobile = window.innerWidth < 1140;

    if (arteriopathyDiagnosis2Items) {
        diagnosis2Data.forEach(item => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'item';

            const imgFileName = diagnosisIs2Mobile ? item.imgFileName.replace('.png', '_m.png') : item.imgFileName;

            const img = document.createElement('img');
            img.src = `https://cheongmac.blob.core.windows.net/medical/${imgFileName}`;
            img.alt = `arteriopathy_09_0${item.id}`;

            itemDiv.appendChild(img);

            arteriopathyDiagnosis2Items.appendChild(itemDiv);
        });

        if (diagnosisIs2Mobile) {
            arteriopathyDiagnosis2Items.classList.add('arteriopathyDiagnosis2Swiper');
            const swiperWrapper = document.createElement('div');
            swiperWrapper.className = 'swiper-wrapper';

            while (arteriopathyDiagnosis2Items.firstChild) {
                const slide = document.createElement('div');
                slide.className = 'swiper-slide';
                slide.appendChild(arteriopathyDiagnosis2Items.firstChild);
                swiperWrapper.appendChild(slide);
            }

            arteriopathyDiagnosis2Items.appendChild(swiperWrapper);

            const arteriopathyDiagnosis2Swiper = new Swiper(".arteriopathyDiagnosis2Swiper", {
                slidesPerView: 1.25,
                spaceBetween: 16,
                grabCursor: true,
            });
        }
    }
</script>
