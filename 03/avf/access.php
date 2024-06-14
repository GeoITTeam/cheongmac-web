<section class="avfAccess">
    <div class="content anime_maintitle">
        <div class="mainTitle">
            <div class="titleBox">
                <div class="title">
                    <h1>투석혈관의 개통술</h1>
                </div>
                <p>투석혈관의 혈류 장애를 일으키는 협착, 폐색, 석회화 등의 문제를 치료하는 수술입니다.
                    동정맥루 혈관 전문 병원에 내원해야 하는 경우</p>
            </div>
        </div>

        <div class="description">
            <div class="inner">

                <ul class="items">
                    <li class="item">
                        <div class="info">
                            <div class="thumbnail">
                                <img src="<?=$IMG_BASE_URL?>/avf_access_01.png" alt="avf_access_01" />
                            </div>
                            <div class="detail">
                                <h1>풍선성형술</h1>
                                <span>혈관을 천자한 뒤 얇은 의료용 청사를 혈관 안으로 진입시킨 후, 작게 접혀진 풍선을 부풀려 혈관을 확장시키는 시술입니다.</span>
                            </div>
                        </div>
                        <div class="beforeAfter">
                            <div class="images">
                                <div class="beforeImage active">
                                    <img src="<?=$IMG_BASE_URL?>/avf_access_01_before.png" alt="avf_access_01_before" />
                                    <span>치료 전</span>
                                </div>
                                <div class="afterImage">
                                    <img src="<?=$IMG_BASE_URL?>/avf_access_01_after.png" alt="avf_access_01_after" />
                                    <span>치료 후</span>
                                </div>
                            </div>
                        </div>

                        <div class="buttons">
                            <button class="beforeButton active">치료 전</button>
                            <span class="compareIcon"></span>
                            <button class="afterButton">치료 후</button>
                        </div>
                    </li>

                    <li class="item">
                        <div class="info">
                            <div class="thumbnail">
                                <img src="<?=$IMG_BASE_URL?>/avf_access_02.png" alt="avf_access_02" />
                            </div>
                            <div class="detail">
                                <h1>스텐트 삽입술</h1>
                                <span>혈관이 다시 좁아지거나 확장이 되지 않는 경우 진행하는 시술로 접혀있는 상태의 금속관을 혈관 안으로 넣은 후 좁아진 부위에서 펼치는 시술입니다.</span>
                            </div>
                        </div>
                        <div class="beforeAfter">
                            <div class="images">
                                <div class="beforeImage active">
                                    <img src="<?=$IMG_BASE_URL?>/avf_access_02_before.png" alt="avf_access_02_before" />
                                    <span>치료 전</span>
                                </div>
                                <div class="afterImage">
                                    <img src="<?=$IMG_BASE_URL?>/avf_access_02_after.png" alt="avf_access_02_after" />
                                    <span>치료 후</span>
                                </div>
                            </div>
                        </div>

                        <div class="buttons">
                            <button class="beforeButton active">치료 전</button>
                            <span class="compareIcon"></span>
                            <button class="afterButton">치료 후</button>
                        </div>
                    </li>

                    <li class="item">
                        <div class="info">
                            <div class="thumbnail">
                                <img src="<?=$IMG_BASE_URL?>/avf_access_03.png" alt="avf_access_03" />
                            </div>
                            <div class="detail">
                                <h1>혈전제거술</h1>
                                <span>혈관을 따라 긴도관을 삽입한 뒤 혈전을 흡입하는 방법, 기계를 사용하여 혈전을 갈아내거나 제거 방법, 혈전제거제를 이용하는 방법이 있습니다.</span>
                            </div>
                        </div>
                        <div class="beforeAfter">
                            <div class="images">
                                <div class="beforeImage active">
                                    <img src="<?=$IMG_BASE_URL?>/avf_access_03_before.png" alt="avf_access_03_before" />
                                    <span>치료 전</span>
                                </div>
                                <div class="afterImage">
                                    <img src="<?=$IMG_BASE_URL?>/avf_access_03_after.png" alt="avf_access_03_after" />
                                    <span>치료 후</span>
                                </div>
                            </div>
                        </div>

                        <div class="buttons">
                            <button class="beforeButton active">치료 전</button>
                            <span class="compareIcon"></span>
                            <button class="afterButton">치료 후</button>
                        </div>
                    </li>
                </ul>

            </div>
        </div>
    </div>
</section>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const items = document.querySelectorAll('.avfAccess .items .item');

        if ( items.length > 0 ) {
            items.forEach(item => {
                const beforeButton = item.querySelector('.beforeButton');
                const afterButton = item.querySelector('.afterButton');
                const beforeImage = item.querySelector('.beforeImage img');
                const afterImage = item.querySelector('.afterImage img');

                beforeButton.addEventListener('click', () => {
                    beforeButton.classList.add('active');
                    afterButton.classList.remove('active');
                    beforeImage.parentElement.classList.add('active');
                    afterImage.parentElement.classList.remove('active');
                });

                afterButton.addEventListener('click', () => {
                    afterButton.classList.add('active');
                    beforeButton.classList.remove('active');
                    afterImage.parentElement.classList.add('active');
                    beforeImage.parentElement.classList.remove('active');
                });
            });
        }
    });
</script>

<script></script>
