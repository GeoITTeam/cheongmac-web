<section class="metabolicExamination">
    <div class="content">
        <div class="mainTitle">
            <div class="title anime_maintitle">
                <h2>metabolic syndrome examination</h2>
                <h1>청맥병원의 검사법</h1>
            </div>
            <p class="anime_maintitle">체계적 의료서비스를 통해 환자에게 정확한 진료 제공 할 수 있도록 도와드립니다.</p>
        </div>
        <div class="description">
            <div class="inner">
                <div class="contentBox anime_maintitle">
                    <div class="items"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const metabolicExaminationData = [
        {
            id: 1,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_examination_say.png",
            title: "문진과 진찰",
            desc: "전문의 상담으로 증상과 병력 및 특이사항을 면밀히 확인합니다."
        },
        {
            id: 2,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_examination_bloodsugar.png",
            title: "혈액 검사",
            desc: "혈액 검사를 통해 비만과 관련된 질환 여부를 확인합니다."
        },
        {
            id: 3,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_examination_ultrasonic.png",
            title: "초음파와 지방측정 검사",
            desc: "초음파와 체질량지수(BMI)검사를 통해 환자의 정확한 상태를 진단합니다."
        },
    ]
</script>

<script>
    const examinationItemsContainer = document.querySelector('.metabolicExamination .items');

    if ( examinationItemsContainer && metabolicExaminationData.length > 0 ) {
        metabolicExaminationData.forEach(item => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'item anime_maintitle';

            const imageDiv = document.createElement('div');
            imageDiv.className = 'imageBox';
            imageDiv.style.background = `url(${item.imageUrl}) no-repeat center center/cover`;

            const titleDiv = document.createElement('div');
            titleDiv.className = 'titleBox';

            const titleSpan = document.createElement('span');
            titleSpan.className = 'main';
            titleSpan.textContent = item.title;

            const descSpan = document.createElement('span');
            descSpan.className = 'desc';
            descSpan.textContent = item.desc;

            titleDiv.appendChild(titleSpan);
            titleDiv.appendChild(descSpan);
            itemDiv.appendChild(imageDiv);
            itemDiv.appendChild(titleDiv);

            examinationItemsContainer.appendChild(itemDiv);
        });
    }
</script>
