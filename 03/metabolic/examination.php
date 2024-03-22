<section class="metabolicExamination">
    <div class="content">
        <div class="mainTitle">
            <div class="title anime_maintitle">
                <h2>Metabolic Syndrome Examination</h2>
                <h1>청맥병원의 대사비만 검사법</h1>
            </div>
            <p class="anime_maintitle">체계적인 검사로 환자에게 필요한 의료 서비스를 제공합니다.</p>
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
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_examination_01.png",
            title: "문진과 진찰",
            desc: "전문의 상담으로 증상과 병력 및 특이사항을 면밀히 확인합니다."
        },
        {
            id: 2,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_examination_02.png",
            title: "혈액 검사",
            desc: "혈액 검사를 통해 비만과 관련된 질환 여부를 파악합니다."
        },
        {
            id: 3,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_examination_03.png",
            title: "인바디·지방측정 검사",
            desc: "체질량 지수(BMI)와 내장지방 평가 등으로 비만 여부를 알아봅니다."
        },
        {
            id: 4,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_examination_04.png",
            title: "발목상완지수· 정맥 초음파 검사",
            desc: "동맥과 정맥 기능을 평가하여 혈액 순환 상태를 확인합니다."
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
