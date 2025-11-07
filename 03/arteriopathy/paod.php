<section id="arteriopathyPAOD" class="arteriopathyPAOD anime_maintitle">
    <div class="content">
        <div class="mainTitle">
            <div class="title">
                <h1>말초동맥폐쇄질환이란?</h1>
            </div>
        </div>

        <div class="description">
            <div class="inner">
                <div style="position: absolute;">
                    <p>말초 동맥 질환은 일반적으로 말초 동맥 안에 노폐물이나 혈전 또는 혈관의 수축으로 동맥이 막히거나 좁아지는 질환으로,
                        혈류가 감소하여 혈액 공급이 줄어들어 통증을 유발합니다.
                        여성보다 남성에게 2-3배 높게 발생하고 90%가 다리 혈관에서 발생합니다.
                        제때 적절한 치료를 받지 못하면 사지를 절단하거나 사망에 이를 수 있습니다.</p>
                </div>

                <div class="images" style="position: relative; z-index: 1;">
                    <div class="image">
                        <img class="desktopObject" src="<?= $IMG_BASE_URL ?>/arteriopathy_paod_02.png"
                             alt="arteriopathy_paod_02"/>
                        <img class="mobileObject" src="<?= $IMG_BASE_URL ?>/arteriopathy_paod_02_m.png"
                             alt="arteriopathy_paod_02_m"/>
                    </div>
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
        {id: 2, imgFileName: "arteriopathy_paod_05.png", title: "당뇨발과 합병증"},
        {id: 3, imgFileName: "arteriopathy_paod_06.png", title: "레이노이드증후군"}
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
