<section class="symptom">
    <div class="content">
        <div class="mainTitle">
            <div class="title anime_maintitle">
                <h2>Pelvic Vein Incompetence Symptom</h2>
                <h1>골반정맥질환 증상</h1>
            </div>
            <p class="anime_maintitle">주로 신체 하부에 나타나는 만성적 통증 및 비뇨기계 증상 등 다양한 곳에서 나타납니다.</p>
        </div>
        <div class="description">
            <div class="inner">
                <div class="items"></div>
            </div>
        </div>
    </div>
</section>

<script>
    const symptomData = [
        {
            id: 1,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/04_02_01.png",
            title: "만성통증",
            desc: "하복부, 골반, 옆구리, 외음부, 고환 등에 지속되는 통증"
        },
        {
            id: 2,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/04_02_04.png",
            title: "하지정맥류 유사 증상",
            desc: "하지의 무거움, 부종, 경련 등"
        },
        {
            id: 3,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/04_02_03.png",
            title: "두드러진 정맥",
            desc: "음부나 고환, 엉덩이, 허벅지 뒷쪽에 만져지거나 보이는 정맥"
        },
        {
            id: 4,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/04_02_02.png",
            title: "비뇨기계 증상",
            desc: " 잦은 배뇨나 야간 배뇨"
        },
        {
            id: 5,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/04_02_05.png",
            title: "생식기계 증상",
            desc: "생리통, 잦은 질염, 성교통, 고환통증"
        },
        {
            id: 6,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/04_02_06.png",
            title: "그 외 증상들",
            desc: " 변비, 소화불량, 신경통 유사증상"
        },
    ]
</script>

<script>
    const itemsContainer = document.querySelector('.symptom .items');

    if ( itemsContainer && symptomData.length > 0 ) {
        symptomData.forEach(symptom => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'item anime_maintitle';

            const imageDiv = document.createElement('div');
            imageDiv.className = 'image';
            imageDiv.style.background = `url(${symptom.imageUrl}) no-repeat center center/cover`;

            const titleSpan = document.createElement('span');
            titleSpan.className = 'itemTitle';
            titleSpan.textContent = symptom.title;

            const descSpan = document.createElement('span');
            descSpan.className = 'itemDesc';
            descSpan.textContent = symptom.desc;

            itemDiv.appendChild(imageDiv);
            itemDiv.appendChild(titleSpan);
            itemDiv.appendChild(descSpan);

            itemsContainer.appendChild(itemDiv);
        });
    }
</script>
