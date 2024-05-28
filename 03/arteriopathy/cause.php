<section class="arteriopathyCause anime_maintitle">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h2>Arteriopathy Cause</h2>
                <h1>동맥혈관질환의 원인</h1>
            </div>
            <p>선천적인 부분도 있지만, 생활습관 및 후천적인 요인으로 나타날 수 있습니다.</p>
        </div>

        <div class="description">
            <div class="inner">
                <div class="items"></div>
            </div>
        </div>
    </div>
</section>

<script>
    const arteriopathyData = [
        { id: 1, imgFileName: "arteriopathy_02_01.png", title: "흡 연" },
        { id: 2, imgFileName: "arteriopathy_02_02.png", title: "고혈압" },
        { id: 3, imgFileName: "arteriopathy_02_03.png", title: "고지혈증" },
        { id: 4, imgFileName: "arteriopathy_02_04.png", title: "비 만" },
        { id: 5, imgFileName: "arteriopathy_02_05.png", title: "당 뇨" },
        { id: 6, imgFileName: "arteriopathy_02_06.png", title: "고 령" },
        { id: 7, imgFileName: "arteriopathy_02_07.png", title: "부정맥" },
        { id: 8, imgFileName: "arteriopathy_02_08.png", title: "가족력" }
    ];
</script>

<script>
    const arteriopathyCauseItems = document.querySelector('.arteriopathyCause .items');

    if ( arteriopathyCauseItems ) {
        arteriopathyData.forEach(item => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'item';

            const img = document.createElement('img');
            img.src = `https://cheongmac.blob.core.windows.net/medical/${item.imgFileName}`;
            img.alt = `arteriopathy_02_0${item.id}`;

            const span = document.createElement('span');
            span.textContent = item.title;

            itemDiv.appendChild(img);
            itemDiv.appendChild(span);

            arteriopathyCauseItems.appendChild(itemDiv);
        });
    }
</script>
