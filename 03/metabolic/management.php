<section class="metabolicManagement">
    <div class="content">
        <div class="mainTitle">
            <div class="title anime_maintitle">
                <h2>metabolic syndrome management</h2>
                <h1>청맥병원의 치료법</h1>
            </div>
            <p class="anime_maintitle">대사증후군을 치료하기 위해 무엇보다 중요한 것은 환자의 생활 습관 개선입니다. </p>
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
    const metabolicManagementData = [
        {
            id: 1,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_management_treatment1.png",
            title: "1:1 영양 식단",
            desc: "영양 전문가 상담을 통해 개인 식단을 구성해드립니다."
        },
        {
            id: 2,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_management_treatment2.png",
            title: "생활교정",
            desc: "환자의 상태에 적합한 운동법을 추천드립니다."
        },
        {
            id: 3,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_management_treatment3.png",
            title: "약물 및 주사 치료",
            desc: "환자 상태를 고려하여 약물 및 주사 요법을 진행합니다."
        },
        {
            id: 4,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/page_metabolic_management_treatment4.png",
            title: "지속적인 관리",
            desc: "의사와 상담하여 지속적인 관리를 할 수 있도록 합니다."
        },
    ]
</script>

<script>
    const managementItemsContainer = document.querySelector('.metabolicManagement .items');

    if (managementItemsContainer && metabolicManagementData.length > 0) {
        metabolicManagementData.forEach(item => {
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

            managementItemsContainer.appendChild(itemDiv);
        });
    }
</script>
