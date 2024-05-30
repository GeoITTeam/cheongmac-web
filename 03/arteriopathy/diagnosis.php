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
    </div>
</section>

<script>
    const diagnosisData = [
        { id: 1, imgFileName: "arteriopathy_05_01.png", title: "발목상완지수검사(ABI)", desc: "양팔, 양다리 혈압을 동시에 측정하여 차이를 계산하는 방법으로 말초동맥폐쇄증에서 가장 빨리 진단할 수 있는 비침습적 검사입니다." },
        { id: 2, imgFileName: "arteriopathy_05_02.png", title: "도플러 초음파 검사", desc: "말초동맥의 폐색 부위와 혈류 상태를 확인할 수 있습니다." },
        { id: 3, imgFileName: "arteriopathy_05_03.png", title: "혈관 CT", desc: "혈관의 정확한 해부학적 위치와 주위 장기와의 관계, 동맥의 폐색 정도 및 상태를 파악하며 향후 치료 계획 수립을 위한 유용한 검사 방법입니다." },
        { id: 4, imgFileName: "arteriopathy_05_04.png", title: "혈관 조영술", desc: "여러 가지 검사로 병변이 확인되었을 때 정확한 위치를 파악하여 진단과 동시에 혈관개통술을 시행합니다. 일반적으로 정확한 방법으로 조영제를 사용하지만 콩팥 질환이 있는 환자분에게는 영향이 적은 이산화탄소를 활용할 수 있습니다." },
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
            img.alt = `arteriopathy_02_0${item.id}`;

            const h1 = document.createElement('h1');
            h1.textContent = item.title;

            const p = document.createElement('p');
            p.textContent = item.desc;

            itemDiv.appendChild(img);
            itemDiv.appendChild(h1);
            itemDiv.appendChild(p);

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
</script>
