<section class="arteriopathyDiagnosis anime_maintitle">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h2>Peripheral arterial occlusive disease Diagnosis</h2>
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
        { id: 1, imgFileName: "arteriopathy_05_01.png", title: "상완동맥지수검사(ABI)", desc: "양팔, 양다리 혈압을 동시에 측정해 차이를 계산하는 방법으로 말초동맥폐쇄증을 진단하는 가장 빠른 검사입니다." },
        { id: 2, imgFileName: "arteriopathy_05_02.png", title: "도플러 초음파 검사", desc: "말초 동맥 내부에 노폐물의 침착 상태나 좁아진 부위를 찾고, 폐색 여부와 혈전이 있는지 판별 진단합니다." },
        { id: 3, imgFileName: "arteriopathy_05_03.png", title: "전신 혈관 CT", desc: "3D 영상으로 동맥류, 정맥류, 미세혈관 외에 다른 질병의 유무나 각종 종양까지 진단이 가능한 대학병원 급 검사입니다. " },
        { id: 4, imgFileName: "arteriopathy_05_04.png", title: "혈관 조형술", desc: "초음파 검사에서 협착이 발견 되었을 때, 정확한 위치를 파악하여진단과 동시에 혈관 개통술과 병행해서 시행합니다." },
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
