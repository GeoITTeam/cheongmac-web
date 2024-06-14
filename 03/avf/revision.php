<section class="avfRevision">
    <div class="content anime_maintitle">
        <div class="mainTitle">
            <div class="titleBox">
                <div class="title">
                    <h1>투석혈관의 교정술</h1>
                </div>
                <p>적당한 크기와 올바른 경로로 다듬는 축소술 및 교정술을 시행합니다.</p>
            </div>
        </div>

        <div class="description">
            <div class="inner">

                <div class="beforeAfter">
                    <div class="item">
                        <div class="images">
                            <img class="beforeImage active" src="<?=$IMG_BASE_URL?>/avf_revision_01_before.png" alt="avf_revision_01_before" />
                            <img class="afterImage" src="<?=$IMG_BASE_URL?>/avf_revision_01_after.png" alt="avf_revision_01_after" />
                        </div>

                        <div class="buttons">
                            <button class="beforeButton active">치료 전</button>
                            <span class="compareIcon"></span>
                            <button class="afterButton">치료 후</button>
                        </div>

                        <div class="info">
                            <h1>투석혈관 축소술</h1>
                            <span>투석혈관이 심장에 부담을 주어 심부전 유발, 혈전 발생, 지혈 능력 저하 등으로 이어질 수 있어 적당한 크기와 경로로 다듬는 수술입니다.</span>
                        </div>
                    </div>

                    <div class="item">
                        <div class="images">
                            <img class="beforeImage active" src="<?=$IMG_BASE_URL?>/avf_revision_02_before.png" alt="avf_revision_02_before" />
                            <img class="afterImage" src="<?=$IMG_BASE_URL?>/avf_revision_02_after.png" alt="avf_revision_02_after" />
                        </div>

                        <div class="buttons">
                            <button class="beforeButton active">치료 전</button>
                            <span class="compareIcon"></span>
                            <button class="afterButton">치료 후</button>
                        </div>

                        <div class="info">
                            <h1>동맥류 교정술</h1>
                            <span>투석혈관을 오래 사용하다 보면 혈관이 점점 커지게 되어 생활에 불편을 일으킬 수도 있습니다. 동맥류가 지나치게 확장되었거나 금방이라도 터질 것 처럼 보이는 경우 시행하는 수술입니다.</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const items = document.querySelectorAll('.avfRevision .beforeAfter .item');

        if ( items.length > 0 ) {
            items.forEach(item => {
                const beforeButton = item.querySelector('.beforeButton');
                const afterButton = item.querySelector('.afterButton');
                const beforeImage = item.querySelector('.beforeImage');
                const afterImage = item.querySelector('.afterImage');

                beforeButton.addEventListener('click', () => {
                    beforeButton.classList.add('active');
                    afterButton.classList.remove('active');
                    beforeImage.classList.add('active');
                    afterImage.classList.remove('active');
                });

                afterButton.addEventListener('click', () => {
                    afterButton.classList.add('active');
                    beforeButton.classList.remove('active');
                    afterImage.classList.add('active');
                    beforeImage.classList.remove('active');
                });
            });
        }
    });
</script>

<script></script>
