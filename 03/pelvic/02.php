<section class="symptom">
    <div class="content">
        <div class="mainTitle">
            <div class="title anime_maintitle">
                <h2>Pelvic Vein Incompetence Symptom</h2>
                <h1>골반정맥질환 증상</h1>
            </div>
            <p class="anime_maintitle">골반정맥류의 증상은 신체의 전반적인 다양한 곳에서 통증을 동반하여 나타납니다.</p>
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
            title: "지속되는 통증",
            desc: "혈액이 고이는 곳에 따라 주로 아랫배, 골반, 음부 또는 고환, 엉치부위의 통증 발생"
        },
        {
            id: 2,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/04_02_02.png",
            title: "여성 생식계 질환",
            desc: "생리불순과 극심한 생리통, 잦은 질염, 방광염, 회음부 통증 등 발생"
        },
        {
            id: 3,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/04_02_03.png",
            title: "두통, 만성피로, 불면증 ",
            desc: "잦은 두통 및 만성피로가 발생하며, 심할 경우 불면증 동반 가능"
        },
        {
            id: 4,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/04_02_04.png",
            title: "하지, 하복부 부종",
            desc: "혈액이 원활히 순환되지 않아 하체로 피가 몰리면서 하지, 하복부 부종 발생"
        },
        {
            id: 5,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/04_02_05.png",
            title: "우울증",
            desc: "체력이 급격히 나빠지면서 스트레스에 의해 무기력해지고 우울증 발생"
        },
        {
            id: 6,
            imageUrl: "https://cheongmac.blob.core.windows.net/medical/04_02_06.png",
            title: "그 외 증상들",
            desc: "그 외 소화불량, 식도염, 성교통 등"
        },
    ]
</script>

<script>
    const itemsContainer = document.querySelector('.symptom .items');

    if ( itemsContainer && symptomData.length > 0 ) {
        symptomData.forEach(symptom => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'item';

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
