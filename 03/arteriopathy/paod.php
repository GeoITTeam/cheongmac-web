<section class="arteriopathyPAOD anime_maintitle">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h2>Peripheral Arterial Occlusive Disease, PAOD</h2>
                <h1>말초동맥폐쇄질환이란?</h1>
            </div>
        </div>

        <div class="description">
            <div class="inner">
                <div class="images">
                    <div class="image">
                        <img src="<?= $IMG_BASE_URL ?>/arteriopathy_paod_01.png" alt="arteriopathy_paod_01"/>
                    </div>
                    <div class="image">
                        <img class="desktopObject" src="<?= $IMG_BASE_URL ?>/arteriopathy_paod_02.png"
                             alt="arteriopathy_paod_02"/>
                        <img class="mobileObject" src="<?= $IMG_BASE_URL ?>/arteriopathy_paod_02_m.png"
                             alt="arteriopathy_paod_02_m"/>
                    </div>
                </div>

                <div class="message">
                    <span><b><span class="firstLetter">발생된<span> 동맥 부위</b>와 <b>원인</b>에 따라 분류됩니<span class="lastLetter">다.</span></span>
                </div>

                <div class="items"></div>
            </div>
        </div>
    </div>
</section>

<script>
    const arteriopathyPAODData = [
        {id: 0, imgFileName: "arteriopathy_paod_03.png", title: "하지동맥폐쇄증"},
        {id: 1, imgFileName: "arteriopathy_paod_04.png", title: "동맥색전증"},
        {id: 2, imgFileName: "arteriopathy_paod_05.png", title: "당뇨발"},
        {id: 3, imgFileName: "arteriopathy_paod_06.png", title: "버거씨병"}
    ];
</script>

<script>
    const arteriopathyPAODItems = document.querySelector('.arteriopathyPAOD .items');

    if (arteriopathyPAODItems) {
        arteriopathyPAODData.forEach(item => {
            const button = document.createElement('button');
            button.className = 'item';
            button.setAttribute('data-id', item.id);

            const div = document.createElement('div');
            div.className = "thumbnail";

            const img = document.createElement('img');
            img.src = `https://cheongmac.blob.core.windows.net/medical/${item.imgFileName}`;
            img.alt = item.title;

            const span = document.createElement('span');
            span.textContent = item.title;

            div.appendChild(img);
            button.appendChild(div);
            button.appendChild(span);
            arteriopathyPAODItems.appendChild(button);
        });

        const items = document.querySelectorAll('.arteriopathyPAOD .item');

        let currentIndex = 0;
        items[currentIndex].classList.add('active');

        let autoPlayInterval = setInterval(nextItem, 3000);

        function nextItem() {
            items[currentIndex].classList.remove('active');
            currentIndex = (currentIndex + 1) % items.length;
            items[currentIndex].classList.add('active');
        }

        // 각 아이템에 hover 이벤트 리스너 추가
        items.forEach((item, index) => {
            item.addEventListener('mouseenter', () => {
                clearInterval(autoPlayInterval);
                items[currentIndex].classList.remove('active');
                currentIndex = index;
                items[currentIndex].classList.add('active');
            });

            item.addEventListener('mouseleave', () => {
                autoPlayInterval = setInterval(nextItem, 3000);
            });

            item.addEventListener('click', function () {
                const id = parseInt(this.getAttribute('data-id'));

                const arteriopathyModal = document.querySelector('.arteriopathyModal');
                if (arteriopathyModal) {
                    arteriopathyModal.classList.add('open');
                    updateArteriopathyModal(id);
                    document.body.classList.add('anti_scroll');
                }
            });
        });
    }
</script>
